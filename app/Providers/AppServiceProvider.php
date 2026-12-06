<?php

namespace App\Providers;

use App\Models\BusinessSetting;
use App\Models\MemberMembership;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::before(function (User $user) {
            return $user->hasRole('super-admin') ? true : null;
        });

        Gate::define('permission', function (User $user, string $permission) {
            return $user->hasPermission($permission);
        });

        $businessSettings = $this->businessSettings();
        $gymName = $businessSettings['gym_name'] ?? config('gym.name');
        $logo = $businessSettings['gym_logo'] ?? null;

        config([
            'app.name' => $gymName,
            'gym.name' => $gymName,
            'gym.currency' => $businessSettings['currency_code'] ?? config('gym.currency'),
            'gym.currency_symbol' => $businessSettings['currency_symbol'] ?? config('gym.currency_symbol'),
            'gym.invoice_prefix' => $businessSettings['invoice_prefix'] ?? config('gym.invoice_prefix'),
            'gym.tax_percentage' => (float) ($businessSettings['tax_percentage'] ?? config('gym.tax_percentage')),
        ]);

        $brandLogoUrl = $logo
            ? (Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/'.$logo))
            : null;

        View::share('businessSettings', $businessSettings);
        View::share('brandLogoUrl', $brandLogoUrl);

        View::composer('layouts.app', function ($view) {
            if (! auth()->check()) {
                return;
            }

            $view->with('layoutNotifications', [
                'pending_payments' => Payment::whereIn('status', ['pending', 'overdue', 'partial'])->count(),
                'expiring_memberships' => MemberMembership::where('status', 'active')
                    ->whereBetween('end_date', [today(), today()->addDays(7)])
                    ->count(),
            ]);
        });
    }

    private function businessSettings(): array
    {
        try {
            if (! Schema::hasTable('business_settings')) {
                return [];
            }

            return array_filter(
                BusinessSetting::allAsArray(),
                fn ($value) => $value !== null && $value !== ''
            );
        } catch (Throwable) {
            return [];
        }
    }
}
