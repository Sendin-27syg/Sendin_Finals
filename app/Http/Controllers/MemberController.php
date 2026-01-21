<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\WorkoutPlan;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class MemberController extends Controller
{
    /**
     * Display dashboard with members and workout plans
     */
    public function index(Request $request)
    {
        $query = Member::with('workoutPlan');

         if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('workout_plan_filter') && $request->workout_plan_filter != '') {
            $query->where('workout_plan_id', $request->workout_plan_filter);
        }

        $members = $query->latest()->get();
        $workoutPlans = WorkoutPlan::all();
        $activeWorkoutPlans = WorkoutPlan::count();

        return view('dashboard', compact('members', 'workoutPlans', 'activeWorkoutPlans'));
    }

    /**
     * Store a new member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'workout_plan_id' => 'required|exists:workout_plans,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

         if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('member-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        Member::create($validated);

        return redirect()->back()->with('success', 'Member added successfully.');
    }

    /**
     * Update an existing member
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:255',
            'workout_plan_id' => 'required|exists:workout_plans,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

         if ($request->hasFile('photo')) {
             if ($member->photo) {
                Storage::disk('public')->delete($member->photo);
            }
            $photoPath = $request->file('photo')->store('member-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        $member->update($validated);

        return redirect()->back()->with('success', 'Member updated successfully.');
    }

    /**
     * Delete a member
     */
    public function destroy(Member $member)
    {

        $member->delete();
        return redirect()->back()->with('success', 'Member successfully moved to trash.');
    }


    public function trash()
    {
        $members = Member::onlyTrashed()->with('workoutPlan')->latest('deleted_at')->get();
        $workoutPlans = WorkoutPlan::all();

        return view('trash', compact('members', 'workoutPlans'));
    }

    public function restore($id)
    {
        $member = Member::withTrashed()->findOrFail($id);
        $member->restore();

        return redirect()->route('members.trash')->with('success', 'Member restored successfully.');
    }

    public function forceDelete($id)
    {
        $member = Member::withTrashed()->findOrFail($id);

        if ($member->photo) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->forceDelete();

        return redirect()->route('members.trash')->with('success', 'Member permanently deleted.');
    }

    public function export(Request $request)
    {
        $query = Member::with('workoutPlan');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('workout_plan_filter') && $request->workout_plan_filter != '') {
            $query->where('workout_plan_id', $request->workout_plan_filter);
        }

        $members = $query->latest()->get();

        $filename = 'members_export_' . date('Y-m-d_His') . '.pdf';

        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Members Export</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    background-color: #f5f5f5;
                }
                .container {
                    max-width: 1200px;
                    margin: 0 auto;
                    background-color: white;
                    padding: 30px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                h1 {
                    color: #333;
                    text-align: center;
                    margin-bottom: 10px;
                }
                .export-info {
                    text-align: center;
                    color: #666;
                    margin-bottom: 30px;
                    font-size: 14px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                th {
                    background-color: #4472C4;
                    color: white;
                    padding: 12px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #2e5c9a;
                }
                td {
                    padding: 10px 12px;
                    border: 1px solid #ddd;
                }
                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                tr:hover {
                    background-color: #f0f0f0;
                }
                .footer {
                    margin-top: 20px;
                    padding: 15px;
                    background-color: #f0f0f0;
                    border-radius: 5px;
                    text-align: center;
                    font-weight: bold;
                    color: #333;
                }
                @media print {
                    body {
                        background-color: white;
                    }
                    .container {
                        box-shadow: none;
                    }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Members Export Report</h1>
                <div class="export-info">
                    Exported on: ' . date('F d, Y \a\t h:i A') . '<br>
                    Total Records: ' . $members->count() . '
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Workout Plan</th>
                            <th>Enrolled Date</th>
                        </tr>
                    </thead>
                    <tbody>';

                $number = 1;
                foreach ($members as $member) {
                    $html .= '<tr>
                    <td>' . $number++ . '</td>
                    <td>' . htmlspecialchars($member->name) . '</td>
                    <td>' . htmlspecialchars($member->email) . '</td>
                    <td>' . htmlspecialchars($member->phone) . '</td>
                    <td>' . htmlspecialchars($member->address) . '</td>
                    <td>' . htmlspecialchars($member->workoutPlan ? $member->workoutPlan->plan_name : 'No Plan') . '</td>
                    <td>' . $member->created_at->format('Y-m-d H:i:s') . '</td>
                </tr>';
                }

                $html .= '</tbody>
                </table>

                <div class="footer">
                    Total Members: ' . $members->count() . '
                </div>
            </div>
        </body>
        </html>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream($filename, ['Attachment' => true]);
    }
}
