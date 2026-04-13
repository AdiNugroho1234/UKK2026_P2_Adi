@extends('menu/navbar')
@section('content')

<div class="card p-4">

    <h4>
        @if($user)
        Edit User
        @else
        Tambah User
        @endif
    </h4>

    <form action="
@if($user)
{{ route('user.update',$user->id) }}
@else
{{ route('user.store') }}
@endif
" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control"
                value="{{ $user->name ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="{{ $user->email ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
            <small>Kosongkan jika tidak ingin mengganti password</small>
        </div>

        <div class="mb-3">
            <label>Role</label>

            <select name="role" class="form-control" id="roleSelect">

                <option value="admin"
                    {{ ($user->role ?? '')=='admin'?'selected':'' }}>
                    Admin
                </option>

                <option value="petugas"
                    {{ ($user->role ?? '')=='petugas'?'selected':'' }}>
                    Petugas
                </option>

                <option value="owner"
                    {{ ($user->role ?? '')=='owner'?'selected':'' }}>
                    Owner
                </option>

            </select>

        </div>

        <!-- SHIFT -->
        <div class="mb-3" id="shiftBox">
            <label>Shift</label>
            <select class="form-control" id="shiftSelect">
                <option value="">-- Pilih Shift --</option>
                <option value="pagi" {{ ($user->shift ?? '')=='pagi'?'selected':'' }}>Pagi</option>
                <option value="siang" {{ ($user->shift ?? '')=='siang'?'selected':'' }}>Siang</option>
                <option value="malam" {{ ($user->shift ?? '')=='malam'?'selected':'' }}>Malam</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Status</label>

            <select id="statusSelect" name="status" class="form-control">
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>

        </div>

        <button class="btn btn-primary">
            @if($user)
            Update
            @else
            Simpan
            @endif
        </button>

    </form>

</div>

@endsection