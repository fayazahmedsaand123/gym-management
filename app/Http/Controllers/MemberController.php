<?php

namespace App\Http\Controllers;

use App\Http\Requests\Member\RenewMembershipRequest;
use App\Http\Requests\Member\StoreMemberRequest;
use App\Http\Requests\Member\UpdateMemberRequest;
use App\Models\Member;
use App\Models\MembershipPlan;
use App\Services\MembershipService;
use App\Services\ReferenceGenerator;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $gender = $request->string('gender')->toString();
        $planId = $request->integer('plan_id');

        $members = Member::query()
            ->with('currentMembership.plan')
            ->search($search)
            ->when(in_array($status, ['active', 'inactive', 'expired'], true), fn ($query) => $query->where('status', $status))
            ->when(in_array($gender, ['male', 'female', 'other'], true), fn ($query) => $query->where('gender', $gender))
            ->when($planId, function ($query) use ($planId) {
                $query->whereHas('memberships', function ($query) use ($planId) {
                    $query->where('membership_plan_id', $planId)->active();
                });
            })
            ->latest()
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        return view('members.index', [
            'members' => $members,
            'plans' => MembershipPlan::orderBy('name')->get(),
            'search' => $search,
            'status' => $status,
            'gender' => $gender,
            'planId' => $planId,
        ]);
    }

    public function create(): View
    {
        return view('members.create', [
            'plans' => MembershipPlan::active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreMemberRequest $request, MembershipService $membershipService): RedirectResponse
    {
        $validated = $request->validated();
        $planId = $validated['membership_plan_id'] ?? null;
        $startDate = $validated['membership_start_date'] ?? null;
        $discount = (float) ($validated['discount'] ?? 0);
        $paymentMethod = $validated['payment_method'] ?? 'cash';
        $paymentStatus = $validated['payment_status'] ?? 'paid';
        $membershipNotes = $validated['membership_notes'] ?? null;

        unset(
            $validated['membership_plan_id'],
            $validated['membership_start_date'],
            $validated['discount'],
            $validated['payment_method'],
            $validated['payment_status'],
            $validated['membership_notes']
        );

        $validated['member_code'] = ReferenceGenerator::memberCode();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member = DB::transaction(function () use ($validated, $planId, $startDate, $discount, $paymentMethod, $paymentStatus, $membershipNotes, $membershipService) {
            $member = Member::create($validated);

            if ($planId) {
                $plan = MembershipPlan::findOrFail($planId);
                $membershipService->assignPlan(
                    $member,
                    $plan,
                    Carbon::parse($startDate ?? today()),
                    $discount,
                    $paymentMethod,
                    $paymentStatus,
                    $membershipNotes,
                    auth()->id()
                );
            }

            return $member;
        });

        return redirect()->route('members.show', $member)->with('status', 'Member created successfully.');
    }

    public function show(Member $member): View
    {
        $member->load([
            'currentMembership.plan',
            'memberships' => fn ($query) => $query->with('plan')->latest('end_date'),
            'payments' => fn ($query) => $query->latest('payment_date')->limit(10),
            'attendance' => fn ($query) => $query->latest('check_in')->limit(10),
            'measurements' => fn ($query) => $query->latest('measurement_date')->limit(10),
            'dietPlans' => fn ($query) => $query->with('trainer')->latest('start_date')->limit(10),
            'trainingPackages' => fn ($query) => $query->with('package')->latest('start_date')->limit(10),
        ]);

        $stats = [
            'total_paid' => $member->payments()->where('status', 'paid')->sum('total'),
            'attendance_count' => $member->attendance()->count(),
            'measurement_count' => $member->measurements()->count(),
            'active_packages' => $member->trainingPackages()->where('status', 'active')->count(),
        ];

        return view('members.show', compact('member', 'stats'));
    }

    public function edit(Member $member): View
    {
        return view('members.edit', compact('member'));
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($member->photo && ! Str::startsWith($member->photo, ['http://', 'https://'])) {
                Storage::disk('public')->delete($member->photo);
            }

            $data['photo'] = $request->file('photo')->store('members', 'public');
        }

        $member->update($data);

        return redirect()->route('members.show', $member)->with('status', 'Member updated successfully.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('members.index')->with('status', 'Member deleted successfully.');
    }

    public function renewForm(Member $member): View
    {
        $member->load('currentMembership.plan');

        $defaultStart = $member->currentMembership && $member->currentMembership->end_date->isFuture()
            ? $member->currentMembership->end_date->copy()->addDay()
            : today();

        return view('members.renew', [
            'member' => $member,
            'plans' => MembershipPlan::active()->orderBy('name')->get(),
            'defaultStart' => $defaultStart,
        ]);
    }

    public function renew(RenewMembershipRequest $request, Member $member, MembershipService $membershipService): RedirectResponse
    {
        $validated = $request->validated();
        $plan = MembershipPlan::findOrFail($validated['membership_plan_id']);

        $membershipService->assignPlan(
            $member,
            $plan,
            Carbon::parse($validated['start_date']),
            (float) ($validated['discount'] ?? 0),
            $validated['payment_method'],
            $validated['payment_status'],
            $validated['notes'] ?? null,
            auth()->id()
        );

        return redirect()->route('members.show', $member)->with('status', 'Membership renewed successfully.');
    }

    public function card(Member $member): View
    {
        $member->load('currentMembership.plan');

        return view('members.card', compact('member'));
    }
}
