<?php

namespace App\Http\Controllers;

use App\Http\Requests\GymClass\StoreClassScheduleRequest;
use App\Http\Requests\GymClass\UpdateClassScheduleRequest;
use App\Models\ClassSchedule;
use App\Models\GymClass;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class ClassScheduleController extends Controller
{
    public function store(StoreClassScheduleRequest $request, GymClass $gymClass): RedirectResponse
    {
        $schedule = $gymClass->schedules()->create($request->validated());

        ActivityLogger::log(
            'class_schedule.created',
            $schedule,
            "Added {$schedule->day_name} session to {$gymClass->name}"
        );

        return redirect()->route('classes.show', $gymClass)->with('status', 'Class session added successfully.');
    }

    public function update(
        UpdateClassScheduleRequest $request,
        GymClass $gymClass,
        ClassSchedule $classSchedule
    ): RedirectResponse {
        abort_unless($classSchedule->gym_class_id === $gymClass->id, 404);

        $classSchedule->update($request->validated());

        ActivityLogger::log(
            'class_schedule.updated',
            $classSchedule,
            "Updated session for {$gymClass->name}"
        );

        return redirect()->route('classes.show', $gymClass)->with('status', 'Class session updated successfully.');
    }

    public function destroy(GymClass $gymClass, ClassSchedule $classSchedule): RedirectResponse
    {
        abort_unless($classSchedule->gym_class_id === $gymClass->id, 404);

        if ($classSchedule->bookings()->exists()) {
            return back()->withErrors([
                'schedule' => 'This session has bookings and cannot be removed.',
            ]);
        }

        $classSchedule->delete();

        ActivityLogger::log(
            'class_schedule.deleted',
            $classSchedule,
            "Removed session from {$gymClass->name}"
        );

        return redirect()->route('classes.show', $gymClass)->with('status', 'Class session removed successfully.');
    }
}
