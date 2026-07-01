@extends('admin-views.layout')

@section('content')
    <div class="row">

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="text-white">Total Pengaduan</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <td>Software</td>
                            <td>{{ $jumlahPengaduanSoftware }}</td>
                        </tr>
                        <tr>
                            <td>Jaringan</td>
                            <td>{{ $jumlahPengaduanJaringan }}</td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td>{{ $jumlahPengaduanJaringan + $jumlahPengaduanSoftware }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-warning">
                    <h3 class="text-white">Total Belum Selesai</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <td>Software</td>
                            <td>{{ $jumlahSoftwareBelumSelesai }}</td>
                        </tr>
                        <tr>
                            <td>Jaringan</td>
                            <td>{{ $jumlahJaringanBelumSelesai }}</td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td>{{ $jumlahJaringanBelumSelesai + $jumlahSoftwareBelumSelesai }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="text-white">Total Terselesaikan</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <td>Software</td>
                            <td>{{ $jumlahSoftwareSelesai }}</td>
                        </tr>
                        <tr>
                            <td>Jaringan</td>
                            <td>{{ $jumlahJaringanSelesai }}</td>
                        </tr>
                        <tr>
                            <td>Total</td>
                            <td>{{ $jumlahJaringanSelesai + $jumlahSoftwareSelesai }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>




    </div>

    <div class="row ">
        <div class="card">
            <div class="card-header">
                <h3>Data Statistik</h3>
            </div>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        Jumlah Pengaduan Berdasarkan Status
                        <div style="width: 25rem">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        Grafik Jumlah Pengaduan Per Kategori
                        <div class="row">
                            <div class="col-md-9">

                            </div>
                            <div class="col-md-3">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Tahun
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item"
                                                href="{{ url('/admin/dashboard/tahun/2025') }}">2025</a></li>

                                        <li><a class="dropdown-item"
                                                href="{{ url('/admin/dashboard/tahun/2026') }}">2026</a></li>

                                        <li><a class="dropdown-item"
                                                href="{{ url('/admin/dashboard/tahun/2027') }}">2027</a></li>

                                        <li><a class="dropdown-item"
                                                href="{{ url('/admin/dashboard/tahun/2028') }}">2028</a></li>

                                        <li><a class="dropdown-item"
                                                href="{{ url('/admin/dashboard/tahun/2029') }}">2029</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ url('/admin/dashboard/tahun/2030') }}">2030</a></li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>


                </div>

                {{-- <div class="row mt-5">
                    Grafik Jumlah Pengaduan Per Kategori
                    <div class="w-50 h-75">
                        <canvas id="barChart"></canvas>
                    </div>
                </div> --}}
            </div>
        </div>
    </div>


    <div class="row mb-3">
        <div class="card">
            <div class="card-header">
                <h3>Data Trend Jaringan dan Software</h3>
            </div>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        Trending Pengaduan Jaringan dan Software
                        <div style="width: 25rem">
                            <canvas id="pieChartTrend"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="card">
            <div class="card-header">
                <h4>List Teknisi Yang Sering Melakukan Pekerjaan</h4>

            </div>

            <div class="card-body">

                <table class="table table-striped table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Teknisi</th>
                            <th>Software</th>
                            <th>Jaringan</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $nomor = 1;
                        @endphp
                        @foreach ($pengaduanPerTeknisi as $teknisi)
                            <tr>
                                <td>{{ $nomor++ }}</td>
                                <td>{{ $teknisi->username }}</td>
                                <td>{{ $teknisi->pengaduan->where('kategori', 'Software')->count() }}</td>
                                <td>{{ $teknisi->pengaduan->where('kategori', 'Jaringan')->count() }}</td>
                                <td>{{ $teknisi->pengaduan->count() }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>





    @push('script')
        <script>
            const pengaduanData = @json($dataSelesaiBerdasarkanKategori);
            // console.log(data);

            const labelnya = [];
            const values = [];

            Object.entries(pengaduanData).forEach(([kategori, statuses]) => {
                Object.entries(statuses).forEach(([status, items]) => {
                    labelnya.push(`${kategori} - ${status}`);
                    values.push(items.length);
                });
            });

            const ctx = document.getElementById('pieChart');

            new Chart(ctx, {
                type: 'pie',
                data: {
                    // labels: labelnya,
                    labels: ['Belum Selesai', "Selesai"],
                    datasets: [{
                        // data: values,

                        data: [{{ $dataJumlahBelumSelesai }}, {{ $dataJumlahSelesai }}],
                        borderWidth: 1,
                        backgroundColor: [
                            '#e2e60adc',
                            '#0bd720',

                        ],
                    }],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const value = context.parsed;
                                    const percent = ((value / total) * 100).toFixed(1);
                                    return `${context.label}: ${value} (${percent}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Data dari backend
            const rawData = @json($dataStatistik);
            console.log(rawData);

            const bulan = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
            ]


            // Helper nama bulan
            const bulanMap = {
                1: 'Jan',
                2: 'Feb',
                3: 'Mar',
                4: 'Apr',
                5: 'Mei',
                6: 'Jun',
                7: 'Jul',
                8: 'Agu',
                9: 'Sep',
                10: 'Okt',
                11: 'Nov',
                12: 'Des'
            };

            // Ambil label unik (bulan-tahun)

            const labels = [...new Set(
                rawData.map(d => `${bulanMap[d.bulan]} ${d.tahun}`)
            )];

            // Inisialisasi data kategori
            const softwareData = [];
            const jaringanData = [];

            labels.forEach(label => {
                const [bulanNama, tahun] = label.split(' ');

                const software = rawData.find(
                    d => `${bulanMap[d.bulan]} ${d.tahun}` === label && d.kategori === 'Software'
                );
                const jaringan = rawData.find(
                    d => `${bulanMap[d.bulan]} ${d.tahun}` === label && d.kategori === 'Jaringan'
                );

                softwareData.push(software ? software.total : 0);
                jaringanData.push(jaringan ? jaringan.total : 0);
            });

            // Chart.js
            const barCtx = document.getElementById('barChart').getContext('2d');
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: bulan,
                    datasets: [{
                            label: 'Software',
                            data: softwareData,
                            backgroundColor: '#4e73df'
                        },
                        {
                            label: 'Jaringan',
                            data: jaringanData,
                            backgroundColor: '#1cc88a'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Grafik Pengaduan per Tahun Berdasarkan Kategori'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });


            const trendCrx = document.getElementById('pieChartTrend').getContext('2d');


            new Chart(trendCrx, {
                type: 'pie',
                data: {
                    labels: ["Software", "Jaringan"],
                    datasets: [{
                        data: [{{ $jumlahPengaduanSoftware }}, {{ $jumlahPengaduanJaringan }}],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const value = context.parsed;
                                    const percent = ((value / total) * 100).toFixed(1);
                                    return `${context.label}: ${value} (${percent}%)`;
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection
