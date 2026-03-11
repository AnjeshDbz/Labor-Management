<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Wage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }
    public function attendanceReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $attendances = Attendance::with('labour')
            ->whereBetween('date', [$request->start_date, $request->end_date])
            ->get();

        if ($request->export === 'csv') {
            return $this->exportCSV($attendances, 'attendance_report.csv', ['Labour Name', 'Date', 'Status', 'Overtime (Hrs)', 'Remarks']);
        }

        return view('reports.attendance', compact('attendances'));
    }

    public function wageReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $wages = Wage::with(['labour'])
            ->whereBetween('payment_date', [$request->start_date, $request->end_date])
            ->get();

        if ($request->export === 'csv') {
            return $this->exportCSV($wages, 'wage_payment_report.csv', ['Labour Name', 'Amount', 'Date', 'Status']);
        }

        return view('reports.wages', compact('wages'));
    }

    protected function exportCSV($data, $filename, $headers)
    {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, $headers);

        foreach ($data as $row) {
            $rowData = [];
            if ($filename === 'attendance_report.csv') {
                $rowData = [$row->labour->name, $row->date, $row->status, $row->overtime_hours, $row->remarks];
            } elseif ($filename === 'wage_payment_report.csv') {
                $rowData = [$row->labour->name, $row->amount, $row->payment_date, $row->payment_status];
            }
            fputcsv($handle, $rowData);
        }

        fclose($handle);

        return Response::make('', 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
