<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function index(): View
    {
        $featuredDoctors = DoctorProfile::with('user')
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('landing.index', compact('featuredDoctors'));
    }
}
