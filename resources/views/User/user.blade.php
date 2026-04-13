@extends('menu/navbar')
@section('content')

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 style="color:#6f42c1;font-weight:600">Data User</h4>
        <a href="{{ route('user.create') }}" class="btn-purple no-print">Tambah User</a>
    </div>

    <!-- OWNER -->
    <div class="card-modern">
        <div class="d-flex justify-content-between mb-2">
            <h5 style="color:#6f42c1">Owner</h5>
            <button onclick="printSection('ownerTable')" class="btn-purple no-print">
                <i class="bi bi-printer"></i>
            </button>
        </div>

        <div id="ownerTable">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="text-left">Nama</th>
                        <th class="text-left">Email</th>
                        <th>Status</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($owner as $u)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-left">{{ $u->name }}</td>
                        <td class="text-left">{{ $u->email }}</td>
                        <td>
                            <span class="badge-status {{ $u->status }}">
                                {{ ucfirst($u->status) }}
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="aksi-btn">
                                <a href="{{ route('user.edit',$u->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('user.delete',$u->id) }}" class="btn btn-danger btn-sm">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">Data kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ADMIN -->
    <div class="card-modern">
        <div class="d-flex justify-content-between mb-2">
            <h5 style="color:#6f42c1">Admin</h5>
            <button onclick="printSection('adminTable')" class="btn-purple no-print">
                <i class="bi bi-printer"></i>
            </button>
        </div>

        <div id="adminTable">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="text-left">Nama</th>
                        <th class="text-left">Email</th>
                        <th>Status</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admin as $u)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-left">{{ $u->name }}</td>
                        <td class="text-left">{{ $u->email }}</td>
                        <td>
                            <span class="badge-status {{ $u->status }}">
                                {{ ucfirst($u->status) }}
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="aksi-btn">
                                <a href="{{ route('user.edit',$u->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('user.delete',$u->id) }}" class="btn btn-danger btn-sm">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">Data kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- PETUGAS -->
    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <!-- KIRI -->
            <h5 style="color:#6f42c1;margin:0;">Petugas</h5>

            <!-- KANAN (FILTER + PRINT JADI 1 BARIS) -->
            <div class="d-flex align-items-center gap-2 no-print">

                <label style="margin:0;">Shift:</label>

                <select id="filterShift" class="form-control" style="width:140px;">
                    <option value="">Semua</option>
                    <option value="pagi">Pagi</option>
                    <option value="siang">Siang</option>
                    <option value="malam">Malam</option>
                </select>

                <!-- 🔥 BUTTON PRINT NEMPEL -->
                <button onclick="printSection('petugasTable')" class="btn-purple">
                    <i class="bi bi-printer"></i>
                </button>

            </div>

        </div>

        <div id="petugasTable">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="text-left">Nama</th>
                        <th class="text-left">Email</th>
                        <th>Shift</th>
                        <th>Status</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($petugas as $u)
                    <tr class="row-data" data-shift="{{ $u->shift }}">
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-left">{{ $u->name }}</td>
                        <td class="text-left">{{ $u->email }}</td>
                        <td>{{ ucfirst($u->shift) }}</td>
                        <td>
                            <span class="badge-status {{ $u->status }}">
                                {{ ucfirst($u->status) }}
                            </span>
                        </td>
                        <td class="no-print">
                            <div class="aksi-btn">
                                <a href="{{ route('user.edit',$u->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <a href="{{ route('user.delete',$u->id) }}" class="btn btn-danger btn-sm">Delete</a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">Data kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>


@endsection