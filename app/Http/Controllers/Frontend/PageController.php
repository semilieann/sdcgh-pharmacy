<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use App\Models\Prescriber;
use App\Models\Service;

class PageController extends Controller
{
    /**
     * Display the about page
     */
    public function about()
    {
        $content = WebsiteContent::where('page', 'about')->first();
        
        return view('frontend.home.about', compact('content'));
    }

    /**
     * Display the services page
     */
    public function services()
    {
        $content = WebsiteContent::where('page', 'services')->first();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        
        return view('frontend.home.services', compact('content', 'services'));
    }

    /**
     * Display the news page
     */
    public function news()
    {
        return view('frontend.home.news');
    }

    /**
     * Display the doctors page
     */
    public function doctors()
    {
        $doctors = Prescriber::all();
        
        return view('frontend.home.doctors', compact('doctors'));
    }

    /**
     * Display the appointment page
     */
    public function appointment()
    {
        $doctors = Prescriber::where('status', true)->get();
        return view('frontend.home.appointment', compact('doctors'));
    }

    /**
     * Display the organizational chart page
     */
    public function organizationalChart()
    {
        return view('frontend.home.organizational-chart');
    }
}
