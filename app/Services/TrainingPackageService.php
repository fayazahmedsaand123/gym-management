<?php

namespace App\Services;

use App\Models\Member;
use App\Models\MemberTrainingPackage;
use App\Models\Payment;
use App\Models\TrainingPackage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TrainingPackageService
{
    public function assign(
        Member $member,
        TrainingPackage $package,
        Carbon $startDate,
        ?int $trainerId = null,
        ?int $totalSessions = null,
        float $discount = 0,
        string $paymentMethod = 'cash',
        string $paymentStatus = 'paid',
        ?string $notes = null,
        ?int $receivedBy = null
    ): MemberTrainingPackage {
        $startDate = $startDate->copy()->startOfDay();
        $endDate = $startDate->copy()->addDays(max(1, $package->duration_days))->subDay();

        $price = round((float) $package->price, 2);
        $tax = round($price * ((float) config('gym.tax_percentage', 0) / 100), 2);
        $discount = round(max(0, $discount), 2);
        $total = round(max(0, $price - $discount + $tax), 2);
        $sessions = max(1, $totalSessions ?? $package->sessions_count);

        return DB::transaction(function () use ($member, $package, $startDate, $endDate, $price, $tax, $discount, $total, $sessions, $trainerId, $paymentMethod, $paymentStatus, $notes, $receivedBy) {
            $assignment = MemberTrainingPackage::create([
                'member_id' => $member->id,
                'training_package_id' => $package->id,
                'trainer_id' => $trainerId ?? $package->trainer_id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'total_sessions' => $sessions,
                'used_sessions' => 0,
                'price' => $price,
                'status' => 'active',
            ]);

            Payment::create([
                'payment_code' => ReferenceGenerator::paymentCode(),
                'member_id' => $member->id,
                'payable_type' => MemberTrainingPackage::class,
                'payable_id' => $assignment->id,
                'payment_type' => 'training_package',
                'amount' => $price,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'payment_date' => now()->toDateString(),
                'due_date' => $paymentStatus === 'paid' ? null : now()->addDays(7)->toDateString(),
                'status' => $paymentStatus,
                'notes' => $notes,
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
                'received_by' => $receivedBy,
            ]);

            ActivityLogger::log(
                'training_package.assigned',
                $assignment,
                "Assigned {$package->name} package to {$member->full_name}",
                ['total' => $total, 'sessions' => $sessions, 'payment_status' => $paymentStatus]
            );

            return $assignment;
        });
    }
}
