<?php

namespace App\Http\Controllers;

use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Requests\Payment\UpdatePaymentRequest;
use App\Models\Member;
use App\Models\Payment;
use App\Services\ActivityLogger;
use App\Services\ReferenceGenerator;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();
        $method = $request->string('method')->toString();
        $type = $request->string('type')->toString();
        $from = $request->input('from');
        $to = $request->input('to');

        $base = Payment::query()
            ->with(['member', 'receiver'])
            ->search($search)
            ->when(in_array($status, array_keys(Payment::STATUSES), true), fn ($query) => $query->where('status', $status))
            ->when(in_array($method, array_keys(Payment::METHODS), true), fn ($query) => $query->where('payment_method', $method))
            ->when(in_array($type, array_keys(Payment::TYPES), true), fn ($query) => $query->where('payment_type', $type))
            ->when($from, fn ($query) => $query->whereDate('payment_date', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('payment_date', '<=', $to));

        $payments = (clone $base)
            ->latest('payment_date')
            ->latest('id')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'collected' => (clone $base)->where('status', 'paid')->sum('total'),
            'pending' => (clone $base)->whereIn('status', ['pending', 'overdue', 'partial'])->sum('total'),
            'transactions' => (clone $base)->count(),
            'today' => Payment::query()->whereDate('payment_date', today())->where('status', 'paid')->sum('total'),
        ];

        return view('payments.index', [
            'payments' => $payments,
            'stats' => $stats,
            'search' => $search,
            'status' => $status,
            'method' => $method,
            'type' => $type,
            'from' => $from,
            'to' => $to,
            'statuses' => Payment::STATUSES,
            'methods' => Payment::METHODS,
            'types' => Payment::TYPES,
        ]);
    }

    public function create(): View
    {
        return view('payments.create', [
            'members' => Member::orderBy('full_name')->get(),
            'types' => Payment::TYPES,
            'methods' => Payment::METHODS,
            'statuses' => Payment::STATUSES,
        ]);
    }

    public function store(StorePaymentRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request->validated());
        $data['payment_code'] = ReferenceGenerator::paymentCode();
        $data['received_by'] = auth()->id();

        $payment = Payment::create($data);

        ActivityLogger::log(
            'payment.created',
            $payment,
            "Recorded payment {$payment->payment_code}",
            ['total' => $payment->total, 'status' => $payment->status]
        );

        return redirect()->route('payments.show', $payment)->with('status', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['member', 'receiver', 'payable']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        return view('payments.edit', [
            'payment' => $payment,
            'members' => Member::orderBy('full_name')->get(),
            'types' => Payment::TYPES,
            'methods' => Payment::METHODS,
            'statuses' => Payment::STATUSES,
        ]);
    }

    public function update(UpdatePaymentRequest $request, Payment $payment): RedirectResponse
    {
        $data = $this->prepareData($request->validated());

        if ($payment->status === 'paid' && $data['status'] === 'paid') {
            $data['paid_at'] = $payment->paid_at;
        }

        $payment->update($data);

        ActivityLogger::log(
            'payment.updated',
            $payment,
            "Updated payment {$payment->payment_code}",
            ['total' => $payment->total, 'status' => $payment->status]
        );

        return redirect()->route('payments.show', $payment)->with('status', 'Payment updated successfully.');
    }

    public function markPaid(Payment $payment): RedirectResponse
    {
        if ($payment->status === 'paid') {
            return back()->withErrors(['payment' => 'This payment is already marked as paid.']);
        }

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        ActivityLogger::log(
            'payment.marked_paid',
            $payment,
            "Marked payment {$payment->payment_code} as paid"
        );

        return back()->with('status', 'Payment marked as paid successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        ActivityLogger::log(
            'payment.deleted',
            $payment,
            "Deleted payment {$payment->payment_code}"
        );

        $payment->delete();

        return redirect()->route('payments.index')->with('status', 'Payment deleted successfully.');
    }

    public function reports(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : now()->startOfMonth();
        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfMonth();

        $base = Payment::query()->whereBetween('payment_date', [$from->toDateString(), $to->toDateString()]);
        $paid = (clone $base)->where('status', 'paid');

        $paidCount = (clone $paid)->count();

        $stats = [
            'billed' => (clone $base)->sum('amount'),
            'discounts' => (clone $base)->sum('discount'),
            'tax' => (clone $base)->sum('tax'),
            'collected' => (clone $paid)->sum('total'),
            'outstanding' => (clone $base)->whereIn('status', ['pending', 'overdue', 'partial'])->sum('total'),
            'transactions' => (clone $base)->count(),
            'average' => $paidCount > 0 ? (clone $paid)->sum('total') / $paidCount : 0,
        ];

        $byType = (clone $paid)
            ->selectRaw('payment_type, COUNT(*) as transactions, SUM(total) as total')
            ->groupBy('payment_type')
            ->orderByDesc('total')
            ->get();

        $byMethod = (clone $paid)
            ->selectRaw('payment_method, COUNT(*) as transactions, SUM(total) as total')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        return view('payments.reports', [
            'stats' => $stats,
            'byType' => $byType,
            'byMethod' => $byMethod,
            'from' => $from,
            'to' => $to,
        ]);
    }

    private function prepareData(array $validated): array
    {
        $amount = round((float) $validated['amount'], 2);
        $discount = round((float) ($validated['discount'] ?? 0), 2);
        $tax = round((float) ($validated['tax'] ?? 0), 2);

        $validated['amount'] = $amount;
        $validated['discount'] = $discount;
        $validated['tax'] = $tax;
        $validated['total'] = round(max(0, $amount - $discount + $tax), 2);
        $validated['due_date'] = $validated['due_date'] ?? null;
        $validated['paid_at'] = $validated['status'] === 'paid' ? now() : null;

        return $validated;
    }
}
