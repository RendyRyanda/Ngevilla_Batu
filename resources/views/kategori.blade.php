<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kategori Villa</title>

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

/* CONTENT */

.kategori-container{
    width:90%;
    margin:40px auto;
}

.breadcrumb{
    display:flex;
    gap:10px;
    margin-bottom:40px;
    font-weight:600;
}

.breadcrumb a{
    text-decoration:none;
    color:black;
}

.villa-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:30px;
}

.villa-card{
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
    transition:.3s;
}

.villa-card:hover{
    transform:translateY(-5px);
}

.villa-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.villa-content{
    padding:18px;
}

.villa-content h3{
    font-size:26px;
    margin-bottom:10px;
    line-height:1.2;
}

.rating{
    color:#f7941d;
    margin-bottom:10px;
}

.lokasi{
    font-size:14px;
    margin-bottom:15px;
}

.fitur{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    font-size:13px;
    margin-bottom:20px;
}

.detail-btn{
    display:block;
    text-align:center;
    text-decoration:none;
    color:#f7941d;
    font-weight:bold;
    letter-spacing:1px;
}

.empty-box{
    grid-column:1/-1;
    background:white;
    padding:80px;
    text-align:center;
    border-radius:10px;
}

footer{
    margin-top:60px;
    background:#1e1d23;
    color:white;
    padding:50px;
    text-align:center;
}

/* RESPONSIVE */

@media(max-width:1200px){
    .villa-grid{
        grid-template-columns:repeat(3,1fr);
    }
}

@media(max-width:900px){
    .villa-grid{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:600px){

    nav{
        padding:20px;
    }

    .villa-grid{
        grid-template-columns:1fr;
    }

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

        <a href="{{ route('syarat') }}">
    SYARAT & KETENTUAN
</a>
    </ul>
</nav>

<div class="kategori-container">

    <div class="breadcrumb">

        <a href="/">🏠</a>

        <span>KATEGORI</span>

        <span>›</span>

        <span>{{ $kategori }} KAMAR</span>

    </div>

    <div class="villa-grid">

        @forelse($villas as $villa)

        <div class="villa-card">

            <img
                src="{{ asset('storage/'.$villa->gambar_utama) }}"
                alt="{{ $villa->nama_villa }}">

            <div class="villa-content">

                <h3>
                    {{ $villa->nama_villa }}
                </h3>

                <div class="rating">
                    ⭐ {{ $villa->rating ?? '5.0' }}
                </div>

                <p class="lokasi">
                    📍 {{ $villa->lokasi }}
                </p>

                <div class="fitur">

                    <span>
                        🛏 {{ $villa->jumlah_kamar }} Kamar
                    </span>

                    <span>
                        🚿 {{ $villa->jumlah_kamar_mandi }} KM
                    </span>

                    <span>
                        👥 {{ $villa->kapasitas }} Orang
                    </span>

                </div>

                <a
                    href="{{ route('villa.detail',$villa->id) }}"
                    class="detail-btn">

                    SELENGKAPNYA

                </a>

            </div>

        </div>

        @empty

        <div class="empty-box">

            <h2>
                Tidak Ada Villa
            </h2>

            <br>

            <p>
                Belum ada villa pada kategori
                {{ $kategori }} kamar.
            </p>

        </div>

        @endforelse

    </div>

</div>

<footer>

    <h2>NgeVilla Batu</h2>

</footer>

</body>
</html>