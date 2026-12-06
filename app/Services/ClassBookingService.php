<?php

namespace App\Services;

use App\Models\ClassBooking;
use App\Models\ClassSchedule;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClassBookingService
{
    public function book(Member $member, ClassSchedule $schedule): ClassBooking
    {
        return DB::transaction(function () use ($member, $schedule) {
            $existing = ClassBooking::where('class_schedule_id', $schedule->id)
                ->where('member_id', $member->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                if (in_array($existing->status, ['booked', 'waitlisted', 'attended'], true)) {
                    throw ValidationException::withMessages([
                        'booking' => 'This member is already booked for the selected class session.',
                    ]);
                }

                $existing->update([
                    'status' => 'booked',
                    'booked_at' => now(),
                    'attended_at' => null,
                ]);

                ActivityLogger::log('class_booking.created', $existing, "Re-booked {$member->full_name} for {$schedule->gymClass->name}");

                return $existing;
            }

            $schedule->loadMissing('gymClass');
            $capacity = (int) $schedule->gymClass->capacity;
            $activeCount = ClassBooking::where('class_schedule_id', $schedule->id)
                ->whereIn('status', ['booked', 'attended'])
                ->lockForUpdate()
                ->count();

            $status = $activeCount >= $capacity ? 'waitlisted' : 'booked';

            $booking = ClassBooking::create([
                'class_schedule_id' => $schedule->id,
                'member_id' => $member->id,
                'status' => $status,
                'booked_at' => now(),
            ]);

            ActivityLogger::log(
                'class_booking.created',
                $booking,
                "Booked {$member->full_name} for {$schedule->gymClass->name}",
                ['status' => $status]
            );

            return $booking;
        });
    }

    public function updateStatus(ClassBooking $booking, string $status): ClassBooking
    {
        return DB::transaction(function () use ($booking, $status) {
            $previousStatus = $booking->status;

            $booking->update([
                'status' => $status,
                'attended_at' => $status === 'attended' ? now() : null,
            ]);

            ActivityLogger::log(
                'class_booking.status_updated',
                $booking,
                "Booking status changed from {$previousStatus} to {$status}",
                ['from' => $previousStatus, 'to' => $status]
            );

            if (in_array($previousStatus, ['booked', 'attended'], true) && in_array($status, ['cancelled', 'no_show'], true)) {
                $this->promoteWaitlisted($booking->schedule);
            }

            return $booking->refresh();
        });
    }

    public function cancel(ClassBooking $booking): ClassBooking
    {
        return $this->updateStatus($booking, 'cancelled');
    }

    private function promoteWaitlisted(ClassSchedule $schedule): void
    {
        $schedule->loadMissing('gymClass');

        $activeCount = ClassBooking::where('class_schedule_id', $schedule->id)
            ->whereIn('status', ['booked', 'attended'])
            ->count();

        if ($activeCount >= (int) $schedule->gymClass->capacity) {
            return;
        }

        $next = ClassBooking::where('class_schedule_id', $schedule->id)
            ->where('status', 'waitlisted')
            ->orderBy('booked_at')
            ->first();

        if (! $next) {
            return;
        }

        $next->update(['status' => 'booked']);

        ActivityLogger::log(
            'class_booking.promoted',
            $next,
            'Promoted a waitlisted booking to confirmed'
        );
    }
}
