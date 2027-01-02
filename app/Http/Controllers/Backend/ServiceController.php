<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the services.
     */
    public function index()
    {
        $services = Service::orderBy('order')->get()->map(fn ($service) => [
            'name' => $service->name,
            'icon' => $service->icon,
            'description' => $service->description,
            'order' => $service->order,
            'status' => $service->is_active ? 'Active' : 'Hidden',
            'edit' => route('backend.admin.services.edit', $service->id),
            'remove' => route('backend.admin.services.destroy', $service->id),
        ]);

        return view('backend.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        $icons = $this->getAvailableIcons();
        $service = new Service(['order' => 0, 'is_active' => true]);
        return view('backend.services.form', compact('service', 'icons'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        Service::create($validated);

        return redirect()->route('backend.admin.services.index')
            ->with('success', 'Service created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        $icons = $this->getAvailableIcons();
        return view('backend.services.form', compact('service', 'icons'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'required|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $service->update($validated);

        return redirect()->route('backend.admin.services.index')
            ->with('success', 'Service updated successfully!');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('backend.admin.services.index')
            ->with('success', 'Service deleted successfully!');
    }

    /**
     * Get available FontAwesome icons.
     */
    private function getAvailableIcons()
    {
        return [
            'fa-stethoscope' => 'Stethoscope',
            'fa-hospital' => 'Hospital',
            'fa-heart' => 'Heart',
            'fa-prescription-bottle' => 'Prescription Bottle',
            'fa-flask' => 'Flask',
            'fa-pills' => 'Pills',
            'fa-ambulance' => 'Ambulance',
            'fa-capsules' => 'Capsules',
            'fa-dna' => 'DNA',
            'fa-microscope' => 'Microscope',
            'fa-syringe' => 'Syringe',
            'fa-teeth' => 'Teeth',
            'fa-eye' => 'Eye',
            'fa-brain' => 'Brain',
            'fa-lungs' => 'Lungs',
            'fa-wheelchair' => 'Wheelchair',
            'fa-user-md' => 'Doctor',
            'fa-clipboard' => 'Clipboard',
            'fa-band-aid' => 'Bandage',
            'fa-first-aid' => 'First Aid',
        ];
    }
}
