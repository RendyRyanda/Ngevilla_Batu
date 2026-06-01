<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>{{ $villa->nama_villa }}</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    background:#e5e5e5;
}

nav{
    background:#ddb07b;
    padding:25px 80px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

        .menu a{
    text-decoration:none;
    color:#000;
    font-weight:600;
    padding:8px 0;
    transition:all .3s ease;
    cursor:pointer;
    position:relative;
}

.menu a:hover{
    color:#e6911d;
}

.menu a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:-5px;
    width:0;
    height:3px;
    background:#e6911d;
    transition:.3s;
}

.menu a:hover::after{
    width:100%;
}
        .menu{
    display:flex;
    align-items:center;
    gap:30px;
    list-style:none;
}

.menu li{
    position:relative;
}

.menu a{
    text-decoration:none;
    color:black;
    font-weight:bold;
}

.dropdown-menu{
    display:none;
    position:absolute;
    top:100%;
    left:0;
    min-width:180px;
    background:#111;
    padding:0;
    list-style:none;
    z-index:1000;
}

.dropdown-menu li{
    width:100%;
}

.dropdown-menu li a{
    display:block;
    color:white;
    padding:12px 15px;
    border-bottom:1px solid #333;
}

.dropdown-menu li a:hover{
    background:#e6911d;
}

.dropdown:hover .dropdown-menu{
    display:block;
}

.container{
    width:90%;
    margin:40px auto;
}

.breadcrumb{
    margin-bottom:20px;
    font-weight:600;
}

.title{
    text-align:center;
    margin-bottom:10px;
}

.title h1{
    font-size:60px;
}

.rating{
    text-align:center;
    color:#f7931d;
    font-size:40px;
    margin-bottom:30px;
}

.main-image img{
    width:100%;
    height:700px;
    object-fit:cover;
    border-radius:12px;
}

.detail-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:30px;
    margin-top:30px;
}

.gallery{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:10px;
}

.gallery img{
    width:100%;
    height:170px;
    object-fit:cover;
    border-radius:8px;
}

.info{
    padding:20px;
}

.info ul{
    list-style:none;
}

.info li{
    font-size:28px;
    margin-bottom:15px;
}

.btn-reservasi{
    display:inline-block;

    margin-top:30px;

    background:#ddb17a;
    color:white;

    text-decoration:none;
    font-size:28px;
    font-weight:700;

    padding:18px 40px;

    border-radius:12px;

    box-shadow:0 4px 12px rgba(221, 177, 122, 0.66);

    transition:.3s;
    cursor:pointer;
}

.btn-reservasi:hover{
    background:#1ebe5d;
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(221, 177, 122, 0.66);
}


.deskripsi{
     font-size:20px;
    margin-top:40px;
    background:white;
    padding:25px;
    border-radius:12px;
    line-height:1.8;
}

footer{
    margin-top:60px;
    background:#1e1d23;
    color:white;
    padding:50px;
}

</style>
</head>
<body>

<nav>

    <strong>NgeVilla Batu</strong>

    <ul class="menu">
           <a href="{{ route('home') }}">
        BERANDA
    </a>

        <li class="dropdown">
            <a href="#">KATEGORI ▼</a>

<ul class="dropdown-menu">

    <li>
        <a href="{{ route('kategori','2-3') }}">
            2–3 KAMAR
        </a>
    </li>

    <li>
        <a href="{{ route('kategori','4-5') }}">
            4–5 KAMAR
        </a>
    </li>

    <li>
        <a href="{{ route('kategori','6-7') }}">
            6–7 KAMAR
        </a>
    </li>

    <li>
        <a href="{{ route('kategori','8-9') }}">
            8–9 KAMAR
        </a>
    </li>

    <li>
        <a href="{{ route('kategori','10') }}">
            >10 KAMAR
        </a>
    </li>

</ul>
        </li>
        <li>
    <a href="{{ route('syarat') }}">
        SYARAT & KETENTUAN
    </a>
</li>

</nav>

<div class="container">

    <div class="breadcrumb">
        🏠 SELENGKAPNYA > {{ $villa->nama_villa }}
    </div>

    <div class="title">
        <h1>{{ $villa->nama_villa }}</h1>
    </div>

    <div class="rating">
        ⭐ {{ $villa->rating }}
    </div>

    <div class="main-image">

        <img
            src="{{ asset('storage/'.$villa->gambar_utama) }}"
            alt="{{ $villa->nama_villa }}">

    </div>

    <div class="detail-grid">

        <div class="gallery">

            @if($villa->gambar_1)
                <img src="{{ asset('storage/'.$villa->gambar_1) }}">
            @endif

            @if($villa->gambar_2)
                <img src="{{ asset('storage/'.$villa->gambar_2) }}">
            @endif

            @if($villa->gambar_3)
                <img src="{{ asset('storage/'.$villa->gambar_3) }}">
            @endif

            @if($villa->gambar_4)
                <img src="{{ asset('storage/'.$villa->gambar_4) }}">
            @endif

            @if($villa->gambar_5)
                <img src="{{ asset('storage/'.$villa->gambar_5) }}">
            @endif

            @if($villa->gambar_6)
                <img src="{{ asset('storage/'.$villa->gambar_6) }}">
            @endif

        </div>

        <div class="info">

            <ul>

                <li>📶 Free Wi-Fi</li>

                <li>
                    🛏 {{ $villa->jumlah_kamar }}
                    Kamar
                </li>

                <li>
                    🚿 {{ $villa->jumlah_kamar_mandi }}
                    Kamar Mandi
                </li>

                <li>
                    👥 {{ $villa->kapasitas }}
                    Orang
                </li>

                <li>
                    🚗 {{ $villa->kapasitas_mobil }}
                    Mobil
                </li>

                <li>
                    📍 {{ $villa->lokasi }}
                </li>

            </ul>

            <a
                href="https://wa.me/?text=Saya ingin reservasi {{ urlencode($villa->nama_villa) }}"
                target="_blank"
                class="btn-reservasi">

                RESERVASI

            </a>

        </div>

    </div>

    <div class="deskripsi">

        <h2>Deskripsi Villa</h2>

        <br>

        {{ $villa->deskripsi }}

    </div>

</div>

<footer>

    <h2>NgeVilla Batu</h2>

</footer>

</body>
</html>