<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Locker extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'available' => 'Available',
        'occupied' => 'Occupied',
        'reserved' => 'Reserved',
        'maintenance' => 'Maintenance',
    ];

    protected $fillable = [
        'locker_number',
        'location',
        'price',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(LockerAssignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(LockerAssignment::class)->where('status', 'active');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('locker_number', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%")
                ->orWhereHas('assignments.member', function (Builder $query) use ($term) {
                    $query->where('full_name', 'like', "%{$term}%")
                        ->orWhere('member_code', 'like', "%{$term}%");
                });
        });
    }
}
