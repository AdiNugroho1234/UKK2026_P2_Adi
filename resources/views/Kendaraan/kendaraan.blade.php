@extends('menu/navbar')

@section('content')
<style>
    .card-modern {
        background: #ffffff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        padding: 30px;
    }

    .table-modern thead {
        background: #6f42c1;
        color: white;
        font-weight: 600;
    }

    .table-modern th,
    .table-modern td {
        padding: 15px 12px;
        vertical-align: middle;
    }

    .table-modern tbody tr {
        transition: all 0.2s ease;
    }

    .table-modern tbody tr:hover {
        background: #f5f3ff;
    }

    .badge-type {
        background: #e0d4f7;
        color: #6f42c1;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .price-box {
        background: #f4f0ff;
        color: #6f42c1;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
    }

    .btn-purple {
        background: #6f42c1;
        color: white;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        font-weight: 500;
        transition: 0.2s;
    }

    .btn-purple:hover {
        background: #5a35a5;
        color: white;
    }

    .action-btn {
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 13px;
        transition: 0.2s;
    }

    .action-btn:hover {
        opacity: 0.85;
    }
</style>

<div class="container-fluid">

    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 style="color:#6f42c1;font-weight:600">
                Data Kendaraan
            </h4>

            <a href="{{ route('Kendaraan.form') }}" class="btn-purple">
                + Tambah Kendaraan
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif / Jam</th>
                        <th>Warna</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kendaraan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>{{ $item->plat_kendaraan }}</strong>
                        </td>
                        <td>
                            <span class="badge-type">{{ $item->jenis_kendaraan }}</span>
                        </td>
                        <td>
                            <span class="price-box">Rp {{ number_format($item->tarif_per_jam,0,',','.') }}</span>
                        </td>

                        <td>{{ $item->warna }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('Kendaraan.show',$item->id) }}"
                                    class="btn btn-warning action-btn text-white">
                                    Edit
                                </a>

                                <form action="{{ route('Kendaraan.destroy',$item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger action-btn">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Data kendaraan belum tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection