@extends('layouts.index')

@section('content')
    <div class="container mt-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="dashboard-title">Transaction List</h2>
            <a href="{{ route('transaction.create') }}" class="btn btn-custom">Create Transaction</a>
        </div>

        <!-- Tabel Transactions -->
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Total</th>
                        <th>Transaction Date</th>
                        <th>Discount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $transaction)
                        <tr>
                            <td>Rp {{ number_format($transaction->total, 2, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}</td>
                            <td>{{ $transaction->tema_diskon ?? 'No Discount' }}</td>
                            <td>
                                <a href="{{ route('transaction.show', $transaction->id) }}" class="btn btn-info btn-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
