@extends('menu/navbar')

@section('content')

<div class="container-fluid">

    <div class="card-modern">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

            <h4 style="color:#6f42c1;font-weight:600;margin:0;">
                Data Tarif Parkir
            </h4>

            <div class="d-flex gap-2">

                <!-- PRINT -->
                <button onclick="printTable()" class="btn-purple">
                    <i class="bi bi-printer"></i>
                </button>

                <!-- TAMBAH -->
                <a href="{{ route('Tarif.create') }}" class="btn-purple">
                    + Tambah Tarif
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive" id="printArea">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($tarif as $index => $item)

                    <tr>

                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>{{ $item->jenis_kendaraan }}</strong>
                        </td>

                        <td>
                            <span class="price-box">
                                Rp {{ number_format($item->tarif_per_jam,0,',','.') }}
                            </span>
                        </td>

                        <!-- AKSI -->
                        <td class="no-print text-center align-middle">
                            <div class="d-flex justify-content-center align-items-center gap-2">

                                <a href="{{ url('Tarif/create?id=' . $item->id) }}"
                                    class="btn btn-warning action-btn text-white">
                                    Edit
                                </a>

                                <form action="{{ route('Tarif.destroy',$item->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">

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
                            Data tarif belum tersedia
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    function printTable() {
        let content = document.getElementById('printArea').innerHTML;

        let win = window.open('', '', 'width=900,height=700');

        win.document.write(`
            <html>
            <head>
                <title>Print Tarif</title>
                <style>
                    body { font-family: Arial; }

                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    th, td {
                        border: 1px solid #ddd;
                        padding: 10px;
                        text-align: center;
                    }

                    th {
                        background: #6f42c1;
                        color: white;
                    }

                    /* 🔥 HILANGKAN KOLOM AKSI */
                    th.no-print,
                    td.no-print {
                        display: none;
                    }
                </style>
            </head>
            <body>

                <h3 style="text-align:center;">Data Tarif Parkir</h3>

                ${content}

            </body>
            </html>
        `);

        win.document.close();
        win.print();
    }
</script>

@endsection