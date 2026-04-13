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

    ```
    {{-- ================= ADMIN ================= --}}
    @if(auth()->user()->role == 'admin')

    <div class="welcome-box">
        <h4>Selamat Datang di SmartPark</h4>
        <p class="mb-0">{{ auth()->user()->name }}</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Total User</div>
                    <div class="stat-number">{{ $totalUser }}</div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Total Kendaraan</div>
                    <div class="stat-number">{{ $totalKendaraan }}</div>
                </div>
                <i class="bi bi-car-front stat-icon"></i>
            </div>
        </div>
    </div>

    {{-- ================= PETUGAS ================= --}}
    @elseif(auth()->user()->role == 'petugas')

    <div class="welcome-box">
        <h4>Dashboard Petugas</h4>
        <p class="mb-0">{{ auth()->user()->name }}</p>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Kendaraan Masuk Hari Ini</div>
                    <div class="stat-number text-success">{{ $totalMasuk }}</div>
                </div>
                <i class="bi bi-box-arrow-in-right stat-icon text-success"></i>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Kendaraan Keluar Hari Ini</div>
                    <div class="stat-number text-danger">{{ $totalKeluar }}</div>
                </div>
                <i class="bi bi-box-arrow-right stat-icon text-danger"></i>
            </div>
        </div>
    </div>

    {{-- ================= OWNER ================= --}}
    @elseif(auth()->user()->role == 'owner')

    <div class="welcome-box">
        <h4>Laporan Pendapatan</h4>
        <p class="mb-0">{{ auth()->user()->name }}</p>
    </div>

    <div class="row">

        <div class="col-md-4">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Hari Ini</div>
                    <div class="stat-number text-success">
                        Rp {{ number_format($pendapatanHari,0,',','.') }}
                    </div>
                </div>
                <i class="bi bi-cash-coin stat-icon text-success"></i>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Bulan Ini</div>
                    <div class="stat-number">
                        Rp {{ number_format($pendapatanBulan,0,',','.') }}
                    </div>
                </div>
                <i class="bi bi-bar-chart stat-icon"></i>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-modern stat-card">
                <div>
                    <div class="stat-label">Tahun Ini</div>
                    <div class="stat-number">
                        Rp {{ number_format($pendapatanTahun,0,',','.') }}
                    </div>
                </div>
                <i class="bi bi-graph-up stat-icon"></i>
            </div>
        </div>

    </div>

    {{-- BONUS SALDO --}}
    <div class="row mt-3">

        <div class="col-md-6">
            <div class="card-modern stat-card" style="border-left:5px solid #28a745;">
                <div>
                    <div class="stat-label">Saldo Cash</div>
                    <div class="stat-number text-success">
                        Rp {{ number_format($saldoCash,0,',','.') }}
                    </div>
                </div>
                <i class="bi bi-cash-stack stat-icon text-success"></i>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-modern stat-card" style="border-left:5px solid #0d6efd;">
                <div>
                    <div class="stat-label">Saldo Midtrans</div>
                    <div class="stat-number text-primary">
                        Rp {{ number_format($saldoMidtrans,0,',','.') }}
                    </div>
                </div>
                <i class="bi bi-credit-card stat-icon text-primary"></i>
            </div>
        </div>

    </div>

    @endif
    ```

</div>

@endsection