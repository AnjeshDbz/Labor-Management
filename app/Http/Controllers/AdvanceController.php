<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Advance;
use App\Models\Labour;

class AdvanceController extends Controller
{
    public function index()
    {
        $advances = Advance::with('labour')->latest()->get();
        return view('advances.index', compact('advances'));
    }

    public function create()
    {
        $labours = Labour::all();
        return view('advances.create', compact('labours'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'labour_id' => 'required|exists:labours,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'remarks' => 'nullable|string|max:255',
        ]);

        Advance::create($request->all());

        return redirect()->route('advances.index')->with('success', 'Advance payment recorded successfully.');
    }

    public function edit(Advance $advance)
    {
        $labours = Labour::all();
        return view('advances.edit', compact('advance', 'labours'));
    }

    public function update(Request $request, Advance $advance)
    {
        $request->validate([
            'labour_id' => 'required|exists:labours,id',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'remarks' => 'nullable|string|max:255',
        ]);

        $advance->update($request->all());

        return redirect()->route('advances.index')->with('success', 'Advance payment record updated successfully.');
    }

    public function destroy(Advance $advance)
    {
        $advance->delete();
        return redirect()->route('advances.index')->with('success', 'Advance record deleted successfully.');
    }
}
