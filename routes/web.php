<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipPlanController;
use App\Http\Controllers\MemberTrainingPackageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\TrainingPackageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::middleware(['auth', 'permission:members.view'])->group(function () {
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show')->whereNumber('member');
    Route::get('/members/{member}/card', [MemberController::class, 'card'])->name('members.card')->whereNumber('member');
});

Route::middleware(['auth', 'permission:members.create'])->group(function () {
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
});

Route::middleware(['auth', 'permission:members.update'])->group(function () {
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit')->whereNumber('member');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update')->whereNumber('member');
    Route::get('/members/{member}/renew', [MemberController::class, 'renewForm'])->name('members.renew')->whereNumber('member');
    Route::post('/members/{member}/renew', [MemberController::class, 'renew'])->name('members.renew.store')->whereNumber('member');
});

Route::middleware(['auth', 'permission:members.delete'])->group(function () {
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy')->whereNumber('member');
});

Route::middleware(['auth', 'permission:membership_plans.view'])->group(function () {
    Route::get('/membership-plans', [MembershipPlanController::class, 'index'])->name('membership-plans.index');
    Route::get('/membership-plans/{membershipPlan}', [MembershipPlanController::class, 'show'])->name('membership-plans.show')->whereNumber('membershipPlan');
});

Route::middleware(['auth', 'permission:membership_plans.create'])->group(function () {
    Route::get('/membership-plans/create', [MembershipPlanController::class, 'create'])->name('membership-plans.create');
    Route::post('/membership-plans', [MembershipPlanController::class, 'store'])->name('membership-plans.store');
});

Route::middleware(['auth', 'permission:membership_plans.update'])->group(function () {
    Route::get('/membership-plans/{membershipPlan}/edit', [MembershipPlanController::class, 'edit'])->name('membership-plans.edit')->whereNumber('membershipPlan');
    Route::put('/membership-plans/{membershipPlan}', [MembershipPlanController::class, 'update'])->name('membership-plans.update')->whereNumber('membershipPlan');
});

Route::middleware(['auth', 'permission:membership_plans.delete'])->group(function () {
    Route::delete('/membership-plans/{membershipPlan}', [MembershipPlanController::class, 'destroy'])->name('membership-plans.destroy')->whereNumber('membershipPlan');
});

Route::middleware(['auth', 'permission:users.view'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});

Route::middleware(['auth', 'permission:users.create'])->group(function () {
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
});

Route::middleware(['auth', 'permission:users.update'])->group(function () {
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');
});

Route::middleware(['auth', 'permission:users.delete'])->group(function () {
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'permission:trainers.view'])->group(function () {
    Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers.index');
    Route::get('/trainers/{trainer}', [TrainerController::class, 'show'])->name('trainers.show')->whereNumber('trainer');
});

Route::middleware(['auth', 'permission:trainers.create'])->group(function () {
    Route::get('/trainers/create', [TrainerController::class, 'create'])->name('trainers.create');
    Route::post('/trainers', [TrainerController::class, 'store'])->name('trainers.store');
});

Route::middleware(['auth', 'permission:trainers.update'])->group(function () {
    Route::get('/trainers/{trainer}/edit', [TrainerController::class, 'edit'])->name('trainers.edit')->whereNumber('trainer');
    Route::put('/trainers/{trainer}', [TrainerController::class, 'update'])->name('trainers.update')->whereNumber('trainer');
});

Route::middleware(['auth', 'permission:trainers.delete'])->group(function () {
    Route::delete('/trainers/{trainer}', [TrainerController::class, 'destroy'])->name('trainers.destroy')->whereNumber('trainer');
});

Route::middleware(['auth', 'permission:training_packages.view'])->group(function () {
    Route::get('/training-packages', [TrainingPackageController::class, 'index'])->name('training-packages.index');
    Route::get('/training-packages/{trainingPackage}', [TrainingPackageController::class, 'show'])->name('training-packages.show')->whereNumber('trainingPackage');
});

Route::middleware(['auth', 'permission:training_packages.create'])->group(function () {
    Route::get('/training-packages/create', [TrainingPackageController::class, 'create'])->name('training-packages.create');
    Route::post('/training-packages', [TrainingPackageController::class, 'store'])->name('training-packages.store');
    Route::get('/members/{member}/packages/create', [MemberTrainingPackageController::class, 'create'])->name('member-packages.create')->whereNumber('member');
    Route::post('/members/{member}/packages', [MemberTrainingPackageController::class, 'store'])->name('member-packages.store')->whereNumber('member');
});

Route::middleware(['auth', 'permission:training_packages.update'])->group(function () {
    Route::get('/training-packages/{trainingPackage}/edit', [TrainingPackageController::class, 'edit'])->name('training-packages.edit')->whereNumber('trainingPackage');
    Route::put('/training-packages/{trainingPackage}', [TrainingPackageController::class, 'update'])->name('training-packages.update')->whereNumber('trainingPackage');
    Route::patch('/member-packages/{memberTrainingPackage}/session', [MemberTrainingPackageController::class, 'consumeSession'])->name('member-packages.session')->whereNumber('memberTrainingPackage');
    Route::patch('/member-packages/{memberTrainingPackage}/cancel', [MemberTrainingPackageController::class, 'cancel'])->name('member-packages.cancel')->whereNumber('memberTrainingPackage');
});

Route::middleware(['auth', 'permission:training_packages.delete'])->group(function () {
    Route::delete('/training-packages/{trainingPackage}', [TrainingPackageController::class, 'destroy'])->name('training-packages.destroy')->whereNumber('trainingPackage');
});
