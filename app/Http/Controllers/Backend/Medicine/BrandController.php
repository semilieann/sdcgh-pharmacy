<?php

namespace App\Http\Controllers\Backend\Medicine;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Trait\FileHandler;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BrandController extends Controller
{
    public $fileHandler;

    public function __construct(FileHandler $fileHandler)
    {
        $this->fileHandler = $fileHandler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('brand_view'), 403);
        if ($request->ajax()) {
            $brands = Brand::with('category')->latest()->get();
            return DataTables::of($brands)
                ->addIndexColumn()
                ->addColumn('image', fn($data) => '<img src="' . asset('storage/' . $data->image) . '" loading="lazy" alt="' . $data->name . '" class="img-thumb img-fluid" onerror="this.onerror=null; this.src=\'' . asset('assets/images/no-image.png') . '\';" height="80" width="60" />')
                ->addColumn('name', fn($data) => $data->name)
                ->addColumn('generic_name', fn($data) => $data->generic_name ?? '-')
                ->addColumn('category', fn($data) => optional($data->category)->name ?? '-')
                ->addColumn('type', fn($data) => $data->type ?? '-')
                ->addColumn('suitable_age', fn($data) => $data->suitable_age ?? '-')
                ->addColumn('supplier_name', fn($data) => $data->supplier_name ?? '-')
                ->addColumn('status', fn($data) => $data->status
                    ? '<span class="badge bg-primary">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>')
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group">
                    <button type="button" class="btn bg-gradient-primary btn-flat">Action</button>
                    <button type="button" class="btn bg-gradient-primary btn-flat dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <div class="dropdown-menu" role="menu">
                      <a class="dropdown-item" href="' . route('backend.admin.brands.edit', $data->id) . '" ' . ' >
                    <i class="fas fa-edit"></i> Edit
                </a> <div class="dropdown-divider"></div>
<form action="' . route('backend.admin.brands.destroy', $data->id) . '"method="POST" style="display:inline;">
                   ' . csrf_field() . '
                    ' . method_field("DELETE") . '
<button type="submit" class="dropdown-item" onclick="return confirm(\'Are you sure ?\')"><i class="fas fa-trash"></i> Delete</button>
                  </form>
                  </div>';
                })
                ->rawColumns(['image', 'name', 'generic_name', 'category', 'type', 'suitable_age', 'supplier_name', 'status','action'])
                ->toJson();
        }


        return view('backend.brands.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!auth()->user()->can('brand_create'), 403);
        $categories = Category::whereStatus(true)->get();
        return view('backend.brands.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('brand_create'), 403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'generic_name' => 'nullable|string|max:255',
            'supplier_name' => 'nullable|string|max:255',
            'type' => 'nullable|string|in:OTC,Rx,OTC/Rx',
            'suitable_age' => 'nullable|string|in:Adult,Pediatric,All Ages',
            'unit' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'brand_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
        ]);
        $data = collect($validated)->except('brand_image')->toArray();
        $brand = Brand::create($data);
        if ($request->hasFile("brand_image")) {
            $brand->image = $this->fileHandler->fileUploadAndGetPath($request->file("brand_image"), "/public/media/brands");
            $brand->save();
        }

        return redirect()->route('backend.admin.brands.index')->with('success', 'Brand created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        abort_if(!auth()->user()->can('brand_update'), 403);

        $brand = Brand::findOrFail($id);
        $categories = Category::whereStatus(true)->get();
        return view('backend.brands.edit', compact('brand', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        abort_if(!auth()->user()->can('brand_update'), 403);
        $brandToUpdate = Brand::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'generic_name' => 'nullable|string|max:255',
            'supplier_name' => 'nullable|string|max:255',
            'type' => 'nullable|string|in:OTC,Rx,OTC/Rx',
            'suitable_age' => 'nullable|string|in:Adult,Pediatric,All Ages',
            'unit' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'brand_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|boolean',
        ]);

        $data = collect($validated)->except('brand_image')->toArray();
        $oldImage = $brandToUpdate->image;
        $brandToUpdate->update($data);

        if ($request->hasFile("brand_image")) {
            $brandToUpdate->image = $this->fileHandler->fileUploadAndGetPath($request->file("brand_image"), "/public/media/brands");
            $brandToUpdate->save();
            if ($oldImage) {
                $this->fileHandler->secureUnlink($oldImage);
            }
        }

        return redirect()->route('backend.admin.brands.index')->with('success', 'Brand updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        abort_if(!auth()->user()->can('brand_delete'), 403);

        Brand::destroy($id);
        return redirect()->route('backend.admin.brands.index')->with('success', 'Brand deleted successfully!');
    }
}
