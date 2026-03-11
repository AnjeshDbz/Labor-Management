<?php

namespace App\Http\Controllers;

use App\Models\Wage;
use App\Models\Labour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WageController extends Controller
{
    public function index()
    {
        $wages = Wage::with(['labour'])->latest()->get();
        return view('wages.index', compact('wages'));
    }

    public function create()
    {
        $labours = Labour::all();
        return view('wages.create', compact('labours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'labour_id' => 'required|exists:labours,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_status' => 'required|in:Pending,Paid',
            'remarks' => 'nullable|string|max:255',
        ]);

        Wage::create($request->all());

        return redirect()->route('wages.index')->with('success', 'Wage payment record created successfully.');
    }

    public function edit(Wage $wage)
    {
        $labours = Labour::all();
        return view('wages.edit', compact('wage', 'labours'));
    }

    public function update(Request $request, Wage $wage)
    {
        $request->validate([
            'labour_id' => 'required|exists:labours,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_status' => 'required|in:Pending,Paid',
            'remarks' => 'nullable|string|max:255',
        ]);

        $wage->update($request->all());

        return redirect()->route('wages.index')->with('success', 'Wage payment record updated successfully.');
    }

    public function destroy(Wage $wage)
    {
        $wage->delete();
        return redirect()->route('wages.index')->with('success', 'Wage record deleted successfully.');
    }
}
