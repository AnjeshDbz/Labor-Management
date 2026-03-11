<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Labour;
use App\Models\Attendance;
use App\Models\Advance;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', date('Y-m'));
        $labours = Labour::all();
        
        return view('salaries.index', compact('labours', 'month'));
    }

    public function show(Labour $labour, Request $request)
    {
        $monthStr = $request->get('month', date('Y-m'));
        $startDate = Carbon::parse($monthStr)->startOfMonth();
        $endDate = Carbon::parse($monthStr)->endOfMonth();

        $data = $this->calculateSalaryData($labour, $startDate, $endDate);

        return view('salaries.show', array_merge(['labour' => $labour, 'month' => $monthStr], $data));
    }

    public function downloadPdf(Labour $labour, Request $request)
    {
        $monthStr = $request->get('month', date('Y-m'));
        $startDate = Carbon::parse($monthStr)->startOfMonth();
        $endDate = Carbon::parse($monthStr)->endOfMonth();

        $data = $this->calculateSalaryData($labour, $startDate, $endDate);
        
        $pdf = Pdf::loadView('salaries.pdf', array_merge(['labour' => $labour, 'month' => $monthStr], $data));
        return $pdf->download("salary_slip_{$labour->name}_{$monthStr}.pdf");
    }

    private function calculateSalaryData($labour, $startDate, $endDate)
    {
        $attendances = Attendance::where('labour_id', $labour->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $workingDays = $attendances->where('status', 'Present')->count();
        $totalOtHours = $attendances->sum('overtime_hours');
        $otDays = $totalOtHours / 8;

        $totalDays = $workingDays + $otDays;
        $grossSalary = $totalDays * $labour->per_day_salary;

        $totalAdvances = Advance::where('labour_id', $labour->id)
            ->whereBetween('date', [$startDate, $endDate])
            ->sum('amount');

        $netSalary = $grossSalary - $totalAdvances;

        return [
            'workingDays' => $workingDays,
            'totalOtHours' => $totalOtHours,
            'otDays' => $otDays,
            'totalDays' => $totalDays,
            'perDaySalary' => $labour->per_day_salary,
            'grossSalary' => $grossSalary,
            'totalAdvances' => $totalAdvances,
            'netSalary' => $netSalary,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ];
    }
}
