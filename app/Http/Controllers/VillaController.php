<?php

namespace App\Http\Controllers;

use App\Models\Villa;
use Illuminate\Http\Request;

class VillaController extends Controller
{
public function kategori($kategori)
{
    switch ($kategori) {

        case '2-3':
            $villas = Villa::whereBetween('jumlah_kamar', [2,3])->get();
            break;

        case '4-5':
            $villas = Villa::whereBetween('jumlah_kamar', [4,5])->get();
            break;

        case '6-7':
            $villas = Villa::whereBetween('jumlah_kamar', [6,7])->get();
            break;

        case '8-9':
            $villas = Villa::whereBetween('jumlah_kamar', [8,9])->get();
            break;

        case '10':
            $villas = Villa::where('jumlah_kamar', '>=', 10)->get();
            break;

        default:
            $villas = collect();
            break;
    }

    return view(
        'kategori',
        compact('villas', 'kategori')
    );
}

    public function show(Villa $villa)
    {
        return view('villa-detail', compact('villa'));
    }
}