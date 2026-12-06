<?php

namespace App\Http\Controllers;

use App\Http\Requests\Locker\StoreLockerRequest;
use App\Http\Requests\Locker\UpdateLockerRequest;
use App\Models\Locker;
use App\Models\Member;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LockerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $location = $request->string('location')->toString();

        $base = Locker::query()
            ->with(['activeAssignment.member'])
            ->withCount('assignments')
            ->search($search)
            ->when(in_array($status, array_keys(Locker::STATUSES), true), fn ($query) => $query->where('status', $status))
            ->when($location !== '', fn ($query) => $query->where('location', $location));

        $lockers = (clone $base)
            ->orderBy('locker_number')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'total' => Locker::query()->count(),
            'available' => Locker::query()->where('status', 'available')->count(),
            'occupied' => Locker::query()->where('status', 'occupied')->count(),
            'maintenance' => Locker::query()->where('status', 'maintenance')->count(),
        ];

        return view('lockers.index', [
            'lockers' => $lockers,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
            'location' => $location,
            'locations' => $this->locations(),
            'statuses' => Locker::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('lockers.create', [
            'locations' => $this->locations(),
            'statuses' => Locker::STATUSES,
        ]);
    }

    public function store(StoreLockerRequest $request): RedirectResponse
    {
        $locker = Locker::create($request->validated());

        ActivityLogger::log(
            'locker.created',
            $locker,
            "Added locker {$locker->locker_number}"
        );

        return redirect()->route('lockers.show', $locker)->with('status', 'Locker added successfully.');
    }

    public function show(Locker $locker): View
    {
        $locker->load(['activeAssignment.member']);

        $assignments = $locker->assignments()
            ->with('member')
            ->latest('start_date')
            ->latest('id')
            ->get();

        $members = Member::query()
            ->where('status', 'active')
            ->orderBy('full_name')
            ->get();

        return view('lockers.show', compact('locker', 'assignments', 'members'));
    }

    public function edit(Locker $locker): View
    {
        return view('lockers.edit', [
            'locker' => $locker,
            'locations' => $this->locations(),
            'statuses' => Locker::STATUSES,
        ]);
    }

    public function update(UpdateLockerRequest $request, Locker $locker): RedirectResponse
    {
        $data = $request->validated();

        if ($locker->activeAssignment()->exists() && $data['status'] !== 'occupied') {
            return back()->withInput()->withErrors([
                'status' => 'Release the active assignment before changing this locker status.',
            ]);
        }

        $locker->update($data);

        ActivityLogger::log(
            'locker.updated',
            $locker,
            "Updated locker {$locker->locker_number}"
        );

        return redirect()->route('lockers.show', $locker)->with('status', 'Locker updated successfully.');
    }

    public function destroy(Locker $locker): RedirectResponse
    {
        if ($locker->assignments()->withTrashed()->exists()) {
            return back()->withErrors([
                'locker' => 'This locker has assignment history and cannot be deleted.',
            ]);
        }

        ActivityLogger::log(
            'locker.deleted',
            $locker,
            "Deleted locker {$locker->locker_number}"
        );

        $locker->delete();

        return redirect()->route('lockers.index')->with('status', 'Locker deleted successfully.');
    }

    private function locations()
    {
        return Locker::query()
            ->whereNotNull('location')
            ->select('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');
    }
}
