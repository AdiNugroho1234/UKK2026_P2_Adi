@extends('menu/navbar')

@section('content')


<div class="container-fluid">

    <div class="card-modern">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="title">Log Aktivitas Sistem</h4>

            <!-- 🔥 PRINT BUTTON -->
            <button onclick="printTable()" class="btn-purple">
                <i class="bi bi-printer"></i>
            </button>
        </div>

        <!-- TABLE -->
        <div class="table-responsive" id="printArea">
            <table class="table table-modern align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($log as $index => $l)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($l->waktu_aktivitas)->format('d M Y, H:i') }}
                        </td>

                        <td>
                            <strong>{{ $l->name ?? '-' }}</strong>
                        </td>

                        <td>
                            @if(str_contains($l->aktivitas, 'Tambah'))
                            <span class="badge-custom badge-tambah">
                                {{ $l->aktivitas }}
                            </span>
                            @elseif(str_contains($l->aktivitas, 'Edit'))
                            <span class="badge-custom badge-edit">
                                {{ $l->aktivitas }}
                            </span>
                            @elseif(str_contains($l->aktivitas, 'Hapus'))
                            <span class="badge-custom badge-hapus">
                                {{ $l->aktivitas }}
                            </span>
                            @else
                            <span class="badge-custom badge-default">
                                {{ $l->aktivitas }}
                            </span>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="empty-state text-center">
                            Belum ada aktivitas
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
            <title>Log Aktivitas</title>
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
            </style>
        </head>
        <body>
            <h3 style="text-align:center;">Log Aktivitas Sistem</h3>
            ${content}
        </body>
        </html>
    `);

        win.document.close();
        win.print();
    }
</script>

@endsection