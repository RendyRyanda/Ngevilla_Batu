@extends('admin.layouts.app')

@section('title','Edit Villa')

@section('content')

<div class="card-form">

<form method="POST"
      action="{{ route('villas.update',$villa->id) }}"
      enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="form-grid">

    <div class="form-group">
        <label>Nama Villa</label>
        <input type="text"
               name="nama_villa"
               value="{{ $villa->nama_villa }}">
    </div>

    <div class="form-group">
        <label>Lokasi</label>
        <input type="text"
               name="lokasi"
               value="{{ $villa->lokasi }}">
    </div>

    <div class="form-group">
        <label>Harga Per Malam</label>
        <input type="number"
               name="harga_per_malam"
               value="{{ $villa->harga_per_malam }}">
    </div>

    <div class="form-group">
        <label>Jumlah Kamar</label>
        <input type="number"
               name="jumlah_kamar"
               value="{{ $villa->jumlah_kamar }}">
    </div>

    <div class="form-group">
        <label>Jumlah Kamar Mandi</label>
        <input type="number"
               name="jumlah_kamar_mandi"
               value="{{ $villa->jumlah_kamar_mandi }}">
    </div>

    <div class="form-group">
        <label>Kapasitas</label>
        <input type="number"
               name="kapasitas"
               value="{{ $villa->kapasitas }}">
    </div>

    <div class="form-group">
        <label>Kapasitas Mobil</label>
        <input type="number"
               name="kapasitas_mobil"
               value="{{ $villa->kapasitas_mobil }}">
    </div>

</div>

<div class="form-group">
    <label>Deskripsi</label>

    <textarea rows="5"
              name="deskripsi">{{ $villa->deskripsi }}</textarea>
</div>

<h3 style="margin-bottom:15px;">
    Foto Saat Ini
</h3>

@if($villa->gambar_utama)

<img
src="{{ asset('storage/'.$villa->gambar_utama) }}"
class="preview-image">

@endif

<br><br>

<div class="form-grid">

    <div class="form-group">
        <label>Ganti Foto Utama</label>
        <input type="file" name="gambar_utama">
    </div>

    <div class="form-group">
        <label>Foto 1</label>
        <input type="file" name="gambar_1">
    </div>

    <div class="form-group">
        <label>Foto 2</label>
        <input type="file" name="gambar_2">
    </div>

    <div class="form-group">
        <label>Foto 3</label>
        <input type="file" name="gambar_3">
    </div>

    <div class="form-group">
        <label>Foto 4</label>
        <input type="file" name="gambar_4">
    </div>

    <div class="form-group">
        <label>Foto 5</label>
        <input type="file" name="gambar_5">
    </div>

    <div class="form-group">
        <label>Foto 6</label>
        <input type="file" name="gambar_6">
    </div>

</div>

<div class="action">

    <a href="{{ route('villas.index') }}"
       class="btn-secondary">
        Kembali
    </a>

    <button type="submit"
            class="btn-primary">
        Update Villa
    </button>

</div>

</form>

</div>

@endsection