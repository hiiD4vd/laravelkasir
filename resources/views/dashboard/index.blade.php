@extends('layouts.index')

@section('title', 'Dashboard')

@section('content')
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="dashboard-title">
                <span><i class="fas fa-tachometer-alt"></i></span> Dashboard
            </h1>
        </div>


        <!-- Total Statistik -->
        <div class="row">
            <!-- Total Produk -->
            <div class="col-md-4">
                <div class="card shadow border-0"
                    style="background: linear-gradient(135deg, #84DCCF, #A9DBCE); color: white;">
                    <div class="card-body text-center">
                        <i class="fas fa-box fa-3x mb-3"></i>
                        <h5>Total Produk</h5>
                        <p class="h4">{{ $totalProducts }}</p>
                    </div>
                </div>
            </div>
            <!-- Total Transaksi -->
            <div class="col-md-4">
                <div class="card shadow border-0"
                    style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white;">
                    <div class="card-body text-center">
                        <i class="fas fa-receipt fa-3x mb-3"></i>
                        <h5>Total Transaksi</h5>
                        <p class="h4">{{ $totalTransactions }}</p>
                    </div>
                </div>
            </div>
            <!-- Laporan Keuntungan -->
            <div class="col-md-4">
                <div class="card shadow border-0"
                    style="background: linear-gradient(135deg, #F4D03F, #F7DC6F); color: white;">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-3x mb-3"></i>
                        <h5>Laporan Keuntungan</h5>
                        <p class="h4">Rp {{ number_format($totalKeuntungan, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Penjualan Hari Ini -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card shadow border-0"
                    style="background: linear-gradient(135deg, #5D9C59, #A9DBCE); color: white;">
                    <div class="card-body text-center">
                        <h5>Total Penjualan Hari Ini</h5>
                        <p class="h4">Rp {{ number_format($totalPenjualanHariIni, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow border-0"
                    style="background: linear-gradient(135deg, #6495ED, #89CFF0); color: white;">
                    <div class="card-body text-center">
                        <h5>Jumlah Transaksi Hari Ini</h5>
                        <p class="h4">{{ $jumlahTransaksiHariIni }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Penjualan -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h5 class="text-center">Grafik Penjualan Bulanan</h5>
                        <canvas id="penjualanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Produk dengan Stok Rendah -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h5 class="text-center">Produk dengan Stok Rendah</h5>
                        <ul class="list-group">
                            @foreach ($produkStokRendah as $produk)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $produk->name }}
                                    <span class="badge bg-danger">Stok: {{ $produk->stock }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        var ctx = document.getElementById('penjualanChart').getContext('2d');
        var penjualanChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($penjualanBulanan->pluck('month')),
                datasets: [{
                    label: 'Total Penjualan',
                    data: @json($penjualanBulanan->pluck('total')),
                    borderColor: '#1BB39F',
                    pointBackgroundColor: '#A9DBCE',
                    borderWidth: 3,
                    tension: 0.4,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            color: '#2F3A4A'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#2F3A4A'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E9ECEF'
                        },
                        ticks: {
                            color: '#2F3A4A'
                        }
                    }
                }
            }
        });
    </script>
@endsection
