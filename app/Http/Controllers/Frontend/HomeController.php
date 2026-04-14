<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Prescriber;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch doctors/prescribers for the team section
        $doctors = Prescriber::all();
        
        return view('frontend.home.home', [
            'doctors' => $doctors
        ]);
    }
}
