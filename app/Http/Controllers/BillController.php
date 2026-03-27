<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Bill::with('project');

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bill_number')) {
            $query->where('bill_number', 'like', '%' . $request->bill_number . '%');
        }

        $bills = $query->latest('bill_date')->paginate(20);
        $projects = Project::all();
        
        $total_amount = $query->sum('total_amount');
        $total_tds = $query->sum('tds_amount');
        $total_paid = $query->sum('paid_amount');
        $total_pending = $query->sum('pending_amount');

        return view('bills.index', compact('bills', 'projects', 'total_amount', 'total_tds', 'total_paid', 'total_pending'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projects = Project::all();
        return view('bills.create', compact('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'bill_number' => 'required|string|unique:bills,bill_number',
            'bill_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0|max:' . $request->total_amount,
            'remarks' => 'nullable|string',
        ]);

        $tds_amount = $request->total_amount * 0.01;
        $pending_amount = $request->total_amount - $request->paid_amount - $tds_amount;
        $status = 'Pending';
        if (($request->paid_amount + $tds_amount) >= $request->total_amount) {
            $status = 'Paid';
        } elseif ($request->paid_amount > 0) {
            $status = 'Partial';
        }

        Bill::create([
            'project_id' => $request->project_id,
            'bill_number' => $request->bill_number,
            'bill_date' => $request->bill_date,
            'total_amount' => $request->total_amount,
            'tds_amount' => $tds_amount,
            'paid_amount' => $request->paid_amount,
            'pending_amount' => $pending_amount,
            'status' => $status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('bills.index')->with('success', 'Bill recorded successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bill $bill)
    {
        $projects = Project::all();
        return view('bills.edit', compact('bill', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bill $bill)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'bill_number' => 'required|string|unique:bills,bill_number,' . $bill->id,
            'bill_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0|max:' . $request->total_amount,
            'remarks' => 'nullable|string',
        ]);

        $tds_amount = $request->total_amount * 0.01;
        $pending_amount = $request->total_amount - $request->paid_amount - $tds_amount;
        $status = 'Pending';
        if (($request->paid_amount + $tds_amount) >= $request->total_amount) {
            $status = 'Paid';
        } elseif ($request->paid_amount > 0) {
            $status = 'Partial';
        }

        $bill->update([
            'project_id' => $request->project_id,
            'bill_number' => $request->bill_number,
            'bill_date' => $request->bill_date,
            'total_amount' => $request->total_amount,
            'tds_amount' => $tds_amount,
            'paid_amount' => $request->paid_amount,
            'pending_amount' => $pending_amount,
            'status' => $status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('bills.index')->with('success', 'Bill updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bill $bill)
    {
        if (!Auth::user()->isAdmin()) {
            return redirect()->route('bills.index')->with('error', 'Supervisors are not allowed to delete bills.');
        }

        $bill->delete();

        return redirect()->route('bills.index')->with('success', 'Bill record deleted successfully.');
    }
}
