@extends('menu/navbar')

@section('content')

<style>
    .card-modern {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        padding: 25px;
    }

    .table-modern thead {
        background: #6f42c1;
        color: white;
    }

    .table-modern th {
        padding: 14px;
        font-weight: 600;
    }

    .table-modern td {
        padding: 14px;
        vertical-align: middle;
    }

    .table-modern tbody tr {
        transition: 0.2s;
    }

    .table-modern tbody tr:hover {
        background: #f5f3ff;
    }

    .btn-purple {
        background: #6f42c1;
        color: white;
        border: none;
        padding: 7px 16px;
        border-radius: 6px;
    }

    .btn-purple:hover {
        background: #5a35a5;
        color: white;
    }

    .price-box {
        background: #f4f0ff;
        color: #6f42c1;
        padding: 8px 14px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
    }

    .action-btn {
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 13px;
    }
</style>

<div class="container-fluid">

    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 style="color:#6f42c1;font-weight:600">
                Data area Parkir
            </h4>

            <a href="{{ route('Area.form') }}" class="btn-purple">
                + Tambah area
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Area Kendaraan</th>
                        <th>kapasitas</th>
                        <th>terisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($area as $index => $item)

                    <tr>

                        <td>{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->nama_area }}</strong>
                        </td>
                        <td>
                            <strong>{{ $item->kapasitas }}</strong>
                        </td>
                        <td>
                            <strong>{{ $terisiPerArea[$item->id] ?? 0 }}/{{ $item->kapasitas }}</strong>
                        </td>
                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ url('Area/create?id=' . $item->id) }}"
                                    class="btn btn-warning action-btn text-white">
                                    Edit
                                </a>

                                <form action="{{ route('Area.destroy',$item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus area ini?')">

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
                        <td colspan="4" class="text-center text-muted">
                            Data area belum tersedia
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection