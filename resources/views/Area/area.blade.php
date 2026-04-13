@extends('menu/navbar')

@section('content')


<div class="container-fluid">

    <div class="card-modern">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 style="color:#6f42c1;font-weight:600">
                Data Area Parkir
            </h4>

            <div class="d-flex gap-2">

                <!-- 🔥 PRINT BUTTON -->
                <button onclick="printTable()" class="btn-purple">
                    <i class="bi bi-printer"></i>
                </button>
                <a href="{{ route('Area.form') }}" class="btn-purple">
                    + Tambah Area
                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive" id="printArea">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Area Kendaraan</th>
                        <th>Kapasitas</th>
                        <th>Terisi</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($area as $index => $item)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td><strong>{{ $item->nama_area }}</strong></td>

                        <td>{{ $item->kapasitas }}</td>

                        <td>
                            {{ $terisiPerArea[$item->id] ?? 0 }}/{{ $item->kapasitas }}
                        </td>

                        <!-- ❌ TIDAK IKUT PRINT -->
                        <td class="no-print">
                            <div class="d-flex gap-2 justify-content-center">

                                <a href="{{ url('Area/create?id=' . $item->id) }}"
                                    class="btn btn-warning action-btn text-white">
                                    Edit
                                </a>

                                <form action="{{ route('Area.destroy',$item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin hapus?')">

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
                        <td colspan="5" class="text-center text-muted">
                            Data area belum tersedia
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
            <title>Print Area Parkir</title>
            <style>
                body { font-family: Arial; }

                table {
                    width:100%;
                    border-collapse: collapse;
                }

                th, td {
                    border:1px solid #ddd;
                    padding:10px;
                    text-align:center;
                }

                th {
                    background:#6f42c1;
                    color:white;
                }

                /* 🔥 INI YANG BIKIN AKSI HILANG */
                .no-print {
                    display: none !important;
                }
            </style>
        </head>
        <body>
            <h3 style="text-align:center;">Data Area Parkir</h3>
            ${content}
        </body>
        </html>
    `);

        win.document.close();
        win.print();
    }
</script>

@endsection