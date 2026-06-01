<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Syarat & Ketentuan</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    .back-btn{
    display:inline-block;
    margin-bottom:30px;
    padding:10px 20px;
    background:#ddb07b;
    color:black;
    text-decoration:none;
    font-weight:600;
    border-radius:5px;
    transition:.3s;
}

.back-btn:hover{
    background:#c89457;
}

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

.logo{
    font-size:18px;
    font-weight:700;
}

.menu{
    display:flex;
    list-style:none;
    gap:40px;
}

.menu a{
    text-decoration:none;
    color:#000;
    font-weight:600;
}

/* CONTENT */

.container{
    width:85%;
    margin:40px auto;
}

.breadcrumb{
    font-size:14px;
    font-weight:600;
    margin-bottom:40px;
}

.card-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:35px;
}

.card{
    background:white;
    padding:30px;
    min-height:270px;
}

.card h3{
    margin:15px 0;
    font-size:28px;
}

.card p{
    line-height:1.7;
    color:#333;
}

.icon{
    font-size:40px;
}

/* FOOTER */

footer{
    background:#1d1c22;
    color:white;
    padding:60px 80px;
    margin-top:50px;
}

.footer-container{
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
}

.footer-logo{
    font-size:28px;
    font-weight:bold;
}

.footer-title{
    margin-bottom:20px;
}

.footer-col{
    max-width:300px;
}

.footer-col ul{
    list-style:none;
}

.footer-col li{
    margin-bottom:10px;
}

.footer-col a{
    color:white;
    text-decoration:none;
}

.whatsapp{
    position:fixed;
    right:25px;
    bottom:25px;
    width:65px;
    height:65px;
    border-radius:50%;
    background:#25d366;
    color:white;
    text-decoration:none;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:32px;
}

@media(max-width:992px){

    .card-grid{
        grid-template-columns:repeat(2,1fr);
    }

    nav{
        padding:20px;
    }

}

@media(max-width:768px){

    .card-grid{
        grid-template-columns:1fr;
    }

    .menu{
        display:none;
    }

}

</style>

</head>
<body>

<nav>

    <div class="logo">
        NgeVilla Batu
    </div>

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
    🏠 SYARAT & KETENTUAN
</div>

<a href="/" class="back-btn">
    ← Kembali ke Beranda
</a>

    <div class="card-grid">

        <div class="card">
            <div class="icon">🕒</div>
            <h3>Jam Operasional Booking</h3>
            <p>
                Check-in dimulai pukul 14.00 WIB dan
                check-out maksimal pukul 12.00 WIB.
            </p>
        </div>

        <div class="card">
            <div class="icon">❗</div>
            <h3>Aturan Keterlambatan Check-out</h3>
            <p>
                Keterlambatan lebih dari 20 menit akan
                dikenakan biaya tambahan sesuai kebijakan villa.
            </p>
        </div>

        <div class="card">
            <div class="icon">💳</div>
            <h3>Pelunasan Sebelum Check-in</h3>
            <p>
                Pembayaran wajib dilunasi maksimal H-1
                sebelum tanggal check-in.
            </p>
        </div>

        <div class="card">
            <div class="icon">🤝</div>
            <h3>DP Booking</h3>
            <p>
                Reservasi dianggap sah setelah
                pembayaran DP minimal 50%.
            </p>
        </div>

        <div class="card">
            <div class="icon">❌</div>
            <h3>Peraturan Selama Menginap</h3>
            <p>
                Dilarang membawa narkotika,
                senjata tajam, dan barang terlarang lainnya.
            </p>
        </div>

        <div class="card">
            <div class="icon">🔇</div>
            <h3>Jam Tenang Villa</h3>
            <p>
                Mohon menjaga ketenangan setelah
                pukul 22.00 WIB.
            </p>
        </div>

        <div class="card">
            <div class="icon">↔️</div>
            <h3>Kebijakan Perubahan Villa</h3>
            <p>
                Penyewa tidak dapat mengganti
                pilihan villa setelah booking disepakati.
            </p>
        </div>

        <div class="card">
            <div class="icon">🏦</div>
            <h3>Rekening Pembayaran Resmi</h3>
            <p>
                Pembayaran hanya dilakukan ke rekening
                resmi yang tertera pada sistem.
            </p>
        </div>

    </div>

</div>

<footer>

    <div class="footer-container">

        <div class="footer-col">
            <div class="footer-logo">
                NgeVilla Batu
            </div>
        </div>

        <div class="footer-col">
            <h3 class="footer-title">Quick Link</h3>

            <ul>
                <li><a href="/">Beranda</a></li>
                <li><a href="{{ route('syarat') }}">Syarat & Ketentuan</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3 class="footer-title">Contact Us</h3>

            <p>Jl. Singoleksono</p>
            <p>Batu, Jawa Timur</p>
            <p></p>
            <p>ngevillabatu@gmail.com</p>
        </div>

    </div>

</footer>

<a href="https://wa.me/" class="whatsapp">
    ☎
</a>

</body>
</html>