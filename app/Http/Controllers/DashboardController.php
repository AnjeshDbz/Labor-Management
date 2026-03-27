<?php

namespace App\Http\Controllers;

use App\Models\Labour;
use App\Models\Project;
use App\Models\Attendance;
use App\Models\Wage;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        $stats = [
            'total_labours' => Labour::count(),
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'Active')->count(),
            'present_today' => Attendance::where('date', $today)->where('status', 'Present')->count(),
            'absent_today' => Attendance::where('date', $today)->where('status', 'Absent')->count(),
            'total_ot_today' => Attendance::where('date', $today)->sum('overtime_hours'),
            'pending_wages' => Wage::where('payment_status', 'Pending')->sum('amount'),
            'total_bills' => Bill::sum('total_amount'),
            'total_tds' => Bill::sum('tds_amount'),
            'pending_bills' => Bill::sum('pending_amount'),
        ];
        
        $project_stats = Project::withCount('labours')->get();
        
        $recent_activities = []; 

        return view('dashboard', compact('stats', 'recent_activities', 'project_stats'));
    }
}
