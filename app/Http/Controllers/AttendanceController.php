<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', date('Y-m-d'));

        $labours = Labour::with(['category', 'attendances' => function ($q) use ($date) {
            $q->where('date', $date);
        }])->get();

        return view('attendance.index', compact('labours', 'date'));
    }

    public function mark(Request $request)
    {
        $request->validate([
            'labour_id' => 'required|exists:labours,id',
            'date' => 'required|date',
            'status' => 'required|in:Present,Absent',
            'overtime_hours' => 'nullable|numeric|min:0|max:24',
            'remarks' => 'nullable|string|max:255',
        ]);

        // If attendance exists and user is not admin, prevent update
        $exists = Attendance::where('labour_id', $request->labour_id)->where('date', $request->date)->exists();
        if ($exists && !Auth::user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Supervisors are not allowed to edit existing attendance.'
            ], 403);
        }

        $attendance = Attendance::updateOrCreate(
        ['labour_id' => $request->labour_id, 'date' => $request->date],
        [
            'status' => $request->status,
            'overtime_hours' => $request->overtime_hours ?? 0,
            'remarks' => $request->remarks
        ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Attendance marked successfully.',
            'status' => $attendance->status,
            'overtime_hours' => $attendance->overtime_hours
        ]);
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.labour_id' => 'required|exists:labours,id',
            'attendance.*.status' => 'required|in:Present,Absent',
            'attendance.*.overtime_hours' => 'nullable|numeric|min:0|max:24',
            'attendance.*.remarks' => 'nullable|string|max:255',
        ]);

        foreach ($request->attendance as $item) {
            $exists = Attendance::where('labour_id', $item['labour_id'])->where('date', $request->date)->exists();
            if ($exists && !Auth::user()->isAdmin()) {
                continue; // Skip existing records for supervisors
            }

            Attendance::updateOrCreate(
            ['labour_id' => $item['labour_id'], 'date' => $request->date],
            [
                'status' => $item['status'],
                'overtime_hours' => $item['overtime_hours'] ?? 0,
                'remarks' => $item['remarks'] ?? null
            ]
            );
        }

        return redirect()->back()->with('success', 'Bulk attendance updated successfully.');
    }
}
