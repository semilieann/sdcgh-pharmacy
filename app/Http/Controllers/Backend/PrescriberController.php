<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Prescriber;
use App\Trait\FileHandler;
use Illuminate\Http\Request;

class PrescriberController extends Controller
{
    protected $fileHandler;

    public function __construct(FileHandler $fileHandler)
    {
        $this->fileHandler = $fileHandler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        abort_if(!$user->can('prescriber_view'), 403);

        $prescribers = Prescriber::withCount('prescriptions')->orderBy('name')->get()->map(fn ($prescriber) => [
            'name' => $prescriber->name,
            'image' => $prescriber->image ? uploadUrl($prescriber->image) : null,
            'specialization' => $prescriber->specialization,
            'license' => $prescriber->license_number,
            'clinic' => $prescriber->clinic_name,
            'phone' => $prescriber->phone,
            'email' => $prescriber->email,
            'status' => $prescriber->status ? 'Active' : 'Inactive',
            'prescriptions' => $prescriber->prescriptions_count,
            'edit' => $user->can('prescriber_update') ? route('backend.admin.prescribers.edit', $prescriber->id) : null,
            'remove' => $user->can('prescriber_delete') ? route('backend.admin.prescribers.destroy', $prescriber->id) : null,
        ]);

        return view('backend.prescribers.index', compact('prescribers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!auth()->user()->can('prescriber_create'), 403);
        return view('backend.prescribers.form', ['prescriber' => new Prescriber(['status' => true])]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('prescriber_create'), 403);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'license_number' => 'nullable|string|unique:prescribers,license_number',
            'specialization' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:prescribers,email',
            'clinic_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'biography' => 'nullable|string',
            'status' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $this->fileHandler->fileUploadAndGetPath($request->file('image'), '/public/doctors');
        }

        Prescriber::create($validated);

        return redirect()->route('backend.admin.prescribers.index')
            ->with('success', 'Prescriber created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prescriber $prescriber)
    {
        abort_if(!auth()->user()->can('prescriber_update'), 403);
        return view('backend.prescribers.form', compact('prescriber'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prescriber $prescriber)
    {
        abort_if(!auth()->user()->can('prescriber_update'), 403);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'license_number' => 'nullable|string|unique:prescribers,license_number,' . $prescriber->id,
            'specialization' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:prescribers,email,' . $prescriber->id,
            'clinic_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'biography' => 'nullable|string',
            'status' => 'boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $oldImage = $prescriber->image;
            $validated['image'] = $this->fileHandler->fileUploadAndGetPath($request->file('image'), '/public/doctors');
            if ($oldImage) {
                $this->fileHandler->secureUnlink($oldImage);
            }
        }

        $prescriber->update($validated);

        return redirect()->route('backend.admin.prescribers.index')
            ->with('success', 'Prescriber updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prescriber $prescriber)
    {
        abort_if(!auth()->user()->can('prescriber_delete'), 403);
        
        $prescriber->delete();

        return redirect()->route('backend.admin.prescribers.index')
            ->with('success', 'Prescriber deleted successfully');
    }
}
