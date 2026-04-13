@extends('menu/navbar')

@section('content')


<div class="container-fluid">

    <div class="card-modern">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="title"><i class="bi bi-clock-history"></i> Riwayat Parkir</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('Transaksi.transaksi') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <button id="print-struk" class="btn-purple">
                    <i class="bi bi-printer"></i>
                </button>
            </div>
        </div>

        <form method="GET" class="filter-box">
            <div class="row">
                <div class="col-md-4">
                    <label>Dari</label>
                    <input type="date" name="dari" class="form-control" value="{{ request('dari') }}">
                </div>

                <div class="col-md-4">
                    <label>Sampai</label>
                    <input type="date" name="sampai" class="form-control" value="{{ request('sampai') }}">
                </div>

                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button class="btn-purple w-100">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ url()->current() }}" class="btn btn-light w-100">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>

        @if(request('dari') && request('sampai'))
        <div class="mb-3 text-muted">
            Periode: {{ request('dari') }} - {{ request('sampai') }}
        </div>
        @endif

        <div class="table-responsive" id="area-print">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Metode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $item->plat_kendaraan }}</strong></td>
                        <td>{{ $item->jenis_kendaraan }}</td>
                        <td>{{ $item->nama_area }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->waktu_masuk)->format('d/m/Y H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->waktu_keluar)->format('d/m/Y H:i') }}</td>
                        <td>{{ $item->durasi }}</td>
                        <td><span class="price-box">Rp {{ number_format($item->biaya_total,0,',','.') }}</span></td>
                        <td>{{ ucfirst($item->status_pembayaran) }}</td>
                        <td>{{ ucfirst($item->metode_pembayaran) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="empty-state text-center">
                            Tidak ada data
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

<script>
    document.getElementById('print-struk').addEventListener('click', function() {
        const printArea = document.getElementById('area-print').innerHTML;

        const win = window.open('', '', 'width=900,height=700');

        win.document.write(`
            <html>
                <head>
                    <title>Struk Riwayat Parkir</title>
                    <style>
                        body { font-family: Arial; padding: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
                        th { background: #6f42c1; color: white; }
                    </style>
                </head>
                <body>
                    <h3 style="text-align:center;">Riwayat Parkir</h3>
                    ${printArea}
                </body>
            </html>
        `);

        win.document.close();
        win.print();
    });
</script>

@endsection