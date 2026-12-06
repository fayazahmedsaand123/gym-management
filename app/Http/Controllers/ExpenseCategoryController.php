<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expense\StoreExpenseCategoryRequest;
use App\Http\Requests\Expense\UpdateExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class ExpenseCategoryController extends Controller
{
    public function store(StoreExpenseCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $category = ExpenseCategory::create($data);

        ActivityLogger::log(
            'expense_category.created',
            $category,
            "Created expense category {$category->name}"
        );

        return back()->with('status', 'Expense category created successfully.');
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        $expenseCategory->update($data);

        ActivityLogger::log(
            'expense_category.updated',
            $expenseCategory,
            "Updated expense category {$expenseCategory->name}"
        );

        return back()->with('status', 'Expense category updated successfully.');
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        if ($expenseCategory->expenses()->withTrashed()->exists()) {
            return back()->withErrors([
                'category' => 'This category has expenses and cannot be deleted. Deactivate it instead.',
            ]);
        }

        ActivityLogger::log(
            'expense_category.deleted',
            $expenseCategory,
            "Deleted expense category {$expenseCategory->name}"
        );

        $expenseCategory->delete();

        return back()->with('status', 'Expense category deleted successfully.');
    }
}
