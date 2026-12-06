<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BodyMeasurementController;
use App\Http\Controllers\ClassBookingController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DietMealController;
use App\Http\Controllers\DietPlanController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentMaintenanceController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GymClassController;
use App\Http\Controllers\LockerAssignmentController;
use App\Http\Controllers\LockerController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MembershipPlanController;
use App\Http\Controllers\MemberTrainingPackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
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

Route::middleware(['auth', 'permission:staff.view'])->group(function () {
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/{staff}', [StaffController::class, 'show'])->name('staff.show')->whereNumber('staff');
});

Route::middleware(['auth', 'permission:staff.create'])->group(function () {
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
});

Route::middleware(['auth', 'permission:staff.update'])->group(function () {
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit')->whereNumber('staff');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update')->whereNumber('staff');
});

Route::middleware(['auth', 'permission:staff.delete'])->group(function () {
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy')->whereNumber('staff');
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

Route::middleware(['auth', 'permission:classes.view'])->group(function () {
    Route::get('/classes', [GymClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/schedule', [GymClassController::class, 'schedule'])->name('classes.schedule');
    Route::get('/classes/{gymClass}', [GymClassController::class, 'show'])->name('classes.show')->whereNumber('gymClass');
});

Route::middleware(['auth', 'permission:classes.create'])->group(function () {
    Route::get('/classes/create', [GymClassController::class, 'create'])->name('classes.create');
    Route::post('/classes', [GymClassController::class, 'store'])->name('classes.store');
});

Route::middleware(['auth', 'permission:classes.update'])->group(function () {
    Route::get('/classes/{gymClass}/edit', [GymClassController::class, 'edit'])->name('classes.edit')->whereNumber('gymClass');
    Route::put('/classes/{gymClass}', [GymClassController::class, 'update'])->name('classes.update')->whereNumber('gymClass');
    Route::post('/classes/{gymClass}/schedules', [ClassScheduleController::class, 'store'])->name('classes.schedules.store')->whereNumber('gymClass');
    Route::put('/classes/{gymClass}/schedules/{classSchedule}', [ClassScheduleController::class, 'update'])->name('classes.schedules.update')->whereNumber(['gymClass', 'classSchedule']);
    Route::delete('/classes/{gymClass}/schedules/{classSchedule}', [ClassScheduleController::class, 'destroy'])->name('classes.schedules.destroy')->whereNumber(['gymClass', 'classSchedule']);
});

Route::middleware(['auth', 'permission:classes.delete'])->group(function () {
    Route::delete('/classes/{gymClass}', [GymClassController::class, 'destroy'])->name('classes.destroy')->whereNumber('gymClass');
});

Route::middleware(['auth', 'permission:bookings.view'])->group(function () {
    Route::get('/bookings', [ClassBookingController::class, 'index'])->name('bookings.index');
});

Route::middleware(['auth', 'permission:bookings.create'])->group(function () {
    Route::get('/bookings/create', [ClassBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [ClassBookingController::class, 'store'])->name('bookings.store');
});

Route::middleware(['auth', 'permission:bookings.update'])->group(function () {
    Route::patch('/bookings/{classBooking}/status', [ClassBookingController::class, 'updateStatus'])->name('bookings.status')->whereNumber('classBooking');
});

Route::middleware(['auth', 'permission:bookings.delete'])->group(function () {
    Route::delete('/bookings/{classBooking}', [ClassBookingController::class, 'destroy'])->name('bookings.destroy')->whereNumber('classBooking');
});

Route::middleware(['auth', 'permission:attendance.view'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/attendance/members', [AttendanceController::class, 'members'])->name('attendance.members');
});

Route::middleware(['auth', 'permission:attendance.create'])->group(function () {
    Route::get('/attendance/create', [AttendanceController::class, 'create'])->name('attendance.create');
    Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
});

Route::middleware(['auth', 'permission:attendance.update'])->group(function () {
    Route::get('/attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit')->whereNumber('attendance');
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update')->whereNumber('attendance');
    Route::patch('/attendance/{attendance}/checkout', [AttendanceController::class, 'checkout'])->name('attendance.checkout')->whereNumber('attendance');
});

Route::middleware(['auth', 'permission:attendance.delete'])->group(function () {
    Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy')->whereNumber('attendance');
});

Route::middleware(['auth', 'permission:payments.view'])->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/reports', [PaymentController::class, 'reports'])->name('payments.reports');
    Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show')->whereNumber('payment');
});

Route::middleware(['auth', 'permission:payments.create'])->group(function () {
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
});

Route::middleware(['auth', 'permission:payments.update'])->group(function () {
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit')->whereNumber('payment');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update')->whereNumber('payment');
    Route::patch('/payments/{payment}/paid', [PaymentController::class, 'markPaid'])->name('payments.paid')->whereNumber('payment');
});

Route::middleware(['auth', 'permission:payments.delete'])->group(function () {
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy')->whereNumber('payment');
});

Route::middleware(['auth', 'permission:expenses.view'])->group(function () {
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
});

Route::middleware(['auth', 'permission:expenses.create'])->group(function () {
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/expense-categories', [ExpenseCategoryController::class, 'store'])->name('expense-categories.store');
});

Route::middleware(['auth', 'permission:expenses.update'])->group(function () {
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit')->whereNumber('expense');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update')->whereNumber('expense');
    Route::put('/expense-categories/{expenseCategory}', [ExpenseCategoryController::class, 'update'])->name('expense-categories.update')->whereNumber('expenseCategory');
});

Route::middleware(['auth', 'permission:expenses.delete'])->group(function () {
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy')->whereNumber('expense');
    Route::delete('/expense-categories/{expenseCategory}', [ExpenseCategoryController::class, 'destroy'])->name('expense-categories.destroy')->whereNumber('expenseCategory');
});

Route::middleware(['auth', 'permission:equipment.view'])->group(function () {
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');
    Route::get('/equipment/maintenance', [EquipmentMaintenanceController::class, 'index'])->name('equipment.maintenance');
    Route::get('/equipment/{equipment}', [EquipmentController::class, 'show'])->name('equipment.show')->whereNumber('equipment');
});

Route::middleware(['auth', 'permission:equipment.create'])->group(function () {
    Route::get('/equipment/create', [EquipmentController::class, 'create'])->name('equipment.create');
    Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
});

Route::middleware(['auth', 'permission:equipment.update'])->group(function () {
    Route::get('/equipment/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit')->whereNumber('equipment');
    Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update')->whereNumber('equipment');
    Route::post('/equipment-maintenance', [EquipmentMaintenanceController::class, 'store'])->name('equipment.maintenance.store');
    Route::put('/equipment-maintenance/{equipmentMaintenance}', [EquipmentMaintenanceController::class, 'update'])->name('equipment.maintenance.update')->whereNumber('equipmentMaintenance');
    Route::delete('/equipment-maintenance/{equipmentMaintenance}', [EquipmentMaintenanceController::class, 'destroy'])->name('equipment.maintenance.destroy')->whereNumber('equipmentMaintenance');
});

Route::middleware(['auth', 'permission:equipment.delete'])->group(function () {
    Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy'])->name('equipment.destroy')->whereNumber('equipment');
});

Route::middleware(['auth', 'permission:lockers.view'])->group(function () {
    Route::get('/lockers', [LockerController::class, 'index'])->name('lockers.index');
    Route::get('/lockers/{locker}', [LockerController::class, 'show'])->name('lockers.show')->whereNumber('locker');
});

Route::middleware(['auth', 'permission:lockers.create'])->group(function () {
    Route::get('/lockers/create', [LockerController::class, 'create'])->name('lockers.create');
    Route::post('/lockers', [LockerController::class, 'store'])->name('lockers.store');
});

Route::middleware(['auth', 'permission:lockers.update'])->group(function () {
    Route::get('/lockers/{locker}/edit', [LockerController::class, 'edit'])->name('lockers.edit')->whereNumber('locker');
    Route::put('/lockers/{locker}', [LockerController::class, 'update'])->name('lockers.update')->whereNumber('locker');
    Route::post('/locker-assignments', [LockerAssignmentController::class, 'store'])->name('lockers.assign');
    Route::patch('/locker-assignments/{lockerAssignment}/release', [LockerAssignmentController::class, 'release'])->name('locker-assignments.release')->whereNumber('lockerAssignment');
});

Route::middleware(['auth', 'permission:lockers.delete'])->group(function () {
    Route::delete('/lockers/{locker}', [LockerController::class, 'destroy'])->name('lockers.destroy')->whereNumber('locker');
});

Route::middleware(['auth', 'permission:diet_plans.view'])->group(function () {
    Route::get('/diet-plans', [DietPlanController::class, 'index'])->name('diet-plans.index');
    Route::get('/diet-plans/{dietPlan}', [DietPlanController::class, 'show'])->name('diet-plans.show')->whereNumber('dietPlan');
});

Route::middleware(['auth', 'permission:diet_plans.create'])->group(function () {
    Route::get('/diet-plans/create', [DietPlanController::class, 'create'])->name('diet-plans.create');
    Route::post('/diet-plans', [DietPlanController::class, 'store'])->name('diet-plans.store');
});

Route::middleware(['auth', 'permission:diet_plans.update'])->group(function () {
    Route::get('/diet-plans/{dietPlan}/edit', [DietPlanController::class, 'edit'])->name('diet-plans.edit')->whereNumber('dietPlan');
    Route::put('/diet-plans/{dietPlan}', [DietPlanController::class, 'update'])->name('diet-plans.update')->whereNumber('dietPlan');
    Route::post('/diet-plans/{dietPlan}/meals', [DietMealController::class, 'store'])->name('diet-plans.meals.store')->whereNumber('dietPlan');
    Route::put('/diet-plans/{dietPlan}/meals/{dietMeal}', [DietMealController::class, 'update'])->name('diet-plans.meals.update')->whereNumber(['dietPlan', 'dietMeal']);
    Route::delete('/diet-plans/{dietPlan}/meals/{dietMeal}', [DietMealController::class, 'destroy'])->name('diet-plans.meals.destroy')->whereNumber(['dietPlan', 'dietMeal']);
});

Route::middleware(['auth', 'permission:diet_plans.delete'])->group(function () {
    Route::delete('/diet-plans/{dietPlan}', [DietPlanController::class, 'destroy'])->name('diet-plans.destroy')->whereNumber('dietPlan');
});

Route::middleware(['auth', 'permission:measurements.view'])->group(function () {
    Route::get('/measurements', [BodyMeasurementController::class, 'index'])->name('measurements.index');
});

Route::middleware(['auth', 'permission:measurements.create'])->group(function () {
    Route::get('/measurements/create', [BodyMeasurementController::class, 'create'])->name('measurements.create');
    Route::post('/measurements', [BodyMeasurementController::class, 'store'])->name('measurements.store');
});

Route::middleware(['auth', 'permission:measurements.update'])->group(function () {
    Route::get('/measurements/{measurement}/edit', [BodyMeasurementController::class, 'edit'])->name('measurements.edit')->whereNumber('measurement');
    Route::put('/measurements/{measurement}', [BodyMeasurementController::class, 'update'])->name('measurements.update')->whereNumber('measurement');
});

Route::middleware(['auth', 'permission:measurements.delete'])->group(function () {
    Route::delete('/measurements/{measurement}', [BodyMeasurementController::class, 'destroy'])->name('measurements.destroy')->whereNumber('measurement');
});

Route::middleware(['auth', 'permission:reports.view'])->group(function () {
    Route::get('/reports/revenue', [ReportsController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/members', [ReportsController::class, 'members'])->name('reports.members');
    Route::get('/reports/attendance', [ReportsController::class, 'attendance'])->name('reports.attendance');
    Route::get('/reports/expenses', [ReportsController::class, 'expenses'])->name('reports.expenses');
    Route::get('/reports/{report}/export/{format}', [ReportsController::class, 'export'])
        ->whereIn('report', ['revenue', 'members', 'attendance', 'expenses'])
        ->whereIn('format', ['pdf', 'xlsx', 'csv'])
        ->name('reports.export');
});

Route::middleware(['auth', 'permission:settings.view'])->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
});

Route::middleware(['auth', 'permission:settings.update'])->group(function () {
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
