@extends('admin.layouts.app')

@section('title','Dashboard')

@section('content')

<div class="card">

<div style="
    background:white;
    padding:30px;
    border-radius:12px;
    width:300px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
">

    <h3>Total Villa</h3>

    <h1 style="
        margin-top:15px;
        color:#e6911d;
        font-size:50px;
    ">
        {{ $totalVilla }}
    </h1>

</div>

</div>

@endsection
