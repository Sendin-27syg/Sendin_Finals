<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WorkoutPlan;

class WorkoutPlanController extends Controller
{
    /**
     * Display the workout plans page
     * Shows all workout plans in the database
     */
    public function index()
    {

        $workoutPlans = WorkoutPlan::latest()->get();
        return view('workout-plan', compact('workoutPlans'));
    }

    /**
     * Store a new workout plan in database
     * Validates input then creates workout plan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        WorkoutPlan::create($validated);
        return redirect()->back()->with('success', 'Workout plan added successfully.');
    }

    /**
     * Update an existing workout plan
     * Finds workout plan by ID and updates it
     */
    public function update(Request $request, WorkoutPlan $workoutPlan)
    {
        $validated = $request->validate([
            'plan_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);


        $workoutPlan->update($validated);
        return redirect()->back()->with('success', 'Workout plan updated successfully.');
    }

    /**
     * Delete a workout plan from database
     * Removes workout plan by ID
     */
    public function destroy(WorkoutPlan $workoutPlan)
    {
        $workoutPlan->delete();
        return redirect()->back()->with('success', 'Workout plan deleted successfully.');
    }
}
