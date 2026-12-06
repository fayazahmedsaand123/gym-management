<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const TYPES = [
        'member' => 'Member',
        'trainer' => 'Trainer',
        'staff' => 'Staff',
    ];

    public const STATUSES = [
        'present' => 'Present',
        'late' => 'Late',
        'absent' => 'Absent',
        'half_day' => 'Half day',
    ];

    public const METHODS = [
        'manual' => 'Manual',
        'barcode' => 'Barcode',
        'qr' => 'QR code',
    ];

    protected $table = 'attendance';

    protected $fillable = [
        'attendee_type',
        'member_id',
        'trainer_id',
        'staff_id',
        'attendance_date',
        'check_in',
        'check_out',
        'status',
        'method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'check_in' => 'datetime',
            'check_out' => 'datetime',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('attendance_date', today());
    }

    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('attendance_date', [$from, $to]);
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('attendance_date', $date);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('attendee_type', $type);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->whereHas('member', function (Builder $query) use ($term) {
                $query->where('full_name', 'like', "%{$term}%")
                    ->orWhere('member_code', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            })->orWhereHas('trainer', function (Builder $query) use ($term) {
                $query->where('full_name', 'like', "%{$term}%")
                    ->orWhere('trainer_code', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            })->orWhereHas('staff', function (Builder $query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('staff_code', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            })->orWhere('notes', 'like', "%{$term}%");
        });
    }

    public function getAttendeeNameAttribute(): string
    {
        return match ($this->attendee_type) {
            'member' => $this->member?->full_name ?? 'Deleted member',
            'trainer' => $this->trainer?->full_name ?? 'Deleted trainer',
            'staff' => $this->staff?->name ?? 'Deleted staff member',
            default => 'Unknown',
        };
    }

    public function getAttendeeCodeAttribute(): ?string
    {
        return match ($this->attendee_type) {
            'member' => $this->member?->member_code,
            'trainer' => $this->trainer?->trainer_code,
            'staff' => $this->staff?->staff_code,
            default => null,
        };
    }

    public function getAttendeePhoneAttribute(): ?string
    {
        return match ($this->attendee_type) {
            'member' => $this->member?->phone,
            'trainer' => $this->trainer?->phone,
            'staff' => $this->staff?->phone,
            default => null,
        };
    }

    public function getDurationMinutesAttribute(): ?int
    {
        if (! $this->check_in || ! $this->check_out) {
            return null;
        }

        return (int) $this->check_in->diffInMinutes($this->check_out);
    }
}
