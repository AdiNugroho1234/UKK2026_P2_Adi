@extends('menu.navbar')

@section('content')
<div class="card">
    <div class="card-body">
        <h4>Tambah obat Pesan</h4>

        <form action="{{ route('Area.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $area['id'] ?? '' }}">

            <div class="mb-3">
                <label for="nama_area">nama area</label>
                <input type="text" name="nama_area" class="form-control"
                    value="{{ $area['nama_area'] ?? '' }}" required>
            </div>

            <div class="mb-3">
                <label for="kapasitas">kapasitas</label>
                <input type="number" name="kapasitas" class="form-control"
                    value="{{ $area['kapasitas'] ?? '' }}" required>
            </div>

            <button type="submit" class="btn btn-primary">
                {{ $area['id'] ? 'Update' : 'Simpan' }}
            </button>
        </form>

    </div>
</div>
@endsection