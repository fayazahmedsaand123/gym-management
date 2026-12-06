<?php

namespace App\Services;

use App\Models\Locker;
use App\Models\LockerAssignment;
use App\Models\Member;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LockerAssignmentService
{
    public function assign(
        Locker $locker,
        Member $member,
        Carbon $startDate,
        Carbon $endDate,
        float $price = 0,
        string $paymentMethod = 'cash',
        string $paymentStatus = 'paid',
        ?string $notes = null,
        ?int $receivedBy = null
    ): LockerAssignment {
        $price = round(max(0, $price), 2);

        return DB::transaction(function () use ($locker, $member, $startDate, $endDate, $price, $paymentMethod, $paymentStatus, $notes, $receivedBy) {
            $lockedLocker = Locker::query()
                ->whereKey($locker->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedLocker->status !== 'available') {
                throw ValidationException::withMessages([
                    'locker_id' => 'This locker is not available for assignment.',
                ]);
            }

            $memberHasLocker = LockerAssignment::query()
                ->where('member_id', $member->id)
                ->where('status', 'active')
                ->lockForUpdate()
                ->exists();

            if ($memberHasLocker) {
                throw ValidationException::withMessages([
                    'member_id' => 'This member already has an active locker assignment.',
                ]);
            }

            $assignment = LockerAssignment::create([
                'locker_id' => $lockedLocker->id,
                'member_id' => $member->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'price' => $price,
                'status' => 'active',
                'notes' => $notes,
            ]);

            $lockedLocker->update(['status' => 'occupied']);

            if ($price > 0) {
                Payment::create([
                    'payment_code' => ReferenceGenerator::paymentCode(),
                    'member_id' => $member->id,
                    'payable_type' => LockerAssignment::class,
                    'payable_id' => $assignment->id,
                    'payment_type' => 'locker',
                    'amount' => $price,
                    'discount' => 0,
                    'tax' => 0,
                    'total' => $price,
                    'payment_method' => $paymentMethod,
                    'payment_date' => now()->toDateString(),
                    'due_date' => $paymentStatus === 'paid' ? null : now()->addDays(7)->toDateString(),
                    'status' => $paymentStatus,
                    'notes' => $notes,
                    'paid_at' => $paymentStatus === 'paid' ? now() : null,
                    'received_by' => $receivedBy,
                ]);
            }

            ActivityLogger::log(
                'locker.assigned',
                $assignment,
                "Assigned locker {$lockedLocker->locker_number} to {$member->full_name}",
                ['price' => $price, 'payment_status' => $paymentStatus]
            );

            return $assignment;
        });
    }

    public function release(LockerAssignment $assignment): LockerAssignment
    {
        return DB::transaction(function () use ($assignment) {
            $assignment->refresh();

            if ($assignment->status !== 'active') {
                throw ValidationException::withMessages([
                    'assignment' => 'Only active locker assignments can be released.',
                ]);
            }

            $assignment->update(['status' => 'released']);

            $assignment->locker?->update(['status' => 'available']);

            ActivityLogger::log(
                'locker.released',
                $assignment,
                "Released locker {$assignment->locker?->locker_number}",
            );

            return $assignment;
        });
    }
}
