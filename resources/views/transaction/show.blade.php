@extends('layouts.index')

@section('content')
    <style>
        .card {
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .card-header {
            background-color: #84DCCF;
            color: #2F3A4A;
            font-weight: bold;
            padding: 15px;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            padding: 20px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .table thead {
            background-color: #CCE4DE;
            color: #2F3A4A;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: center;
        }

        .table tbody tr {
            background-color: white;
            transition: background-color 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #F4F5F7;
        }

        h2 {
            color: #2F3A4A;
            font-weight: bold;
            margin-bottom: 20px;
        }

        p {
            color: #2F3A4A;
            margin-bottom: 10px;
        }

        strong {
            color: #1F3A3D;
        }
    </style>

    <div class="container">
        <h2>Detail Transaksi</h2>

        {{-- Informasi Transaksi Utama --}}
        <div class="card mt-4">
            <div class="card-header">
                <h5>Informasi Transaksi</h5>
            </div>
            <div class="card-body">
                <p><strong>ID Transaksi:</strong> {{ $transaction->id }}</p>
                <p><strong>Tanggal:</strong> {{ $transaction->transaction_date }}</p>
                <p><strong>Total:</strong> Rp{{ number_format($transaction->total, 0, ',', '.') }}</p>
                <p><strong>Kasir:</strong> {{ $transaction->user ? $transaction->user->name : 'Umum' }}</p>
                <p><strong>Diskon:</strong> {{ $transaction->tema_diskon ?? 'Tidak Ada' }}</p>
            </div>
        </div>

        {{-- Tabel Detail Barang --}}
        <div class="card mt-4">
            <div class="card-header">
                <h5>Detail Barang</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Nama Barang</th>
                            <th>Kuantitas</th>
                            <th>Harga Satuan</th>
                            <th>Total sebelum Diskon</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->details as $detail)
                            <tr>
                                <td>
                                    @if ($detail->product->photo)
                                        <img src="{{ asset('storage/' . $detail->product->photo) }}" alt="Product Photo"
                                            width="100" class="rounded shadow-sm">
                                    @else
                                        <span>No Image</span>
                                    @endif
                                </td>
                                <td>{{ $detail->product->name }}</td>
                                <td>{{ $detail->quantity }}</td>
                                <td>Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
