@extends('menu/navbar')

@section('content')


<div class="container-fluid">

    <div class="card-modern">


        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 style="color:#6f42c1;font-weight:600">
                Data Kendaraan
            </h4>

            <div class="d-flex gap-2">

                <!-- PRINT BUTTON -->
                <button onclick="printTable()" class="btn-purple">
                    <i class="bi bi-printer"></i>
                </button>

                <a href="{{ route('Kendaraan.form') }}" class="btn-purple">
                    + Tambah
                </a>


            </div>

        </div>

        <!-- TABLE -->
        <div class="table-responsive" id="printArea">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif / Jam</th>
                        <th>Warna</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kendaraan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td><strong>{{ $item->plat_kendaraan }}</strong></td>

                        <td>
                            <span class="badge-type">
                                {{ $item->jenis_kendaraan }}
                            </span>
                        </td>

                        <td>
                            <span class="price-box">
                                Rp {{ number_format($item->tarif_per_jam,0,',','.') }}
                            </span>
                        </td>

                        <td>{{ $item->warna }}</td>

                        <td class="no-print">
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="{{ route('Kendaraan.show',$item->id) }}"
                                    class="btn btn-warning action-btn text-white">
                                    Edit
                                </a>

                                <form action="{{ route('Kendaraan.destroy',$item->id) }}"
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
                        <td colspan="6" class="text-center text-muted">
                            Data kendaraan belum tersedia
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
            <title>Print Data Kendaraan</title>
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

                .no-print {
                    display: none !important;
                }
            </style>
        </head>
        <body>
            <h3 style="text-align:center;">Data Kendaraan</h3>
            ${content}
        </body>
        </html>
    `);

        win.document.close();
        win.print();
    }
</script>

@endsection