<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Member;
use App\Models\Payment;
use App\Models\Trainer;
use Illuminate\Support\Str;

class ReferenceGenerator
{
    public static function memberCode(): string
    {
        return self::next(Member::class, 'member_code', config('gym.member_prefix', 'GYM'));
    }

    public static function paymentCode(): string
    {
        return self::next(Payment::class, 'payment_code', 'PAY');
    }

    public static function trainerCode(): string
    {
        return self::next(Trainer::class, 'trainer_code', config('gym.trainer_prefix', 'TRN'));
    }

    public static function expenseCode(): string
    {
        return self::next(Expense::class, 'expense_code', 'EXP');
    }

    private static function next(string $model, string $column, string $prefix, int $padding = 5): string
    {
        $last = $model::withTrashed()
            ->where($column, 'like', $prefix.'-%')
            ->orderByDesc('id')
            ->value($column);

        $number = 1;

        if ($last) {
            $number = ((int) Str::afterLast($last, '-')) + 1;
        }

        return sprintf('%s-%0'.$padding.'d', $prefix, $number);
    }
}
