<!DOCTYPE html>
<html>
<head>
    <title>Admin NgeVilla Batu</title>

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI',sans-serif;
    }

    body{
        background:#f5f6fa;
    }

    /* =========================
       SIDEBAR
    ========================= */

    .sidebar{
        position:fixed;
        left:0;
        top:0;
        width:260px;
        height:100vh;
        background:#1f1d24;
        color:white;
        padding:30px;
    }

    .logo{
        font-size:24px;
        font-weight:bold;
        margin-bottom:40px;
    }

    .sidebar a{
        display:block;
        color:white;
        text-decoration:none;
        padding:15px;
        margin-bottom:10px;
        border-radius:8px;
        transition:.3s;
    }

    .sidebar a:hover{
        background:#e6911d;
    }

    .logout-btn{
        width:100%;
        padding:12px;
        border:none;
        border-radius:8px;
        background:#dc3545;
        color:white;
        cursor:pointer;
        margin-top:30px;
    }

    /* =========================
       CONTENT
    ========================= */

    .content{
        margin-left:260px;
        padding:40px;
    }

    .topbar{
        background:white;
        padding:20px;
        border-radius:12px;
        margin-bottom:30px;
        box-shadow:0 2px 10px rgba(0,0,0,.08);
    }

    /* =========================
       CARD FORM
    ========================= */

    .card-form{
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 3px 15px rgba(0,0,0,.08);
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
        color:#333;
    }

    .form-group input,
    .form-group textarea,
    .form-group select{
        width:100%;
        padding:12px;
        border:1px solid #ddd;
        border-radius:8px;
        outline:none;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus{
        border-color:#e6911d;
    }

    .preview-image{
        width:250px;
        border-radius:10px;
        margin-top:10px;
    }

    /* =========================
       BUTTON
    ========================= */

    .btn-add{
        background:#e6911d;
        color:white;
        text-decoration:none;
        padding:12px 20px;
        border-radius:8px;
        display:inline-block;
        margin-bottom:20px;
        font-weight:600;
        transition:.3s;
    }

    .btn-add:hover{
        background:#d6810c;
    }

    .btn-primary{
        background:#e6911d;
        color:white;
        border:none;
        padding:12px 25px;
        border-radius:8px;
        cursor:pointer;
    }

    .btn-secondary{
        background:#6c757d;
        color:white;
        padding:12px 25px;
        border-radius:8px;
        text-decoration:none;
    }

    .action{
        margin-top:30px;
        display:flex;
        gap:15px;
    }

    /* =========================
       TABLE
    ========================= */

    .villa-table{
        width:100%;
        border-collapse:collapse;
    }

    .villa-table th,
    .villa-table td{
        text-align:center;
        vertical-align:middle;
    }

    .villa-table th{
        background:#f8f8f8;
        padding:20px;
        font-size:18px;
        font-weight:700;
    }

    .villa-table td{
        padding:25px 15px;
    }

    .villa-table img{
        width:120px;
        height:90px;
        object-fit:cover;
        border-radius:10px;
    }

    .villa-table th:last-child,
    .villa-table td:last-child{
        width:250px;
    }

    /* =========================
       ACTION BUTTONS
    ========================= */

    .action-buttons{
        display:flex;
        justify-content:center;
        align-items:center;
        gap:10px;
    }

    .action-buttons form{
        margin:0;
    }

    .btn-edit{
        background:#0d6efd;
        color:white;
        text-decoration:none;
        padding:10px 18px;
        border-radius:8px;
        font-size:14px;
        font-weight:600;
        transition:.3s;
    }

    .btn-edit:hover{
        background:#0b5ed7;
    }

    .btn-delete{
        background:#dc3545;
        color:white;
        border:none;
        padding:10px 18px;
        border-radius:8px;
        font-size:14px;
        font-weight:600;
        cursor:pointer;
        transition:.3s;
    }

    .btn-delete:hover{
        background:#bb2d3b;
    }

    </style>
</head>
<body>

<div class="sidebar">

    <div class="logo">
        NgeVilla Batu
    </div>

    <a href="{{ route('admin.dashboard') }}">
        📊 Dashboard
    </a>

    <a href="{{ route('villas.index') }}">
        🏡 Kelola Villa
    </a>


    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button class="logout-btn">
            Logout
        </button>
    </form>

</div>

<div class="content">

    <div class="topbar">
        <h2>@yield('title')</h2>
    </div>

    @yield('content')

</div>

</body>
</html>