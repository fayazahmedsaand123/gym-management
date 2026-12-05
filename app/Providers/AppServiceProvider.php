<?php

namespace App\Providers;

use App\Models\MemberMembership;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
}
