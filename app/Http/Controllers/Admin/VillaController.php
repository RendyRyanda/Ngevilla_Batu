<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Villa;

class VillaController extends Controller
{
    public function index()
{
    $villas = Villa::latest()->get();

    return view(
        'admin.villas.index',
        compact('villas')
    );
}

public function create()
{
    return view('admin.villas.create');
}

public function store(Request $request)
{
    $data = $request->all();

    $images = [
        'gambar_utama',
        'gambar_1',
        'gambar_2',
        'gambar_3',
        'gambar_4',
        'gambar_5',
        'gambar_6'
    ];

    foreach ($images as $image) {

        if ($request->hasFile($image)) {

            $data[$image] =
                $request->$image
                    ->store('villas', 'public');
        }
    }

    Villa::create($data);

    return redirect()
        ->route('villas.index')
        ->with('success','Villa berhasil ditambahkan');
}

public function edit(Villa $villa)
{
    return view(
        'admin.villas.edit',
        compact('villa')
    );
}

public function update(
    Request $request,
    Villa $villa
){
    $data = $request->all();

    $images = [
        'gambar_utama',
        'gambar_1',
        'gambar_2',
        'gambar_3',
        'gambar_4',
        'gambar_5',
        'gambar_6'
    ];

    foreach ($images as $image) {

        if ($request->hasFile($image)) {

            $data[$image] =
                $request->$image
                    ->store('villas', 'public');
        }
    }

    $villa->update($data);

    return redirect()
        ->route('villas.index');
}

public function destroy(Villa $villa)
{
    $villa->delete();

    return back();
}
}
