<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
    th {
        background-color: #507ac9;
        color: white;
        text-align: center;
        padding: 6px;
        font-weight: bold;
    }
    </style>

    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid black;
        padding: 6px;
    }

    th {
        background-color: #305496;
        color: white;
        text-align: center;
        font-weight: bold;
    }
</style>

</head>

<body>

    <div class="row mt-4">
        <div class="col-md-12">
            <h5 class="text-center">LAPORAN PENGADUAN TROUBLESHOOTING ICT</h5>
        </div>
    </div>

    <div class="row mt-2 ms-1 me-1">
        <div class="col-md-12">
            Awal : {{ $awal }}
        </div>
    </div>
    <div class="row mt-2 ms-1 me-1">
        <div class="col-md-12">
            Akhir : {{ $akhir }}
        </div>
    </div>

    <div class="row mt-2 mx-1">
        <table> 

            <thead>
                <tr> 
                    <th class="fs-6">No</th>
                    <th class="fs-6">Kode Pengaduan</th>
                    <th class="fs-6">Nama Pelapor</th>
                    <th class="fs-6">Tanggal Pengaduan</th>
                    <th class="fs-6">Kategori</th>
                    <th class="fs-6">Prioritas</th>
                    <th class="fs-6">Keterangan</th>
                    <th class="fs-6">Status</th>
                    <th class="fs-6">Tanggal Selesai</th>
                    <th class="fs-6">Teknisi</th>
                </tr>
            </thead>

            <tbody>
                @php
                    $nomor = 1;
                    $noPerKategori = [];
                @endphp

                @foreach ($dataPengaduan as $pengaduan)
                @php
                    $kategori = $pengaduan->kategori;

                    if (!isset($noPerKategori[$kategori])) {
                        $noPerKategori[$kategori] = 1;
                    }

                    if ($kategori == 'Software') {
                        $singkatKategori = 'SOFT';
                    } elseif ($kategori == 'Jaringan') {
                        $singkatKategori = 'JAR';
                    } else {
                        $singkatKategori = strtoupper(substr($kategori, 0, 3));
                    }

                    $tanggal = \Carbon\Carbon::parse($pengaduan->created_at)->format('dmy');
                     $prioritas = strtoupper(substr($pengaduan->prioritas, 0, 1));
                    $kodeUrut = str_pad($noPerKategori[$kategori], 3, '0', STR_PAD_LEFT);

                    $kodePengaduanBaru = "ICT-$tanggal-$singkatKategori-$prioritas-$kodeUrut";

                    $noPerKategori[$kategori]++;
                @endphp

                <tr>
                    <td>{{ $nomor++ }}</td>
                    <td>{{ $kodePengaduanBaru }}</td>
                    <td>{{ $pengaduan->user->username }}</td>
                    <td>{{ $pengaduan->created_at }}</td>
                    <td>{{ $pengaduan->kategori }}</td>
                    <td>{{ $pengaduan->prioritas }}</td>
                    <td>{{ $pengaduan->keterangan }}</td>
                    <td>{{ $pengaduan->status }}</td>
                    <td>{{ $pengaduan->tanggal_selesai }}</td>
                    <td>{{ $pengaduan->teknisi != null ? $pengaduan->teknisi->username : '-' }}</td>
                </tr>
                @endforeach

            </tbody>


        </table>
    </div>



</body>

</html>
