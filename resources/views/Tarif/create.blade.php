@extends('menu.navbar')

@section('content')
<div class="card">
    <div class="card-body">
        <h4>Tambah obat Pesan</h4>

        <form action="{{ route('Tarif.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $tarif['id'] ?? '' }}">

            <div class="mb-3">
                <label for="jenis_kendaraan">jenis kendaraan</label>
                <input type="text" name="jenis_kendaraan" class="form-control"
                    value="{{ $tarif['jenis_kendaraan'] ?? '' }}" required>
            </div>

            <div class="mb-3">
                <label for="tarif_per_jam">tarif/jam</label>
                <input type="number" name="tarif_per_jam" class="form-control"
                    value="{{ $tarif['tarif_per_jam'] ?? '' }}" required>
            </div>

            <button type="submit" class="btn btn-primary">
                {{ $tarif['id'] ? 'Update' : 'Simpan' }}
            </button>
        </form>

    </div>
</div>
@endsection