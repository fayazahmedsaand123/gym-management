<?php

namespace App\Http\Controllers;

use App\Http\Requests\Measurement\StoreBodyMeasurementRequest;
use App\Http\Requests\Measurement\UpdateBodyMeasurementRequest;
use App\Models\BodyMeasurement;
use App\Models\Member;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BodyMeasurementController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $memberId = $request->integer('member_id');
        $from = $request->string('from')->toString();
        $to = $request->string('to')->toString();

        $base = BodyMeasurement::query()
            ->with(['member', 'recorder'])
            ->search($search)
            ->when($memberId, fn ($query) => $query->where('member_id', $memberId))
            ->when($from !== '', fn ($query) => $query->whereDate('measurement_date', '>=', $from))
            ->when($to !== '', fn ($query) => $query->whereDate('measurement_date', '<=', $to));

        $measurements = (clone $base)
            ->latest('measurement_date')
            ->latest('id')
            ->paginate(config('gym.pagination'))
            ->withQueryString();

        $stats = [
            'records' => (clone $base)->count(),
            'members' => (clone $base)->distinct()->count('member_id'),
            'bmi' => round((float) ((clone $base)->avg('bmi') ?? 0), 1),
            'body_fat' => round((float) ((clone $base)->avg('body_fat_percentage') ?? 0), 1),
        ];

        return view('measurements.index', [
            'measurements' => $measurements,
            'stats' => $stats,
            'search' => $search,
            'memberId' => $memberId,
            'from' => $from,
            'to' => $to,
            'members' => Member::orderBy('full_name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('measurements.create', $this->formData());
    }

    public function store(StoreBodyMeasurementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['recorded_by'] = auth()->id();

        $measurement = BodyMeasurement::create($data);

        ActivityLogger::log(
            'body_measurement.created',
            $measurement,
            "Recorded body measurement for {$measurement->member?->full_name}",
            ['bmi' => $measurement->bmi]
        );

        return redirect()
            ->route('measurements.index', ['member_id' => $measurement->member_id])
            ->with('status', 'Body measurement recorded successfully.');
    }

    public function edit(BodyMeasurement $measurement): View
    {
        return view('measurements.edit', array_merge($this->formData(), compact('measurement')));
    }

    public function update(UpdateBodyMeasurementRequest $request, BodyMeasurement $measurement): RedirectResponse
    {
        $measurement->update($request->validated());

        ActivityLogger::log(
            'body_measurement.updated',
            $measurement,
            'Updated a body measurement record',
            ['bmi' => $measurement->bmi]
        );

        return redirect()
            ->route('measurements.index', ['member_id' => $measurement->member_id])
            ->with('status', 'Body measurement updated successfully.');
    }

    public function destroy(BodyMeasurement $measurement): RedirectResponse
    {
        ActivityLogger::log(
            'body_measurement.deleted',
            $measurement,
            "Deleted body measurement for {$measurement->member?->full_name}"
        );

        $measurement->delete();

        return redirect()->route('measurements.index')->with('status', 'Body measurement deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'members' => Member::orderBy('full_name')->get(),
        ];
    }
}
