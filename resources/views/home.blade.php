<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NgeVilla Batu</title>

    <style>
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
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f4f4;
        }

        nav{
            background:#ddb17a;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 80px;
        }

        .logo{
            font-size:24px;
            font-weight:bold;
        }

        nav ul{
            display:flex;
            list-style:none;
            gap:30px;
        }

        nav a{
            text-decoration:none;
            color:black;
            font-weight:bold;
        }

        .hero{
            height:600px;
            background:url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?q=80&w=1600')
            center/cover no-repeat;
            display:flex;
            align-items:center;
            padding:80px;
            color:white;
        }

        .hero-content{
            max-width:600px;
        }

        .hero h1{
            font-size:64px;
            line-height:1.1;
            margin:15px 0;
        }

        .btn{
            display:inline-block;
            padding:12px 25px;
            margin-right:10px;
            text-decoration:none;
            color:white;
            font-weight:bold;
        }

        .btn-primary{
            background:#e6911d;
        }

        .btn-dark{
            background:#222;
        }

        section{
            padding:80px;
        }

        .title{
            text-align:center;
            margin-bottom:50px;
            font-size:32px;
        }

/* SECTION VILLA */

.villa-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:35px;
    margin-top:50px;
}

.villa-card{
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    transition:.3s;

    display:flex;
    flex-direction:column;
}

.villa-card:hover{
    transform:translateY(-5px);
}

.villa-card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.villa-info{
    padding:18px;

    display:flex;
    flex-direction:column;
    flex:1;
}

.villa-info h3{
    font-size:28px;
    font-weight:700;
    color:#222;

    min-height:70px;
    margin-bottom:10px;
}

.rating{
    font-size:22px;
    margin-bottom:8px;
    color:#f39c12;
}

.lokasi{
    font-size:18px;
    color:#555;

    min-height:50px;
    margin-bottom:12px;
}

.fitur{
    display:flex;
    flex-wrap:wrap;
    gap:12px;
    font-size:16px;
    color:#444;
    margin-bottom:20px;
}

.btn-detail{
    margin-top:auto;

    display:block;
    width:100%;

    background:#e6911d;
    color:white;

    text-align:center;
    text-decoration:none;

    padding:12px;
    border-radius:8px;

    font-size:16px;
    font-weight:700;
    letter-spacing:1px;

    transition:.3s;
}

.btn-detail:hover{
    background:#c87808;
    transform:translateY(-2px);
}
        .rules{
            background:#ddb17a;
        }

        .rules-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:25px;
        }

        .rule-card{
            background:white;
            padding:25px;
            min-height:220px;
             font-size:20px;
        }

        .rule-card h4{
             font-size:25px;
            margin-bottom:15px;
        }

        footer{
            background:#1f1d24;
            color:white;
            padding:50px 80px;
            display:flex;
            justify-content:space-between;
            flex-wrap:wrap;
            gap:40px;
        }

        footer ul{
            list-style:none;
        }

        footer li{
            margin:10px 0;
        }

        @media(max-width:768px){

            nav{
                padding:20px;
                flex-direction:column;
                gap:15px;
            }

            .hero{
                padding:30px;
            }

            .hero h1{
                font-size:42px;
            }

            section{
                padding:40px 20px;
            }

            .villa-grid,
            .rules-grid{
                grid-template-columns:1fr;
            }

            footer{
                padding:40px 20px;
                flex-direction:column;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">NgeVilla Batu</div>

    <ul class="menu">
        <li><a href="#">BERANDA</a></li>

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

<section class="hero">
    <div class="hero-content">
        <p>TEMUKAN</p>

        <h1>
            Villa Nyaman untuk
            Liburan Terbaik
            di Batu
        </h1>

        <a href="#" class="btn btn-primary">Reservasi</a>
        <a href="#" class="btn btn-dark">Lihat Villa</a>
    </div>
</section>

<section>
    <h2 class="title">REKOMENDASI VILLA</h2>

<div class="villa-grid">

@foreach($villas as $villa)

<div class="villa-card">

    <img
        src="{{ asset('storage/'.$villa->gambar_utama) }}"
        alt="{{ $villa->nama_villa }}">

    <div class="villa-info">

        <h3>{{ $villa->nama_villa }}</h3>

        <div class="rating">
            ⭐ {{ $villa->rating }}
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
            class="btn-detail">

            SELENGKAPNYA

        </a>

    </div>

</div>

@endforeach

</div>
</section>

<section class="rules">

    <h2 class="title">SYARAT & KETENTUAN</h2>

    <div class="rules-grid">

        <div class="rule-card">
            <h4>Jam Operasional Booking</h4>
            <p>Check-in mulai pukul 14.00 WIB dan check-out maksimal pukul 12.00 WIB.</p>
        </div>

        <div class="rule-card">
            <h4>Aturan Keterlambatan Check-out</h4>
            <p>Keterlambatan lebih dari 20 menit dikenakan biaya tambahan.</p>
        </div>

        <div class="rule-card">
            <h4>Pelunasan Sebelum Check-in</h4>
            <p>Pembayaran wajib lunas H-1 sebelum check-in.</p>
        </div>

        <div class="rule-card">
            <h4>DP Booking</h4>
            <p>DP minimal 50% dari total harga villa.</p>
        </div>

        <div class="rule-card">
            <h4>Peraturan Selama Menginap</h4>
            <p>Dilarang membawa narkoba, senjata tajam, dan membuat keributan.</p>
        </div>

        <div class="rule-card">
            <h4>Jam Tenang Villa</h4>
            <p>Harap menjaga ketenangan setelah pukul 22.00 WIB.</p>
        </div>

    </div>

</section>

<footer>

    <div>
        <h2>NgeVilla Batu</h2>
        <p>Temukan villa terbaik untuk liburan Anda.</p>
    </div>

    <div>
        <h3>Quick Link</h3>

        <ul>
            <li>Beranda</li>
            <li>Villa</li>
            <li>Syarat & Ketentuan</li>
        </ul>
    </div>

    <div>
        <h3>Kontak</h3>
        <p>Batu, Jawa Timur</p>
        <p> </p>
        <p>ngevillabatu@gmail.com</p>
    </div>

</footer>

</body>
</html>