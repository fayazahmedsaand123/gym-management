<?php

namespace Tests\Feature;

use App\Models\DietMeal;
use App\Models\DietPlan;
use App\Models\Member;
use App\Models\Role;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DietPlanManagementTest extends TestCase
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

    private function makeMember(array $attributes = []): Member
    {
        return Member::create(array_merge([
            'member_code' => 'GYM-00001',
            'full_name' => 'Ali Raza',
            'phone' => '03009998888',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ], $attributes));
    }

    private function makeTrainer(array $attributes = []): Trainer
    {
        return Trainer::create(array_merge([
            'trainer_code' => 'TRN-00001',
            'full_name' => 'Hamza Ali',
            'phone' => '03001234567',
            'joining_date' => '2026-01-01',
            'status' => 'active',
        ], $attributes));
    }

    private function makePlan(Member $member, ?Trainer $trainer = null, array $attributes = []): DietPlan
    {
        return DietPlan::create(array_merge([
            'name' => 'Fat Loss Plan',
            'member_id' => $member->id,
            'trainer_id' => $trainer?->id,
            'goal' => 'Fat loss',
            'meals_per_day' => 4,
            'calories_target' => 1800,
            'protein_target' => 130,
            'carbohydrate_target' => 180,
            'fat_target' => 55,
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-01',
            'status' => 'active',
        ], $attributes));
    }

    public function test_diet_plans_index_lists_and_filters_plans(): void
    {
        $this->actingAs($this->admin());
        $member = $this->makeMember();
        $trainer = $this->makeTrainer();

        $this->makePlan($member, $trainer);
        $this->makePlan($member, null, [
            'name' => 'Muscle Gain Plan',
            'goal' => 'Muscle gain',
            'status' => 'completed',
        ]);

        $this->get(route('diet-plans.index'))
            ->assertOk()
            ->assertSee('Fat Loss Plan')
            ->assertSee('Muscle Gain Plan')
            ->assertSee('Hamza Ali');

        $this->get(route('diet-plans.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('Fat Loss Plan')
            ->assertDontSee('Muscle Gain Plan');

        $this->get(route('diet-plans.index', ['search' => 'Ali Raza']))
            ->assertOk()
            ->assertSee('Fat Loss Plan')
            ->assertSee('Muscle Gain Plan');

        $this->get(route('diet-plans.index', ['trainer_id' => $trainer->id]))
            ->assertOk()
            ->assertSee('Fat Loss Plan')
            ->assertDontSee('Muscle Gain Plan');
    }

    public function test_diet_plan_can_be_created_updated_and_deleted_with_meals(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $trainer = $this->makeTrainer();

        $response = $this->actingAs($admin)->post(route('diet-plans.store'), [
            'name' => 'Maintenance Plan',
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'goal' => 'Maintain weight',
            'meals_per_day' => 3,
            'calories_target' => 2200,
            'protein_target' => 150,
            'carbohydrate_target' => 250,
            'fat_target' => 70,
            'start_date' => '2026-02-01',
            'end_date' => '2026-05-01',
            'status' => 'active',
            'notes' => 'Focus on whole foods',
        ]);

        $plan = DietPlan::firstOrFail();

        $response->assertRedirect(route('diet-plans.show', $plan));
        $this->assertSame('Maintenance Plan', $plan->name);
        $this->assertSame('2200', (string) $plan->calories_target);

        $this->actingAs($admin)->put(route('diet-plans.update', $plan), [
            'name' => 'Maintenance Plan v2',
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'goal' => 'Maintain weight',
            'meals_per_day' => 4,
            'calories_target' => 2300,
            'start_date' => '2026-02-01',
            'end_date' => '2026-05-01',
            'status' => 'completed',
        ])->assertRedirect(route('diet-plans.show', $plan));

        $plan->refresh();
        $this->assertSame('Maintenance Plan v2', $plan->name);
        $this->assertSame('completed', $plan->status);
        $this->assertSame('4', (string) $plan->meals_per_day);

        DietMeal::create([
            'diet_plan_id' => $plan->id,
            'meal_name' => 'Breakfast',
            'calories' => 500,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)->delete(route('diet-plans.destroy', $plan))
            ->assertRedirect(route('diet-plans.index'));

        $this->assertSoftDeleted($plan);
        $this->assertSame(0, DietMeal::count());
    }

    public function test_meals_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $plan = $this->makePlan($this->makeMember());

        $this->actingAs($admin)->post(route('diet-plans.meals.store', $plan), [
            'meal_name' => 'Breakfast',
            'meal_time' => '08:00',
            'description' => 'Oats, eggs and fruit',
            'calories' => 550,
            'protein' => 35,
            'carbohydrate' => 60,
            'fat' => 18,
        ])->assertRedirect(route('diet-plans.show', $plan));

        $meal = DietMeal::firstOrFail();
        $this->assertSame($plan->id, $meal->diet_plan_id);
        $this->assertSame(1, (int) $meal->sort_order);

        $this->actingAs($admin)->put(route('diet-plans.meals.update', [$plan, $meal]), [
            'meal_name' => 'Post-workout meal',
            'meal_time' => '10:30',
            'description' => 'Protein shake and banana',
            'calories' => 400,
            'protein' => 40,
            'carbohydrate' => 45,
            'fat' => 8,
            'sort_order' => 2,
        ])->assertRedirect(route('diet-plans.show', $plan));

        $meal->refresh();
        $this->assertSame('Post-workout meal', $meal->meal_name);
        $this->assertSame('400', (string) $meal->calories);

        $this->actingAs($admin)->delete(route('diet-plans.meals.destroy', [$plan, $meal]))
            ->assertRedirect(route('diet-plans.show', $plan));

        $this->assertSame(0, DietMeal::count());
    }

    public function test_meal_from_another_plan_is_rejected(): void
    {
        $admin = $this->admin();
        $member = $this->makeMember();
        $plan = $this->makePlan($member);
        $otherPlan = $this->makePlan($member, null, ['name' => 'Other Plan']);
        $meal = DietMeal::create([
            'diet_plan_id' => $otherPlan->id,
            'meal_name' => 'Lunch',
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)
            ->put(route('diet-plans.meals.update', [$plan, $meal]), [
                'meal_name' => 'Hijacked meal',
            ])
            ->assertNotFound();

        $this->assertSame('Lunch', $meal->fresh()->meal_name);
    }

    public function test_diet_plan_pages_render(): void
    {
        $this->actingAs($this->admin());
        $plan = $this->makePlan($this->makeMember(), $this->makeTrainer());

        DietMeal::create([
            'diet_plan_id' => $plan->id,
            'meal_name' => 'Breakfast',
            'calories' => 500,
            'sort_order' => 1,
        ]);

        $this->get(route('diet-plans.index'))->assertOk()->assertSee('Diet Plans');
        $this->get(route('diet-plans.create'))->assertOk()->assertSee('Add Diet Plan');
        $this->get(route('diet-plans.show', $plan))->assertOk()->assertSee('Meal schedule')->assertSee('Breakfast');
        $this->get(route('diet-plans.edit', $plan))->assertOk()->assertSee('Edit Diet Plan');
    }
}
