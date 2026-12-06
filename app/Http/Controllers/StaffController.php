<?php

namespace App\Http\Controllers;

use App\Http\Requests\Staff\StoreStaffRequest;
use App\Http\Requests\Staff\UpdateStaffRequest;
use App\Models\Staff;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\ReferenceGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $staff = Staff::query()
            ->with('user')
            ->withCount('attendance')
            ->search($search)
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $summary = [
            'total' => Staff::count(),
            'active' => Staff::where('status', 'active')->count(),
            'inactive' => Staff::where('status', 'inactive')->count(),
            'payroll' => (float) Staff::where('status', 'active')->sum('salary'),
        ];

        return view('staff.index', [
            'staff' => $staff,
            'summary' => $summary,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('staff.create', [
            'users' => $this->assignableUsers(),
        ]);
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['staff_code'] = ReferenceGenerator::staffCode();

        $staff = Staff::create($data);

        ActivityLogger::log('staff.created', $staff, "Created staff member {$staff->name}");

        return redirect()->route('staff.show', $staff)->with('status', 'Staff member created successfully.');
    }

    public function show(Staff $staff): View
    {
        $staff->load([
            'user.role',
            'attendance' => fn ($query) => $query->latest('check_in')->limit(15),
        ]);

        $stats = [
            'total_attendance' => $staff->attendance()->count(),
            'attendance_this_month' => $staff->attendance()
                ->whereBetween('attendance_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->count(),
            'last_check_in' => $staff->attendance()->latest('check_in')->value('check_in'),
        ];

        return view('staff.show', compact('staff', 'stats'));
    }

    public function edit(Staff $staff): View
    {
        return view('staff.edit', [
            'staff' => $staff,
            'users' => $this->assignableUsers($staff),
        ]);
    }

    public function update(UpdateStaffRequest $request, Staff $staff): RedirectResponse
    {
        $staff->update($request->validated());

        ActivityLogger::log('staff.updated', $staff, "Updated staff member {$staff->name}");

        return redirect()->route('staff.show', $staff)->with('status', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $staff->update(['user_id' => null]);
        $staff->delete();

        ActivityLogger::log('staff.deleted', $staff, "Deleted staff member {$staff->name}");

        return redirect()->route('staff.index')->with('status', 'Staff member deleted successfully.');
    }

    private function assignableUsers(?Staff $staff = null)
    {
        return User::query()
            ->where(function ($query) use ($staff) {
                $query->whereDoesntHave('staff');

                if ($staff?->user_id) {
                    $query->orWhere('id', $staff->user_id);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }
}
