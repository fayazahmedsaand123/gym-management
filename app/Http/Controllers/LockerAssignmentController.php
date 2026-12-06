<?php

namespace App\Http\Controllers;

use App\Http\Requests\Locker\StoreLockerAssignmentRequest;
use App\Models\Locker;
use App\Models\LockerAssignment;
use App\Models\Member;
use App\Services\LockerAssignmentService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class LockerAssignmentController extends Controller
{
    public function store(
        StoreLockerAssignmentRequest $request,
        LockerAssignmentService $lockerAssignmentService
    ): RedirectResponse {
        $data = $request->validated();

        try {
            $assignment = $lockerAssignmentService->assign(
                Locker::findOrFail($data['locker_id']),
                Member::findOrFail($data['member_id']),
                Carbon::parse($data['start_date']),
                Carbon::parse($data['end_date']),
                (float) $data['price'],
                $data['payment_method'],
                $data['payment_status'],
                $data['notes'] ?? null,
                auth()->id()
            );
        } catch (ValidationException $exception) {
            return back()->withInput()->withErrors($exception->errors());
        }

        return redirect()
            ->route('lockers.show', $assignment->locker_id)
            ->with('status', 'Locker assigned successfully.');
    }

    public function release(
        LockerAssignment $lockerAssignment,
        LockerAssignmentService $lockerAssignmentService
    ): RedirectResponse {
        try {
            $lockerAssignmentService->release($lockerAssignment);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        }

        return back()->with('status', 'Locker assignment released successfully.');
    }
}
