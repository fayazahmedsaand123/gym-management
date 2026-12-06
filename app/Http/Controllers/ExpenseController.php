<?php

namespace App\Http\Controllers;

use App\Http\Requests\Expense\StoreExpenseRequest;
use App\Http\Requests\Expense\UpdateExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\ActivityLogger;
use App\Services\ReferenceGenerator;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $search = $request->string('search')->toString();
        $categoryId = $request->integer('category_id');
        $method = $request->string('method')->toString();
        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->toDateString()
            : now()->startOfMonth()->toDateString();
        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->toDateString()
            : today()->toDateString();

        $base = Expense::query()
            ->with(['category', 'creator'])
            ->search($search)
            ->when($categoryId, fn ($query) => $query->where('expense_category_id', $categoryId))
            ->when(in_array($method, array_keys(Expense::METHODS), true), fn ($query) => $query->where('payment_method', $method))
            ->whereBetween('expense_date', [$from, $to]);

        $expenses = (clone $base)
            ->latest('expense_date')
            ->latest('id')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'total' => (clone $base)->sum('amount'),
            'count' => (clone $base)->count(),
            'average' => (clone $base)->avg('amount') ?? 0,
            'categories' => (clone $base)->distinct('expense_category_id')->count('expense_category_id'),
        ];

        return view('expenses.index', [
            'expenses' => $expenses,
            'stats' => $stats,
            'categories' => ExpenseCategory::withCount('expenses')->orderBy('name')->get(),
            'search' => $search,
            'categoryId' => $categoryId,
            'method' => $method,
            'from' => $from,
            'to' => $to,
            'methods' => Expense::METHODS,
        ]);
    }

    public function create(): View
    {
        return view('expenses.create', [
            'categories' => ExpenseCategory::active()->orderBy('name')->get(),
            'methods' => Expense::METHODS,
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['expense_code'] = ReferenceGenerator::expenseCode();
        $data['created_by'] = auth()->id();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('expenses', 'public');
        }

        $expense = Expense::create($data);

        ActivityLogger::log(
            'expense.created',
            $expense,
            "Recorded expense {$expense->expense_code}",
            ['amount' => $expense->amount]
        );

        return redirect()->route('expenses.index')->with('status', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', [
            'expense' => $expense,
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'methods' => Expense::METHODS,
        ]);
    }

    public function update(UpdateExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            if ($expense->attachment) {
                Storage::disk('public')->delete($expense->attachment);
            }

            $data['attachment'] = $request->file('attachment')->store('expenses', 'public');
        }

        $expense->update($data);

        ActivityLogger::log(
            'expense.updated',
            $expense,
            "Updated expense {$expense->expense_code}",
            ['amount' => $expense->amount]
        );

        return redirect()->route('expenses.index')->with('status', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->attachment) {
            Storage::disk('public')->delete($expense->attachment);
        }

        ActivityLogger::log(
            'expense.deleted',
            $expense,
            "Deleted expense {$expense->expense_code}"
        );

        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'Expense deleted successfully.');
    }
}
