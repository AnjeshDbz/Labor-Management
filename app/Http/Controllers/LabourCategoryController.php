<?php

namespace App\Http\Controllers;

use App\Models\LabourCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LabourCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = LabourCategory::withCount('labours')->latest()->paginate(10);
        return view('labour_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('labour_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:labour_categories',
        ]);

        LabourCategory::create($request->all());

        return redirect()->route('labour-categories.index')->with('success', 'Labour Category created successfully.');
    }

    public function edit(LabourCategory $labourCategory)
    {
        return view('labour_categories.edit', compact('labourCategory'));
    }

    public function update(Request $request, LabourCategory $labourCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:labour_categories,name,' . $labourCategory->id,
        ]);

        $labourCategory->update($request->all());

        return redirect()->route('labour-categories.index')->with('success', 'Labour Category updated successfully.');
    }

    public function destroy(LabourCategory $labourCategory)
    {
        if ($labourCategory->labours()->count() > 0) {
            return redirect()->back()->with('error', 'Category cannot be deleted as it is assigned to labourers.');
        }

        $labourCategory->delete();
        return redirect()->route('labour-categories.index')->with('success', 'Labour Category deleted successfully.');
    }
}
