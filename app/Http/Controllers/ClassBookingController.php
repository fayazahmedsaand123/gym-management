<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClassBooking\StoreClassBookingRequest;
use App\Http\Requests\ClassBooking\UpdateBookingStatusRequest;
use App\Models\ClassBooking;
use App\Models\ClassSchedule;
use App\Models\GymClass;
use App\Models\Member;
use App\Services\ActivityLogger;
use App\Services\ClassBookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClassBookingController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $classId = $request->integer('class_id');
        $day = $request->integer('day');

        $bookings = ClassBooking::query()
            ->with(['member', 'schedule.gymClass.trainer'])
            ->search($search)
            ->when(in_array($status, ['booked', 'cancelled', 'attended', 'waitlisted', 'no_show'], true), fn ($query) => $query->where('status', $status))
            ->when($classId, fn ($query) => $query->whereHas('schedule', fn ($query) => $query->where('gym_class_id', $classId)))
            ->when($day >= 1 && $day <= 7, fn ($query) => $query->whereHas('schedule', fn ($query) => $query->where('day_of_week', $day)))
            ->latest('booked_at')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        return view('bookings.index', [
            'bookings' => $bookings,
            'classes' => GymClass::orderBy('name')->get(),
            'days' => ClassSchedule::DAYS,
            'search' => $search,
            'status' => $status,
            'classId' => $classId,
            'day' => $day,
        ]);
    }

    public function create(Request $request): View
    {
        $schedules = ClassSchedule::query()
            ->with('gymClass')
            ->withCount([
                'bookings as active_bookings_count' => fn ($query) => $query->whereIn('status', ['booked', 'attended']),
            ])
            ->whereHas('gymClass', fn ($query) => $query->where('is_active', true))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('bookings.create', [
            'members' => Member::active()->orderBy('full_name')->get(),
            'schedules' => $schedules,
            'selectedScheduleId' => $request->integer('schedule_id'),
        ]);
    }

    public function store(
        StoreClassBookingRequest $request,
        ClassBookingService $classBookingService
    ): RedirectResponse {
        $member = Member::findOrFail($request->integer('member_id'));
        $schedule = ClassSchedule::with('gymClass')->findOrFail($request->integer('class_schedule_id'));

        try {
            $booking = $classBookingService->book($member, $schedule);
        } catch (ValidationException $exception) {
            return back()->withInput()->withErrors($exception->errors());
        }

        $message = $booking->status === 'waitlisted'
            ? 'Class is full. The member has been added to the waitlist.'
            : 'Class booking created successfully.';

        return redirect()->route('bookings.index')->with('status', $message);
    }

    public function updateStatus(
        UpdateBookingStatusRequest $request,
        ClassBooking $classBooking,
        ClassBookingService $classBookingService
    ): RedirectResponse {
        $classBookingService->updateStatus($classBooking, $request->string('status')->toString());

        return back()->with('status', 'Booking status updated successfully.');
    }

    public function destroy(ClassBooking $classBooking): RedirectResponse
    {
        $classBooking->delete();

        ActivityLogger::log('class_booking.deleted', $classBooking, 'Deleted a class booking');

        return redirect()->route('bookings.index')->with('status', 'Class booking deleted successfully.');
    }
}
