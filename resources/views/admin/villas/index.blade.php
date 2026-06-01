@extends('admin.layouts.app')

@section('title','Kelola Villa')

@section('content')

<a href="{{ route('villas.create') }}" class="btn-add">
    + Tambah Villa
</a>

<div style="
background:white;
border-radius:12px;
overflow:hidden;
box-shadow:0 2px 10px rgba(0,0,0,.08);
">

<table class="villa-table">

<thead>
<tr>
    <th>Foto</th>
    <th>Nama Villa</th>
    <th>Kamar</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($villas as $villa)

<tr>

<td>
    <img
    src="{{ asset('storage/'.$villa->gambar_utama) }}"
    alt="Villa">
</td>

<td>
    {{ $villa->nama_villa }}
</td>

<td>
    {{ $villa->jumlah_kamar }}
</td>

<td>
    Rp {{ number_format($villa->harga_per_malam) }}
</td>

<td>

    @if($villa->status == 'aktif')

        <span style="
        background:#d4edda;
        color:#155724;
        padding:8px 16px;
        border-radius:20px;
        ">
            Aktif
        </span>

    @else

        <span style="
        background:#f8d7da;
        color:#721c24;
        padding:8px 16px;
        border-radius:20px;
        ">
            Nonaktif
        </span>

    @endif

</td>

<td>

    <div class="action-buttons">

        <a href="{{ route('villas.edit',$villa->id) }}"
           class="btn-edit">
            Edit
        </a>

        <form
            action="{{ route('villas.destroy',$villa->id) }}"
            method="POST"
            onsubmit="return confirm('Yakin hapus villa ini?')">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="btn-delete">
                Hapus
            </button>

        </form>

    </div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection
