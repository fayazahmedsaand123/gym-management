<?php

namespace App\Http\Controllers;

use App\Http\Requests\Equipment\StoreEquipmentRequest;
use App\Http\Requests\Equipment\UpdateEquipmentRequest;
use App\Models\Equipment;
use App\Services\ActivityLogger;
use App\Services\ReferenceGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $condition = $request->string('condition')->toString();
        $category = $request->string('category')->toString();
        $due = $request->boolean('due');

        $base = Equipment::query()
            ->withCount('maintenanceRecords')
            ->search($search)
            ->when(in_array($status, array_keys(Equipment::STATUSES), true), fn ($query) => $query->where('status', $status))
            ->when(in_array($condition, array_keys(Equipment::CONDITIONS), true), fn ($query) => $query->where('condition', $condition))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($due, fn ($query) => $query->dueForMaintenance());

        $equipment = (clone $base)
            ->latest()
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'total' => Equipment::query()->count(),
            'available' => Equipment::query()->where('status', 'available')->count(),
            'due' => Equipment::query()->dueForMaintenance()->count(),
            'out_of_order' => Equipment::query()->where('condition', 'out_of_order')->count(),
        ];

        return view('equipment.index', [
            'equipment' => $equipment,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
            'condition' => $condition,
            'category' => $category,
            'due' => $due,
            'categories' => $this->categories(),
            'statuses' => Equipment::STATUSES,
            'conditions' => Equipment::CONDITIONS,
        ]);
    }

    public function create(): View
    {
        return view('equipment.create', [
            'categories' => $this->categories(),
            'statuses' => Equipment::STATUSES,
            'conditions' => Equipment::CONDITIONS,
        ]);
    }

    public function store(StoreEquipmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['equipment_code'] = ReferenceGenerator::equipmentCode();

        $equipment = Equipment::create($data);

        ActivityLogger::log(
            'equipment.created',
            $equipment,
            "Added equipment {$equipment->name}"
        );

        return redirect()->route('equipment.show', $equipment)->with('status', 'Equipment added successfully.');
    }

    public function show(Equipment $equipment): View
    {
        $equipment->load([
            'maintenanceRecords' => fn ($query) => $query->with('performer')->latest('maintenance_date')->latest('id'),
        ]);

        $stats = [
            'records' => $equipment->maintenanceRecords->count(),
            'maintenance_cost' => $equipment->maintenanceRecords->sum('cost'),
            'last_maintenance' => $equipment->last_maintenance_date,
            'next_maintenance' => $equipment->next_maintenance_date,
        ];

        return view('equipment.show', compact('equipment', 'stats'));
    }

    public function edit(Equipment $equipment): View
    {
        return view('equipment.edit', [
            'equipment' => $equipment,
            'categories' => $this->categories(),
            'statuses' => Equipment::STATUSES,
            'conditions' => Equipment::CONDITIONS,
        ]);
    }

    public function update(UpdateEquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        ActivityLogger::log(
            'equipment.updated',
            $equipment,
            "Updated equipment {$equipment->name}"
        );

        return redirect()->route('equipment.show', $equipment)->with('status', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->maintenanceRecords()->withTrashed()->exists()) {
            return back()->withErrors([
                'equipment' => 'This equipment has maintenance history and cannot be deleted. Retire it instead.',
            ]);
        }

        ActivityLogger::log(
            'equipment.deleted',
            $equipment,
            "Deleted equipment {$equipment->name}"
        );

        $equipment->delete();

        return redirect()->route('equipment.index')->with('status', 'Equipment deleted successfully.');
    }

    private function categories()
    {
        return Equipment::query()->select('category')->distinct()->orderBy('category')->pluck('category');
    }
}
