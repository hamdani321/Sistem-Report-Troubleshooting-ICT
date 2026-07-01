@extends('admin-views.layout')


@section('content')
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h3>Data Statistik</h3>
            </div>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        Grafik Jumlah Belum Selesai
                        <div style="width: 30rem">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        Grafik Jumlah Pengaduan Per Kategori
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

    @push('script')
        <script>
            const data = {
                labels: [
                    'Red',
                    'Blue',
                    'Yellow'
                ],
                datasets: [{
                    label: 'My First Dataset',
                    data: [300, 50, 100],
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)'
                    ],
                    hoverOffset: 4
                }]
            };

            const ctx = document.getElementById('pieChart');

            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Selesai', 'Belum Selesai'],
                    datasets: [{
                        label: '# of Votes',
                        data: [{{ $dataJumlahSelesai }}, {{ $dataJumlahBelumSelesai }}],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });




            // Data dari backend
            const rawData = @json($dataStatistik);
            // const rawData = [{
            //         tahun: 2025,
            //         bulan: 12,
            //         kategori: "Software",
            //         total: 2
            //     },
            //     {
            //         tahun: 2025,
            //         bulan: 12,
            //         kategori: "Jaringan",
            //         total: 2
            //     },
            //     {
            //         tahun: 2025,
            //         bulan: 10,
            //         kategori: "Software",
            //         total: 2
            //     },
            //     {
            //         tahun: 2024,
            //         bulan: 12,
            //         kategori: "Software",
            //         total: 1
            //     }
            // ];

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
                    labels: labels,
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
                            text: 'Grafik Pengaduan per Bulan Berdasarkan Kategori'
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

            // const barCtx = document.getElementById('barChart');
            // new Chart(barCtx, {
            //     type: 'bar',
            //     data: {
            //         labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
            //         datasets: [{
            //             label: '# of Votes',
            //             data: [12, 19, 3, 5, 2, 3],

            //             backgroundColor: [
            //                 'rgba(255, 99, 132, 0.2)',
            //                 'rgba(255, 159, 64, 0.2)',
            //                 'rgba(255, 205, 86, 0.2)',
            //                 'rgba(75, 192, 192, 0.2)',
            //                 'rgba(54, 162, 235, 0.2)',
            //                 'rgba(153, 102, 255, 0.2)',
            //                 'rgba(201, 203, 207, 0.2)'
            //             ],
            //             borderColor: [
            //                 'rgb(255, 99, 132)',
            //                 'rgb(255, 159, 64)',
            //                 'rgb(255, 205, 86)',
            //                 'rgb(75, 192, 192)',
            //                 'rgb(54, 162, 235)',
            //                 'rgb(153, 102, 255)',
            //                 'rgb(201, 203, 207)'
            //             ],
            //             borderWidth: 1
            //         }]
            //     },
            //     options: {
            //         scales: {
            //             y: {
            //                 beginAtZero: true
            //             }
            //         }
            //     }
            // });
        </script>
    @endpush
@endsection
