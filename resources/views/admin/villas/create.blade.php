@extends('admin.layouts.app')

@section('title', 'Tambah Villa')

@section('content')

<div class="card-form">

<form
    method="POST"
    action="{{ route('villas.store') }}"
    enctype="multipart/form-data">

    @csrf

    <div class="form-grid">

        <div class="form-group">
            <label>Nama Villa</label>
            <input type="text" name="nama_villa" required>
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" required>
        </div>

        <div class="form-group">
            <label>Harga Per Malam</label>
            <input type="number" name="harga_per_malam" required>
        </div>

        <div class="form-group">
            <label>Jumlah Kamar</label>
            <input type="number" name="jumlah_kamar" required>
        </div>

        <div class="form-group">
            <label>Jumlah Kamar Mandi</label>
            <input type="number" name="jumlah_kamar_mandi" required>
        </div>

        <div class="form-group">
            <label>Kapasitas Orang</label>
            <input type="number" name="kapasitas" required>
        </div>

        <div class="form-group">
            <label>Kapasitas Mobil</label>
            <input type="number" name="kapasitas_mobil">
        </div>

        <div class="form-group">
            <label>Rating</label>
            <input type="number" step="0.1" min="1" max="5" name="rating">
        </div>

        <div class="form-group">
            <label>Status</label>

            <select name="status">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

    </div>

    <div class="checkbox-group">

        <label>
            <input type="checkbox" name="wifi" value="1">
            WiFi
        </label>

        <label>
            <input type="checkbox" name="private_pool" value="1">
            Private Pool
        </label>

    </div>

    <div class="form-group">
        <label>Deskripsi Villa</label>

        <textarea
            name="deskripsi"
            rows="6">
        </textarea>
    </div>

    <h3>Upload Foto Villa</h3>

    <div class="foto-grid">

        <div class="form-group">
            <label>Foto Utama</label>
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
            Simpan Villa
        </button>

    </div>

</form>

</div>

<style>

.card-form{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.form-group input,
.form-group select,
.form-group textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
}

.checkbox-group{
    display:flex;
    gap:30px;
    margin-bottom:25px;
}

.foto-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
    margin-top:20px;
}

.action{
    margin-top:30px;
    display:flex;
    gap:15px;
}

.btn-primary{
    background:#e6911d;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
}

.btn-secondary{
    background:#6c757d;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:8px;
}

@media(max-width:768px){

    .form-grid,
    .foto-grid{
        grid-template-columns:1fr;
    }

}

</style>

@endsection
