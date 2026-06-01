<?php

namespace App\Http\Controllers;

use App\Models\Villa;

class HomeController extends Controller
{
    public function index()
    {
        $villas = Villa::where('status','aktif')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('villas'));
    }
}