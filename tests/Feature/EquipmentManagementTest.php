<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\EquipmentMaintenance;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $role = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super-admin',
            'is_system' => true,
        ]);

        return User::create([
            'name' => 'Gym Admin',
            'email' => 'admin@example.com',
            'password' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);
    }

    private function makeEquipment(array $attributes = []): Equipment
    {
        return Equipment::create(array_merge([
            'equipment_code' => 'EQP-00001',
            'name' => 'Treadmill',
            'category' => 'Cardio',
            'brand' => 'Life Fitness',
            'purchase_date' => '2026-01-01',
            'purchase_price' => 250000,
            'condition' => 'good',
            'quantity' => 2,
            'location' => 'Main floor',
            'last_maintenance_date' => '2026-01-05',
            'next_maintenance_date' => '2027-07-05',
            'status' => 'available',
        ], $attributes));
    }

    private function makeMaintenance(Equipment $equipment, array $attributes = []): EquipmentMaintenance
    {
        return EquipmentMaintenance::create(array_merge([
            'equipment_id' => $equipment->id,
            'maintenance_date' => '2026-02-01',
            'type' => 'routine',
            'cost' => 5000,
            'vendor' => 'FitCare Services',
            'description' => 'Belt lubrication and calibration',
            'next_due_date' => '2026-08-01',
        ], $attributes));
    }

    public function test_equipment_index_lists_and_filters_items(): void
    {
        $this->actingAs($this->admin());

        $this->makeEquipment();
        $this->makeEquipment([
            'equipment_code' => 'EQP-00002',
            'name' => 'Bench Press',
            'category' => 'Strength',
            'condition' => 'out_of_order',
            'next_maintenance_date' => today()->toDateString(),
        ]);

        $this->get(route('equipment.index'))
            ->assertOk()
            ->assertSee('Treadmill')
            ->assertSee('Bench Press')
            ->assertSee('Main floor');

        $this->get(route('equipment.index', ['category' => 'Strength']))
            ->assertOk()
            ->assertSee('Bench Press')
            ->assertDontSee('Treadmill');

        $this->get(route('equipment.index', ['due' => 1]))
            ->assertOk()
            ->assertSee('Bench Press')
            ->assertDontSee('Treadmill');
    }

    public function test_equipment_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('equipment.store'), [
            'name' => 'Rowing Machine',
            'category' => 'Cardio',
            'brand' => 'Concept2',
            'purchase_date' => '2026-02-01',
            'purchase_price' => 180000,
            'condition' => 'new',
            'quantity' => 3,
            'location' => 'Studio 1',
            'last_maintenance_date' => '2026-02-05',
            'next_maintenance_date' => '2026-08-05',
            'status' => 'available',
            'notes' => 'Added during expansion',
        ]);

        $equipment = Equipment::firstOrFail();

        $response->assertRedirect(route('equipment.show', $equipment));
        $this->assertSame('EQP-00001', $equipment->equipment_code);
        $this->assertSame('Rowing Machine', $equipment->name);
        $this->assertSame('3', (string) $equipment->quantity);

        $this->actingAs($admin)->put(route('equipment.update', $equipment), [
            'name' => 'Rowing Machine Pro',
            'category' => 'Cardio',
            'condition' => 'good',
            'quantity' => 4,
            'location' => 'Main floor',
            'status' => 'in_use',
        ])->assertRedirect(route('equipment.show', $equipment));

        $equipment->refresh();
        $this->assertSame('Rowing Machine Pro', $equipment->name);
        $this->assertSame('in_use', $equipment->status);
        $this->assertSame('4', (string) $equipment->quantity);

        $this->actingAs($admin)->delete(route('equipment.destroy', $equipment))
            ->assertRedirect(route('equipment.index'));

        $this->assertSoftDeleted($equipment);
    }

    public function test_equipment_with_maintenance_history_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $equipment = $this->makeEquipment();
        $this->makeMaintenance($equipment);

        $response = $this->actingAs($admin)
            ->from(route('equipment.show', $equipment))
            ->delete(route('equipment.destroy', $equipment));

        $response->assertRedirect(route('equipment.show', $equipment));
        $response->assertSessionHasErrors('equipment');
        $this->assertNotSoftDeleted($equipment);
    }

    public function test_maintenance_record_updates_equipment_dates(): void
    {
        $admin = $this->admin();
        $equipment = $this->makeEquipment([
            'last_maintenance_date' => null,
            'next_maintenance_date' => null,
        ]);

        $this->actingAs($admin)->post(route('equipment.maintenance.store'), [
            'equipment_id' => $equipment->id,
            'maintenance_date' => '2026-03-15',
            'type' => 'repair',
            'cost' => 7500,
            'vendor' => 'GymFix',
            'description' => 'Replaced running belt',
            'next_due_date' => '2026-09-15',
        ])->assertRedirect();

        $record = EquipmentMaintenance::firstOrFail();
        $this->assertSame($admin->id, $record->performed_by);
        $this->assertSame('7500.00', $record->cost);

        $equipment->refresh();
        $this->assertSame('2026-03-15', $equipment->last_maintenance_date->toDateString());
        $this->assertSame('2026-09-15', $equipment->next_maintenance_date->toDateString());
    }

    public function test_maintenance_record_can_be_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $equipment = $this->makeEquipment();
        $record = $this->makeMaintenance($equipment);

        $this->actingAs($admin)->put(route('equipment.maintenance.update', $record), [
            'equipment_id' => $equipment->id,
            'maintenance_date' => '2026-02-10',
            'type' => 'inspection',
            'cost' => 1500,
            'vendor' => 'FitCare Services',
            'description' => 'Annual safety inspection',
            'next_due_date' => '2026-08-10',
        ])->assertRedirect();

        $record->refresh();
        $this->assertSame('inspection', $record->type);
        $this->assertSame('2026-02-10', $record->maintenance_date->toDateString());

        $equipment->refresh();
        $this->assertSame('2026-02-10', $equipment->last_maintenance_date->toDateString());

        $this->actingAs($admin)->delete(route('equipment.maintenance.destroy', $record))
            ->assertRedirect();

        $this->assertSoftDeleted($record);

        $equipment->refresh();
        $this->assertNull($equipment->last_maintenance_date);
        $this->assertNull($equipment->next_maintenance_date);
    }

    public function test_maintenance_page_filters_records(): void
    {
        $this->actingAs($this->admin());

        $equipment = $this->makeEquipment();
        $this->makeMaintenance($equipment);
        $this->makeMaintenance($equipment, [
            'maintenance_date' => '2026-03-01',
            'type' => 'repair',
            'vendor' => 'GymFix',
            'next_due_date' => today()->toDateString(),
        ]);

        $this->get(route('equipment.maintenance'))
            ->assertOk()
            ->assertSee('FitCare Services')
            ->assertSee('GymFix');

        $this->get(route('equipment.maintenance', ['type' => 'repair']))
            ->assertOk()
            ->assertSee('GymFix')
            ->assertDontSee('FitCare Services');

        $this->get(route('equipment.maintenance', ['due' => 1]))
            ->assertOk()
            ->assertSee('GymFix');
    }

    public function test_equipment_pages_render(): void
    {
        $this->actingAs($this->admin());
        $equipment = $this->makeEquipment();
        $this->makeMaintenance($equipment);

        $this->get(route('equipment.index'))->assertOk()->assertSee('Equipment');
        $this->get(route('equipment.create'))->assertOk()->assertSee('Add Equipment');
        $this->get(route('equipment.show', $equipment))->assertOk()->assertSee('Maintenance history');
        $this->get(route('equipment.edit', $equipment))->assertOk()->assertSee('Edit Equipment');
    }
}
