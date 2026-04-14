<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use Illuminate\Http\Request;

class WebsiteContentController extends Controller
{
    /**
     * Display a listing of all website content pages
     */
    public function index()
    {
        $contents = WebsiteContent::all();
        return view('backend.website-content.index', compact('contents'));
    }

    /**
     * Show the form for editing About Us page
     */
    public function editAbout()
    {
        $content = WebsiteContent::where('page', 'about')->first() ?? new WebsiteContent(['page' => 'about']);
        return view('backend.website-content.edit-about', compact('content'));
    }

    /**
     * Update About Us page content
     */
    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'company_name' => 'required|string|max:255',
            'company_overview' => 'required|string',
            'mission' => 'required|string|max:255',
            'vision' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        WebsiteContent::updateOrCreate(
            ['page' => 'about'],
            array_merge($validated, ['page' => 'about'])
        );

        return redirect()->back()->with('success', 'About Us page updated successfully!');
    }

    /**
     * Show the form for editing Services page
     */
    public function editServices()
    {
        $content = WebsiteContent::where('page', 'services')->first() ?? new WebsiteContent(['page' => 'services']);
        return view('backend.website-content.edit-services', compact('content'));
    }

    /**
     * Update Services page content
     */
    public function updateServices(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
        ]);

        WebsiteContent::updateOrCreate(
            ['page' => 'services'],
            array_merge($validated, ['page' => 'services'])
        );

        return redirect()->back()->with('success', 'Services page updated successfully!');
    }

    /**
     * Show form for creating a new resource - not used
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource - not used
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource - not used
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource
     */
    public function destroy(string $id)
    {
        //
    }
}
