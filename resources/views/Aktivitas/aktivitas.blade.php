@extends('menu/navbar')

@section('content')

<style>
    body {
        background: #f6f4ff;
    }

    .card-modern {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(111, 66, 193, 0.08);
        padding: 25px;
    }

    .title {
        color: #6f42c1;
        font-weight: 700;
    }

    .table-modern thead {
        background: linear-gradient(45deg, #6f42c1, #8e5cf7);
        color: white;
    }

    .table-modern th {
        font-weight: 600;
        text-align: center;
    }

    .table-modern td {
        vertical-align: middle;
        text-align: center;
    }

    .table-modern tbody tr {
        transition: 0.2s;
    }

    .table-modern tbody tr:hover {
        background: #f3efff;
    }

    .badge-custom {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-tambah {
        background: #e6ddff;
        color: #6f42c1;
    }

    .badge-edit {
        background: #fff3cd;
        color: #856404;
    }

    .badge-hapus {
        background: #fde2e2;
        color: #c82333;
    }

    .badge-default {
        background: #e2e3e5;
        color: #383d41;
    }

    .empty-state {
        padding: 30px;
        color: #999;
    }
</style>

<div class="container-fluid">

    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="title">Log Aktivitas Sistem</h4>
        </div>

        <div class="table-responsive">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($log as $index => $l)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($l->waktu_aktivitas)->format('d M Y, H:i') }}
                        </td>

                        <td>
                            <strong>{{ $l->name ?? '-' }}</strong>
                        </td>

                        <td>
                            @if(str_contains($l->aktivitas, 'Tambah'))
                            <span class="badge-custom badge-tambah">
                                {{ $l->aktivitas }}
                            </span>
                            @elseif(str_contains($l->aktivitas, 'Edit'))
                            <span class="badge-custom badge-edit">
                                {{ $l->aktivitas }}
                            </span>
                            @elseif(str_contains($l->aktivitas, 'Hapus'))
                            <span class="badge-custom badge-hapus">
                                {{ $l->aktivitas }}
                            </span>
                            @else
                            <span class="badge-custom badge-default">
                                {{ $l->aktivitas }}
                            </span>
                            @endif
                        </td>
                      
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="empty-state text-center">
                            Belum ada aktivitas
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection