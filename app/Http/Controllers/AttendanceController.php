<?php

namespace App\Http\Controllers;

use App\Http\Requests\Attendance\StoreAttendanceRequest;
use App\Http\Requests\Attendance\UpdateAttendanceRequest;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Staff;
use App\Models\Trainer;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $type = $request->string('type')->toString();
        $status = $request->string('status')->toString();
        $date = $this->resolveDate($request);

        $attendance = Attendance::query()
            ->with(['member', 'trainer', 'staff'])
            ->forDate($date)
            ->search($search)
            ->when(in_array($type, ['member', 'trainer', 'staff'], true), fn ($query) => $query->ofType($type))
            ->when(in_array($status, ['present', 'late', 'absent', 'half_day'], true), fn ($query) => $query->where('status', $status))
            ->latest('check_in')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $base = Attendance::query()->forDate($date);

        $stats = [
            'total' => (clone $base)->count(),
            'members' => (clone $base)->ofType('member')->count(),
            'trainers' => (clone $base)->ofType('trainer')->count(),
            'staff' => (clone $base)->ofType('staff')->count(),
            'currently_in' => (clone $base)->whereNull('check_out')->count(),
        ];

        return view('attendance.index', [
            'attendance' => $attendance,
            'stats' => $stats,
            'date' => $date,
            'search' => $search,
            'type' => $type,
            'status' => $status,
            'types' => Attendance::TYPES,
            'statuses' => Attendance::STATUSES,
        ]);
    }

    public function members(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $date = $this->resolveDate($request);

        $members = Member::query()
            ->active()
            ->with(['attendance' => fn ($query) => $query->whereDate('attendance_date', $date)])
            ->search($search)
            ->when($status === 'not_checked_in', function ($query) use ($date) {
                $query->whereDoesntHave('attendance', fn ($query) => $query->whereDate('attendance_date', $date));
            })
            ->when(in_array($status, ['present', 'late', 'absent', 'half_day'], true), function ($query) use ($date, $status) {
                $query->whereHas('attendance', fn ($query) => $query
                    ->whereDate('attendance_date', $date)
                    ->where('status', $status));
            })
            ->orderBy('full_name')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $attendanceBase = Attendance::query()->forDate($date)->ofType('member');
        $activeMembers = Member::query()->active()->count();
        $checkedIn = (clone $attendanceBase)->count();

        $stats = [
            'active_members' => $activeMembers,
            'checked_in' => $checkedIn,
            'checked_out' => (clone $attendanceBase)->whereNotNull('check_out')->count(),
            'late' => (clone $attendanceBase)->where('status', 'late')->count(),
            'not_checked_in' => max(0, $activeMembers - $checkedIn),
        ];

        return view('attendance.members', [
            'members' => $members,
            'stats' => $stats,
            'date' => $date,
            'search' => $search,
            'status' => $status,
            'statuses' => Attendance::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        return view('attendance.create', [
            'members' => Member::active()->orderBy('full_name')->get(),
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
            'staff' => Staff::active()->orderBy('name')->get(),
            'defaultDate' => $this->resolveDate($request),
            'defaultTime' => now()->format('H:i'),
        ]);
    }

    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $attendance = Attendance::create($data);

        ActivityLogger::log(
            'attendance.created',
            $attendance,
            "Recorded {$attendance->attendee_type} attendance for {$attendance->attendee_name}"
        );

        return redirect()
            ->route('attendance.index', ['date' => $data['attendance_date']])
            ->with('status', 'Attendance recorded successfully.');
    }

    public function edit(Attendance $attendance): View
    {
        return view('attendance.edit', [
            'attendance' => $attendance,
            'members' => Member::active()->orderBy('full_name')->get(),
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
            'staff' => Staff::active()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateAttendanceRequest $request, Attendance $attendance): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $attendance->update($data);

        ActivityLogger::log(
            'attendance.updated',
            $attendance,
            "Updated attendance for {$attendance->attendee_name}"
        );

        return redirect()
            ->route('attendance.index', ['date' => $data['attendance_date']])
            ->with('status', 'Attendance updated successfully.');
    }

    public function checkout(Attendance $attendance): RedirectResponse
    {
        if ($attendance->check_out) {
            return back()->withErrors(['attendance' => 'This attendance record already has a check-out time.']);
        }

        $attendance->update(['check_out' => now()]);

        ActivityLogger::log(
            'attendance.checked_out',
            $attendance,
            "Checked out {$attendance->attendee_name}"
        );

        return back()->with('status', 'Attendee checked out successfully.');
    }

    public function destroy(Attendance $attendance): RedirectResponse
    {
        ActivityLogger::log(
            'attendance.deleted',
            $attendance,
            "Deleted attendance for {$attendance->attendee_name}"
        );

        $attendance->delete();

        return redirect()->route('attendance.index')->with('status', 'Attendance record deleted successfully.');
    }

    private function resolveDate(Request $request): string
    {
        try {
            return Carbon::parse($request->input('date'))->toDateString();
        } catch (Throwable) {
            return today()->toDateString();
        }
    }

    private function prepareData(array $validated): array
    {
        $type = $validated['attendee_type'];
        $date = $validated['attendance_date'];

        $validated['check_in'] = Carbon::parse("{$date} {$validated['check_in_time']}");
        $validated['check_out'] = ! empty($validated['check_out_time'])
            ? Carbon::parse("{$date} {$validated['check_out_time']}")
            : null;

        $validated['member_id'] = $type === 'member' ? ($validated['member_id'] ?? null) : null;
        $validated['trainer_id'] = $type === 'trainer' ? ($validated['trainer_id'] ?? null) : null;
        $validated['staff_id'] = $type === 'staff' ? ($validated['staff_id'] ?? null) : null;

        unset($validated['check_in_time'], $validated['check_out_time']);

        return $validated;
    }
}
