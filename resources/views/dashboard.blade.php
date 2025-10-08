@extends('layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Pengguna</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $totalUsers }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Kategori</div>
                            <div class="h5 mb-0 font-weight-bold">{{ $totalCategorys }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Produk Tersedia</div>
                          <div class="h5 mb-0 font-weight-bold">{{ $totalProducts }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Pesanan Baru</div>
                            <div class="h5 mb-0 font-weight-bold">42</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="row g-4">
        <div class="col-xl-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Penjualan Bulanan</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Pelanggan</th>
                                    <th>Status</th>
                                </tr>
                            </thead> 
                            <tbody>
                                <tr>
                                    <td>#001</td>
                                    <td>Adi Saputra</td>
                                    <td><span class="badge bg-success">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td>#002</td>
                                    <td>Budi Wijaya</td>
                                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>#003</td>
                                    <td>Citra Dewi</td>
                                    <td><span class="badge bg-danger">Dibatalkan</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> --->
    <div class="row g-4">
    {{-- Div chart Produk per kategori --}}
    <div class="col-xl-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Produk per Kategori</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="productChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const categoryLabels = @json($categorylabels);
    const categoryData = @json($categorydata);

    console.log(categoryLabels, categoryData);

    @push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Code untuk chart produk per kategori
    const categoryLabels = @json($categorylabels);
    const categoryData   = @json($categorydata);

    console.log(categoryLabels, categoryData); // debug cek data

    const ctx2 = document.getElementById('productChart');
    if (ctx2) {
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: categoryLabels,
                datasets: [{
                    label: 'Jumlah Produk per Kategori',
                    data: categoryData,
                    backgroundColor: [
                        '#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision:0 } // biar angka integer
                    }
                }
            }
        });
    }
    // Akhir kode chart produk per kategori
</script>
@endpush

// document.addEventListener('DOMContentLoaded', function () {
//     // Area Chart
//     var ctx = document.getElementById("myAreaChart");
//     var myAreaChart = new Chart(ctx, {
//         type: 'line',
//         data: {
//             labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul"],
//             datasets: [{
//                 label: "Penjualan",
//                 lineTension: 0.3,
//                 backgroundColor: "rgba(78, 115, 223, 0.05)",
//                 borderColor: "rgba(78, 115, 223, 1)",
//                 pointRadius: 3,
//                 pointBackgroundColor: "rgba(78, 115, 223, 1)",
//                 pointBorderColor: "rgba(78, 115, 223, 1)",
//                 pointHoverRadius: 3,
//                 pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
//                 pointHoverBorderColor: "rgba(78, 115, 223, 1)",
//                 pointHitRadius: 10,
//                 pointBorderWidth: 2,
//                 data: [15000, 18000, 12000, 25000, 30000, 28000, 35000],
//             }],
//         },
//         options: {
//             maintainAspectRatio: false,
//             tooltips: {
//                 mode: 'index',
//                 intersect: false,
//             },
//             hover: {
//                 mode: 'nearest',
//                 intersect: true
//             },
//             scales: {
//                 x: {
//                     grid: {
//                         display: false
//                     }
//                 },
//                 y: {
//                     beginAtZero: true,
//                     ticks: {
//                         callback: function(value, index, values) {
//                             return 'Rp ' + value.toLocaleString();
//                         }
//                     }
//                 }
//             }
//         }
//     });
// });
</script>
@endpush