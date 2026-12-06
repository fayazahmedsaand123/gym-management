<?php

namespace App\Http\Controllers;

use App\Http\Requests\Equipment\StoreEquipmentMaintenanceRequest;
use App\Http\Requests\Equipment\UpdateEquipmentMaintenanceRequest;
use App\Models\Equipment;
use App\Models\EquipmentMaintenance;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentMaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $type = $request->string('type')->toString();
        $due = $request->boolean('due');

        $base = EquipmentMaintenance::query()
            ->with(['equipment', 'performer'])
            ->search($search)
            ->when(in_array($type, array_keys(EquipmentMaintenance::TYPES), true), fn ($query) => $query->where('type', $type))
            ->when($due, fn ($query) => $query->dueSoon());

        $maintenance = (clone $base)
            ->latest('maintenance_date')
            ->latest('id')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'records' => (clone $base)->count(),
            'cost' => (clone $base)->sum('cost'),
            'due' => EquipmentMaintenance::query()->dueSoon()->count(),
            'repairs' => (clone $base)->where('type', 'repair')->count(),
        ];

        return view('equipment.maintenance', [
            'maintenance' => $maintenance,
            'stats' => $stats,
            'equipmentOptions' => Equipment::orderBy('name')->get(),
            'search' => $search,
            'type' => $type,
            'due' => $due,
            'types' => EquipmentMaintenance::TYPES,
        ]);
    }

    public function store(StoreEquipmentMaintenanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['performed_by'] = auth()->id();

        $record = EquipmentMaintenance::create($data);
        $this->syncEquipmentDates($record->equipment);

        ActivityLogger::log(
            'equipment_maintenance.created',
            $record,
            "Recorded maintenance for {$record->equipment?->name}",
            ['cost' => $record->cost]
        );

        return back()->with('status', 'Maintenance record added successfully.');
    }

    public function update(UpdateEquipmentMaintenanceRequest $request, EquipmentMaintenance $equipmentMaintenance): RedirectResponse
    {
        $previousEquipmentId = $equipmentMaintenance->equipment_id;

        $equipmentMaintenance->update($request->validated());

        $this->syncEquipmentDates($equipmentMaintenance->equipment);

        if ($previousEquipmentId !== $equipmentMaintenance->equipment_id) {
            $previousEquipment = Equipment::find($previousEquipmentId);

            if ($previousEquipment) {
                $this->syncEquipmentDates($previousEquipment);
            }
        }

        ActivityLogger::log(
            'equipment_maintenance.updated',
            $equipmentMaintenance,
            'Updated an equipment maintenance record',
            ['cost' => $equipmentMaintenance->cost]
        );

        return back()->with('status', 'Maintenance record updated successfully.');
    }

    public function destroy(EquipmentMaintenance $equipmentMaintenance): RedirectResponse
    {
        $equipment = $equipmentMaintenance->equipment;

        ActivityLogger::log(
            'equipment_maintenance.deleted',
            $equipmentMaintenance,
            'Deleted an equipment maintenance record'
        );

        $equipmentMaintenance->delete();

        if ($equipment) {
            $this->syncEquipmentDates($equipment);
        }

        return back()->with('status', 'Maintenance record deleted successfully.');
    }

    private function syncEquipmentDates(?Equipment $equipment): void
    {
        if (! $equipment) {
            return;
        }

        $latest = $equipment->maintenanceRecords()
            ->latest('maintenance_date')
            ->latest('id')
            ->first();

        $equipment->update([
            'last_maintenance_date' => $latest?->maintenance_date,
            'next_maintenance_date' => $latest?->next_due_date,
        ]);
    }
}
