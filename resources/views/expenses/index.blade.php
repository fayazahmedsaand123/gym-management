@extends('layouts.app')

@section('title', 'Expenses')
@section('subtitle', 'Track gym operating expenses and categories.')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Expenses</li>
@endsection

@section('actions')
    <a href="#expense-categories" class="btn btn-light btn-sm">
        <i class="bi bi-tags me-1"></i> Categories
    </a>
    @can('permission', 'expenses.create')
        <a href="{{ route('expenses.create') }}" class="btn btn-accent btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Expense
        </a>
    @endcan
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-receipt"></i></span>
                    <span class="stat-label">Total expenses</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['total'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-list-check"></i></span>
                    <span class="stat-label">Records</span>
                </div>
                <div class="stat-value">{{ number_format($stats['count']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-calculator"></i></span>
                    <span class="stat-label">Average expense</span>
                </div>
                <div class="stat-value">{{ config('gym.currency_symbol') }}{{ number_format($stats['average'], 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="stat-icon stat-icon-sm"><i class="bi bi-tags"></i></span>
                    <span class="stat-label">Categories used</span>
                </div>
                <div class="stat-value">{{ number_format($stats['categories']) }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('expenses.index') }}" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-lg-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Expense code, title or description">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="category_id" class="form-label">Category</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="method" class="form-label">Method</label>
                    <select id="method" name="method" class="form-select">
                        <option value="">All methods</option>
                        @foreach ($methods as $value => $label)
                            <option value="{{ $value }}" @selected($method === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3 col-lg-1">
                    <label for="from" class="form-label">From</label>
                    <input id="from" type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div class="col-3 col-lg-1">
                    <label for="to" class="form-label">To</label>
                    <input id="to" type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-dark-soft w-100" title="Filter">
                        <i class="bi bi-funnel"></i>
                    </button>
                </div>
                <div class="col-6 col-lg-2">
                    <a href="{{ route('expenses.index') }}" class="btn btn-light w-100">This month</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Expense</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Date</th>
                            <th>Added by</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $expense->title }}</div>
                                    <div class="text-muted small">{{ $expense->expense_code }}</div>
                                </td>
                                <td class="small">{{ $expense->category?->name ?? 'Deleted category' }}</td>
                                <td class="fw-semibold">{{ config('gym.currency_symbol') }}{{ number_format($expense->amount, 0) }}</td>
                                <td class="small">{{ $methods[$expense->payment_method] ?? $expense->payment_method }}</td>
                                <td class="small">{{ $expense->expense_date?->format('d M Y') ?? '-' }}</td>
                                <td class="small">{{ $expense->creator?->name ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if ($expense->attachment)
                                            <a href="{{ asset('storage/'.$expense->attachment) }}" target="_blank"
                                               class="btn btn-sm btn-light" title="View attachment">
                                                <i class="bi bi-paperclip"></i>
                                            </a>
                                        @endif
                                        @can('permission', 'expenses.update')
                                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-light" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan
                                        @can('permission', 'expenses.delete')
                                            <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                                                  onsubmit="return confirm('Delete this expense?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No expenses found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $expenses->links() }}
            </div>
        </div>
    </div>

    <div class="card" id="expense-categories">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h3 class="chart-title mb-0">Expense categories</h3>
                    <p class="chart-subtitle">Organize expenses for reporting.</p>
                </div>
            </div>

            @can('permission', 'expenses.create')
                <div class="summary-box mb-3">
                    <form method="POST" action="{{ route('expense-categories.store') }}">
                        @csrf
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label for="category_name" class="form-label">Category name</label>
                                <input id="category_name" type="text" name="name" value="{{ old('name') }}"
                                       class="form-control form-control-sm" required>
                            </div>
                            <div class="col-md-5">
                                <label for="category_description" class="form-label">Description</label>
                                <input id="category_description" type="text" name="description" value="{{ old('description') }}"
                                       class="form-control form-control-sm">
                            </div>
                            <div class="col-md-2">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="category_is_active" name="is_active" value="1" checked>
                                    <label class="form-check-label small" for="category_is_active">Active</label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-accent btn-sm w-100">Add</button>
                            </div>
                        </div>
                    </form>
                </div>
            @endcan

            <div class="table-responsive">
                <table class="table table-clean align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Expenses</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td class="small text-muted">{{ $category->description ?: '-' }}</td>
                                <td>{{ $category->expenses_count }}</td>
                                <td>
                                    @if ($category->is_active)
                                        <span class="badge-soft badge-soft-success">Active</span>
                                    @else
                                        <span class="badge-soft badge-soft-muted">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        @can('permission', 'expenses.update')
                                            <button type="button" class="btn btn-sm btn-light" title="Edit category"
                                                    data-bs-toggle="modal" data-bs-target="#edit-category-{{ $category->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        @endcan
                                        @can('permission', 'expenses.delete')
                                            <form method="POST" action="{{ route('expense-categories.destroy', $category) }}"
                                                  onsubmit="return confirm('Delete this category?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light text-danger" title="Delete category">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No expense categories yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @can('permission', 'expenses.update')
        @foreach ($categories as $category)
            <div class="modal fade" id="edit-category-{{ $category->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('expense-categories.update', $category) }}">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit {{ $category->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Category name</label>
                                        <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" rows="3" class="form-control">{{ $category->description }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                   id="category-active-{{ $category->id }}" name="is_active" value="1"
                                                   @checked($category->is_active)>
                                            <label class="form-check-label" for="category-active-{{ $category->id }}">Active</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-accent">Save Category</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endcan
@endsection
