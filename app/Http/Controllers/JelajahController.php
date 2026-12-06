<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use Illuminate\Http\Request;

class JelajahController extends Controller
{
    public function index(Request $request)
    {
        $rows = Properti::with('owner')
            ->where('status', 'aktif')
            ->where('owner_id', '!=', $request->user()->id)
            ->latest()
            ->limit(100)
            ->get();

        return view('jelajah.index', compact('rows'));
    }
}