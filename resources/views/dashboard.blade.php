@extends('menu/navbar')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body {
        background: #f6f4ff;
    }

    .welcome-box {
        background: linear-gradient(45deg, #6f42c1, #8e5cf7);
        color: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .card-modern {
        background: #fff;
        border-radius: 14px;
        padding: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .stat-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-icon {
        font-size: 32px;
        color: #6f42c1;
    }

    .stat-number {
        font-size: 26px;
        font-weight: 700;
    }

    .stat-label {
        font-size: 14px;
        color: #888;
    }

    .text-success {
        color: #28a745;
    }

    .text-danger {
        color: #dc3545;
    }
</style>

<div class="container-fluid">

    @if(auth()->user()->role == 'admin')

    <div class="welcome-box">
        <h4>Selamat Datang di SmartPark</h4>
        <p class="mb-0">{{ auth()->user()->name }}</p>
    </div>

    @elseif(auth()->user()->role == 'petugas')

    <div class="welcome-box">
        <h4>Dashboard Petugas</h4>
        <p class="mb-0">{{ auth()->user()->name }}</p>
    </div>

    @elseif(auth()->user()->role == 'owner')

    <div class="welcome-box">
        <h4>Laporan Pendapatan</h4>
        <p class="mb-0">{{ auth()->user()->name }}</p>
    </div>

    @endif

</div>

@endsection