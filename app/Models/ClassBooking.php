<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassBooking extends Model
{
    protected $fillable = [
        'class_schedule_id',
        'member_id',
        'status',
        'booked_at',
        'attended_at',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'attended_at' => 'datetime',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ClassSchedule::class, 'class_schedule_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->whereHas('member', function (Builder $query) use ($term) {
                $query->where('full_name', 'like', "%{$term}%")
                    ->orWhere('member_code', 'like', "%{$term}%");
            })->orWhereHas('schedule.gymClass', function (Builder $query) use ($term) {
                $query->where('name', 'like', "%{$term}%");
            });
        });
    }
}
