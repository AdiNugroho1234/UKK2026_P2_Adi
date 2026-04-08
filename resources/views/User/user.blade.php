@extends('menu/navbar')
@section('content')

<style>
    .card-modern {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        padding: 25px;
    }

    .table-modern thead {
        background: #6f42c1;
        color: white;
    }

    .table-modern th {
        font-weight: 500;
        padding: 14px;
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
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-purple:hover {
        background: #5936a2;
    }

    .badge-success {
        background: #e6f9f0;
        color: #00a65a;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .search-box {
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 8px 12px;
        width: 250px;
    }
</style>

<div class="container-fluid">

    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 style="color:#6f42c1;font-weight:600">
                Data User
            </h4>

            <div>


                <a href="{{ route('user.create') }}" class="btn-purple ms-2">
                    Tambah User
                </a>

            </div>

        </div>


        <div class="table-responsive">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($users as $u)

                    <tr>

                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->role }}</td>

                        <td>

                            @if($u->status == 'aktif')

                            <span class="badge bg-success">Aktif</span>

                            @else

                            <span class="badge bg-danger">Nonaktif</span>

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('user.edit',$u->id) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="{{ route('user.delete',$u->id) }}"
                                class="btn btn-danger btn-sm">
                                Delete
                            </a>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection