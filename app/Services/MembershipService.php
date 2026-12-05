<?php

namespace App\Services;

use App\Models\Member;
use App\Models\MemberMembership;
use App\Models\MembershipPlan;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MembershipService
{
    public function assignPlan(
        Member $member,
        MembershipPlan $plan,
        Carbon $startDate,
        float $discount = 0,
        string $paymentMethod = 'cash',
        string $paymentStatus = 'paid',
        ?string $notes = null,
        ?int $receivedBy = null
    ): MemberMembership {
        $startDate = $startDate->copy()->startOfDay();
        $endDate = $startDate->copy()->addDays(max(1, $plan->duration_days))->subDay();

        $price = round((float) $plan->price, 2);
        $tax = round($price * ((float) config('gym.tax_percentage', 0) / 100), 2);
        $discount = round(max(0, $discount), 2);
        $total = round(max(0, $price - $discount + $tax), 2);

        return DB::transaction(function () use ($member, $plan, $startDate, $endDate, $price, $tax, $discount, $total, $paymentMethod, $paymentStatus, $notes, $receivedBy) {
            $membership = MemberMembership::create([
                'member_id' => $member->id,
                'membership_plan_id' => $plan->id,
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'price' => $price,
                'status' => 'active',
                'notes' => $notes,
            ]);

            Payment::create([
                'payment_code' => ReferenceGenerator::paymentCode(),
                'member_id' => $member->id,
                'payable_type' => MemberMembership::class,
                'payable_id' => $membership->id,
                'payment_type' => 'membership',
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

            $member->update(['status' => 'active']);

            ActivityLogger::log(
                'membership.created',
                $membership,
                "Assigned {$plan->name} plan to {$member->full_name}",
                ['total' => $total, 'payment_status' => $paymentStatus]
            );

            return $membership;
        });
    }
}
