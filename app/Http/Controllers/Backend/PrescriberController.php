<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Prescriber;
use App\Trait\FileHandler;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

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
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('prescriber_view'), 403);
        
        if ($request->ajax()) {
            $prescribers = Prescriber::latest()->get();
            return DataTables::of($prescribers)
                ->addIndexColumn()
                ->addColumn('image', fn($data) => $data->image 
                    ? '<img src="' . asset('storage/' . $data->image) . '" alt="' . $data->name . '" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">'
                    : '')
                ->addColumn('status', fn($data) => $data->status
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>')
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group">
                    <button type="button" class="btn bg-gradient-primary btn-flat">Action</button>
                    <button type="button" class="btn bg-gradient-primary btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" role="menu">
                      <a class="dropdown-item" href="'.route('backend.admin.prescribers.edit', $data->id).'">
                        <i class="fas fa-edit"></i> Edit
                      </a>
                      <div class="dropdown-divider"></div>
                      <form action="' . route('backend.admin.prescribers.destroy', $data->id) . '" method="POST" style="display:inline;">
                        ' . csrf_field() . '
                        ' . method_field("DELETE") . '
                        <button type="submit" class="dropdown-item" onclick="return confirm(\'Are you sure?\')">
                          <i class="fas fa-trash"></i> Delete
                        </button>
                      </form>
                    </div>
                  </div>';
                })
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return view('backend.prescribers.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!auth()->user()->can('prescriber_create'), 403);
        return view('backend.prescribers.create');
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
        return view('backend.prescribers.edit', compact('prescriber'));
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
