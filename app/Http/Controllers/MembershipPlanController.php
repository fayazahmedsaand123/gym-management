<?php

namespace App\Http\Controllers;

use App\Http\Requests\MembershipPlan\StoreMembershipPlanRequest;
use App\Http\Requests\MembershipPlan\UpdateMembershipPlanRequest;
use App\Models\MembershipPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MembershipPlanController extends Controller
{
    public function index(Request $request): View
    {
        $plans = MembershipPlan::query()
            ->withCount([
                'memberships as active_members_count' => fn ($query) => $query->active(),
                'memberships as total_members_count',
            ])
            ->withSum('memberships as revenue', 'price')
            ->orderBy('price')
            ->paginate(config('gym.pagination'));

        return view('membership-plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('membership-plans.create');
    }

    public function store(StoreMembershipPlanRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $data['slug'] = $this->uniqueSlug($data['name']);

        MembershipPlan::create($data);

        return redirect()->route('membership-plans.index')->with('status', 'Membership plan created successfully.');
    }

    public function show(MembershipPlan $membershipPlan): View
    {
        $membershipPlan->load([
            'memberships' => fn ($query) => $query->with('member')->latest('start_date')->limit(20),
        ]);

        $stats = [
            'active_members' => $membershipPlan->memberships()->active()->count(),
            'total_members' => $membershipPlan->memberships()->count(),
            'revenue' => $membershipPlan->memberships()->sum('price'),
        ];

        return view('membership-plans.show', [
            'plan' => $membershipPlan,
            'stats' => $stats,
        ]);
    }

    public function edit(MembershipPlan $membershipPlan): View
    {
        return view('membership-plans.edit', ['plan' => $membershipPlan]);
    }

    public function update(UpdateMembershipPlanRequest $request, MembershipPlan $membershipPlan): RedirectResponse
    {
        $data = $this->prepareData($request->validated());

        if ($data['name'] !== $membershipPlan->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $membershipPlan->id);
        }

        $membershipPlan->update($data);

        return redirect()->route('membership-plans.index')->with('status', 'Membership plan updated successfully.');
    }

    public function destroy(MembershipPlan $membershipPlan): RedirectResponse
    {
        if ($membershipPlan->memberships()->exists()) {
            return back()->withErrors([
                'plan' => 'This plan has membership history and cannot be deleted. Deactivate it instead.',
            ]);
        }

        $membershipPlan->delete();

        return redirect()->route('membership-plans.index')->with('status', 'Membership plan deleted successfully.');
    }

    private function prepareData(array $validated): array
    {
        $features = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['features_text'] ?? '')))
            ->map(fn ($feature) => trim($feature))
            ->filter()
            ->values()
            ->all();

        unset($validated['features_text']);

        $validated['features'] = empty($features) ? null : $features;
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        return $validated;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'plan';
        $slug = $base;
        $counter = 2;

        while (MembershipPlan::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
