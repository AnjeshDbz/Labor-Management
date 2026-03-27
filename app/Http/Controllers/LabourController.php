<?php

namespace App\Http\Controllers;

use App\Models\Labour;
use App\Models\LabourCategory;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LabourController extends Controller
{
    public function index()
    {
        $labours = Labour::with(['category', 'project'])->latest()->paginate(10);
        return view('labours.index', compact('labours'));
    }

    public function create()
    {
        $categories = LabourCategory::all();
        $projects = Project::all();
        return view('labours.create', compact('categories', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'per_day_salary' => 'required|numeric|min:0',
            'labour_category_id' => 'required|exists:labour_categories,id',
            'phone' => 'required|string|max:20',
            'aadhaar_number' => 'nullable|string|max:12|unique:labours',
            'address' => 'nullable|string',
            'project_id' => 'nullable|exists:projects,id',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_proof' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['profile_photo', 'id_proof']);

        if ($request->hasFile('profile_photo')) {
            $photo = $request->file('profile_photo');
            $photoName = time() . '_photo_' . Str::slug($request->name) . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/labours'), $photoName);
            $data['profile_photo'] = '/uploads/labours/' . $photoName;
        }

        if ($request->hasFile('id_proof')) {
            $proof = $request->file('id_proof');
            $proofName = time() . '_proof_' . Str::slug($request->name) . '.' . $proof->getClientOriginalExtension();
            $proof->move(public_path('uploads/documents'), $proofName);
            $data['id_proof'] = '/uploads/documents/' . $proofName;
        }

        Labour::create($data);

        return redirect()->route('labours.index')->with('success', 'Labour added successfully.');
    }

    public function show(Labour $labour)
    {
        // Authorization check removed as contractor_id is no longer a primary filter
        return view('labours.show', compact('labour'));
    }

    public function edit(Labour $labour)
    {
        // Authorization check removed as contractor_id is no longer a primary filter
        
        $categories = LabourCategory::all();
        $projects = Project::all();
        
        return view('labours.edit', compact('labour', 'categories', 'projects'));
    }

    public function update(Request $request, Labour $labour)
    {
        // Authorization check removed as contractor_id is no longer a primary filter

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'per_day_salary' => 'required|numeric|min:0',
            'labour_category_id' => 'required|exists:labour_categories,id',
            'phone' => 'required|string|max:20',
            'aadhaar_number' => 'nullable|string|max:12|unique:labours,aadhaar_number,' . $labour->id,
            'address' => 'nullable|string',
            'project_id' => 'nullable|exists:projects,id',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_proof' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['profile_photo', 'id_proof']);

        if ($request->hasFile('profile_photo')) {
            if ($labour->profile_photo && file_exists(public_path($labour->profile_photo))) {
                @unlink(public_path($labour->profile_photo));
            }
            $photo = $request->file('profile_photo');
            $photoName = time() . '_photo_' . Str::slug($request->name) . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/labours'), $photoName);
            $data['profile_photo'] = '/uploads/labours/' . $photoName;
        }

        if ($request->hasFile('id_proof')) {
            if ($labour->id_proof && file_exists(public_path($labour->id_proof))) {
                @unlink(public_path($labour->id_proof));
            }
            $proof = $request->file('id_proof');
            $proofName = time() . '_proof_' . Str::slug($request->name) . '.' . $proof->getClientOriginalExtension();
            $proof->move(public_path('uploads/documents'), $proofName);
            $data['id_proof'] = '/uploads/documents/' . $proofName;
        }

        $labour->update($data);

        return redirect()->route('labours.index')->with('success', 'Labour updated successfully.');
    }

    public function destroy(Labour $labour)
    {
        // Supervisor cannot delete (as per requirement)
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($labour->profile_photo && file_exists(public_path($labour->profile_photo))) {
            @unlink(public_path($labour->profile_photo));
        }
        if ($labour->id_proof && file_exists(public_path($labour->id_proof))) {
            @unlink(public_path($labour->id_proof));
        }

        $labour->delete();

        return redirect()->route('labours.index')->with('success', 'Labour deleted successfully.');
    }

    protected function authorizeAccess(Labour $labour)
    {
        $user = Auth::user();
        if ($user->isAdmin()) return;

        if ($labour->contractor->supervisor_id !== $user->id) {
            abort(403, 'Unauthorized access to this labour data.');
        }
    }
}
