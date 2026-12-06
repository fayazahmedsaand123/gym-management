<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseManagementTest extends TestCase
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

    private function makeCategory(array $attributes = []): ExpenseCategory
    {
        return ExpenseCategory::create(array_merge([
            'name' => 'Utilities',
            'description' => 'Monthly utility bills',
            'is_active' => true,
        ], $attributes));
    }

    private function makeExpense(ExpenseCategory $category, array $attributes = []): Expense
    {
        return Expense::create(array_merge([
            'expense_code' => 'EXP-00001',
            'expense_category_id' => $category->id,
            'title' => 'Electricity bill',
            'amount' => 15000,
            'payment_method' => 'cash',
            'expense_date' => today()->toDateString(),
            'description' => 'Main hall electricity',
        ], $attributes));
    }

    public function test_expenses_index_lists_and_filters_expenses(): void
    {
        $this->actingAs($this->admin());
        $utilities = $this->makeCategory();
        $maintenance = $this->makeCategory(['name' => 'Maintenance', 'description' => null]);

        $this->makeExpense($utilities);
        $this->makeExpense($maintenance, [
            'expense_code' => 'EXP-00002',
            'title' => 'Treadmill repair',
            'amount' => 5000,
        ]);

        $this->get(route('expenses.index'))
            ->assertOk()
            ->assertSee('Electricity bill')
            ->assertSee('Treadmill repair')
            ->assertSee('Utilities')
            ->assertSee('Maintenance');

        $this->get(route('expenses.index', ['category_id' => $maintenance->id]))
            ->assertOk()
            ->assertSee('Treadmill repair')
            ->assertDontSee('Electricity bill');
    }

    public function test_expense_can_be_created(): void
    {
        $admin = $this->admin();
        $category = $this->makeCategory();

        $response = $this->actingAs($admin)->post(route('expenses.store'), [
            'expense_category_id' => $category->id,
            'title' => 'Water bill',
            'amount' => 3500,
            'payment_method' => 'bank_transfer',
            'expense_date' => today()->toDateString(),
            'description' => 'Monthly water charges',
        ]);

        $expense = Expense::firstOrFail();

        $response->assertRedirect(route('expenses.index'));
        $this->assertSame('EXP-00001', $expense->expense_code);
        $this->assertSame($admin->id, $expense->created_by);
        $this->assertSame('3500.00', $expense->amount);
        $this->assertSame('bank_transfer', $expense->payment_method);
    }

    public function test_expense_can_be_updated_and_deleted(): void
    {
        $admin = $this->admin();
        $category = $this->makeCategory();
        $expense = $this->makeExpense($category);

        $this->actingAs($admin)->put(route('expenses.update', $expense), [
            'expense_category_id' => $category->id,
            'title' => 'Electricity bill updated',
            'amount' => 18000,
            'payment_method' => 'card',
            'expense_date' => today()->toDateString(),
            'description' => 'Updated bill',
        ])->assertRedirect(route('expenses.index'));

        $expense->refresh();
        $this->assertSame('Electricity bill updated', $expense->title);
        $this->assertSame('18000.00', $expense->amount);
        $this->assertSame('card', $expense->payment_method);

        $this->actingAs($admin)->delete(route('expenses.destroy', $expense))
            ->assertRedirect(route('expenses.index'));

        $this->assertSoftDeleted($expense);
    }

    public function test_expense_category_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('expense-categories.store'), [
            'name' => 'Equipment',
            'description' => 'Repairs and replacements',
            'is_active' => 1,
        ])->assertRedirect();

        $category = ExpenseCategory::where('name', 'Equipment')->firstOrFail();
        $this->assertTrue($category->is_active);

        $this->actingAs($admin)->put(route('expense-categories.update', $category), [
            'name' => 'Equipment & Repairs',
            'description' => 'Repairs and replacements',
        ])->assertRedirect();

        $category->refresh();
        $this->assertSame('Equipment & Repairs', $category->name);
        $this->assertFalse($category->is_active);

        $this->actingAs($admin)->delete(route('expense-categories.destroy', $category))
            ->assertRedirect();

        $this->assertSoftDeleted($category);
    }

    public function test_category_with_expenses_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $category = $this->makeCategory();
        $this->makeExpense($category);

        $response = $this->actingAs($admin)
            ->from(route('expenses.index'))
            ->delete(route('expense-categories.destroy', $category));

        $response->assertRedirect(route('expenses.index'));
        $response->assertSessionHasErrors('category');
        $this->assertNotSoftDeleted($category);
    }

    public function test_expense_pages_render(): void
    {
        $this->actingAs($this->admin());
        $category = $this->makeCategory();
        $expense = $this->makeExpense($category);

        $this->get(route('expenses.index'))->assertOk()->assertSee('Expenses');
        $this->get(route('expenses.create'))->assertOk()->assertSee('Add Expense');
        $this->get(route('expenses.edit', $expense))->assertOk()->assertSee('Edit Expense');
    }
}
