<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainingPackage\AssignTrainingPackageRequest;
use App\Models\Member;
use App\Models\MemberTrainingPackage;
use App\Models\Trainer;
use App\Models\TrainingPackage;
use App\Services\ActivityLogger;
use App\Services\TrainingPackageService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberTrainingPackageController extends Controller
{
    public function create(Member $member): View
    {
        return view('member-packages.create', [
            'member' => $member,
            'packages' => TrainingPackage::active()->with('trainer')->orderBy('name')->get(),
            'trainers' => Trainer::active()->orderBy('full_name')->get(),
        ]);
    }

    public function store(
        AssignTrainingPackageRequest $request,
        Member $member,
        TrainingPackageService $trainingPackageService
    ): RedirectResponse {
        $validated = $request->validated();
        $package = TrainingPackage::findOrFail($validated['training_package_id']);

        $trainingPackageService->assign(
            $member,
            $package,
            Carbon::parse($validated['start_date']),
            $validated['trainer_id'] ?? null,
            $validated['total_sessions'] ?? null,
            (float) ($validated['discount'] ?? 0),
            $validated['payment_method'],
            $validated['payment_status'],
            $validated['notes'] ?? null,
            auth()->id()
        );

        return redirect()->route('members.show', $member)->with('status', 'Training package assigned successfully.');
    }

    public function consumeSession(MemberTrainingPackage $memberTrainingPackage): RedirectResponse
    {
        if ($memberTrainingPackage->status !== 'active') {
            return back()->withErrors(['package' => 'Only active packages can record sessions.']);
        }

        if ($memberTrainingPackage->remainingSessions() <= 0) {
            return back()->withErrors(['package' => 'This package has no remaining sessions.']);
        }

        $memberTrainingPackage->increment('used_sessions');
        $memberTrainingPackage->refresh();

        if ($memberTrainingPackage->remainingSessions() === 0) {
            $memberTrainingPackage->update(['status' => 'completed']);
        }

        ActivityLogger::log(
            'training_package.session_used',
            $memberTrainingPackage,
            'Recorded a training session',
            ['used_sessions' => $memberTrainingPackage->used_sessions]
        );

        return redirect()
            ->route('members.show', $memberTrainingPackage->member_id)
            ->with('status', 'Training session recorded.');
    }

    public function cancel(MemberTrainingPackage $memberTrainingPackage): RedirectResponse
    {
        if ($memberTrainingPackage->status !== 'active') {
            return back()->withErrors(['package' => 'Only active packages can be cancelled.']);
        }

        $memberTrainingPackage->update(['status' => 'cancelled']);

        ActivityLogger::log(
            'training_package.cancelled',
            $memberTrainingPackage,
            'Cancelled a training package assignment'
        );

        return redirect()
            ->route('members.show', $memberTrainingPackage->member_id)
            ->with('status', 'Training package cancelled.');
    }
}
