<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Villa; // BENAR

class DashboardController extends Controller
{
        public function index()
    {
        $totalVilla = Villa::count();

        return view('admin.dashboard', compact(
            'totalVilla'
        ));
    }
}