@extends('layouts.index')

@section('title', 'Laporan Keuntungan')

@section('content')
    <style>
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }
        h2 {
            color: #2F3A4A;
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            background-color: #84DCCF;
            color: white;
            font-weight: bold;
            padding: 12px;
            text-align: left;
        }
        .table td {
            padding: 12px;
            border-bottom: 1px solid #E8ECEF;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8f9fa;
        }
        .btn-primary {
            background-color: #84DCCF;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }
        .btn-primary:hover {
            background-color: #6fc4b8;
        }
    </style>
    <div class="container mt-4">
        <h2>Laporan Keuntungan Produk</h2>
        
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Keuntungan per Produk</th>
                    <th>Total Keuntungan</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($profitReport as $index => $report)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $report['name'] }}</td>
                    <td>Rp {{ number_format($report['harga_beli'], 2, ',', '.') }}</td>
                    <td>Rp {{ number_format($report['harga_jual'], 2, ',', '.') }}</td>
                    <td>Rp {{ number_format($report['profit'], 2, ',', '.') }}</td>
                    <td>Rp {{ number_format($report['total_profit'], 2, ',', '.') }}</td>
                    <td>{{ $report['stock'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <a href="{{ route('transaction.index') }}" class="btn btn-primary">Kembali ke Transaksi</a>
        </div>
    </div>
@endsection