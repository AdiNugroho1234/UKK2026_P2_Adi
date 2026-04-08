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

            <select name="role" class="form-control">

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

        <div class="mb-3">
            <label>Status</label>

            <select name="status" class="form-control">

                <option value="aktif"
                    {{ ($user->status ?? '')=='aktif'?'selected':'' }}>
                    Aktif
                </option>

                <option value="nonaktif"
                    {{ ($user->status ?? '')=='nonaktif'?'selected':'' }}>
                    Nonaktif
                </option>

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