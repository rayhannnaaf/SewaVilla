<?php

namespace App\Http\Controllers;

use App\Models\Properti;

class LandingController extends Controller
{
    public function __invoke()
    {
        $properti = Properti::where('status', 'aktif')->latest()->limit(5)->get();

        return view('landing', compact('properti'));
    }
}