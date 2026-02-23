@extends('layouts.index')

@section('content')
    <style>
        /* Tambahan style untuk meningkatkan estetika */
        .discount-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .discount-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 12px 24px rgba(0, 0, 0, 0.15);
        }

        .discount-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .discount-table thead {
            background-color: #F4F5F7;
            color: #2F3A4A;
            font-weight: 600;
        }

        .discount-table th,
        .discount-table td {
            padding: 12px;
            text-align: left;
        }

        .discount-table tbody tr {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .discount-table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
        }

        /* Tombol dengan efek hover yang lebih halus */
        .btn-custom {
            background: linear-gradient(135deg, #84DCCF, #1BB39F);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            background: linear-gradient(135deg, #1BB39F, #22D5B9);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* Warna tombol yang konsisten */
        .btn-warning {
            background: #FFD700;
            color: #2F3A4A;
        }

        .btn-danger {
            background: #FF6347;
            color: white;
        }

        .btn-success {
            background: #32CD32;
            color: white;
        }

        /* Spacing antar elemen */
        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .mt-5 {
            margin-top: 3rem;
        }

        /* Animasi untuk kartu dan tabel */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .discount-card,
        .discount-table tbody tr {
            animation: fadeIn 0.5s ease-out;
        }

        /* Efek hover untuk tombol aksi */
        .btn-warning:hover,
        .btn-danger:hover,
        .btn-success:hover {
            transform: scale(1.05);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
    </style>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Header dengan Judul dan Tombol Tambah Diskon -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="dashboard-title">Discount List</h1>
            <a href="{{ route('discount.create') }}" class="btn btn-custom">
                <i class="fas fa-plus"></i> Add New Discount
            </a>
        </div>

        <!-- Kartu untuk Diskon Aktif -->
        <div class="discount-card">
            <h2 class="text-success mb-4">Active Discounts</h2>
            <table class="discount-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Discount Theme</th>
                        <th>Percentage</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($diskonAktif as $index => $diskon)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $diskon->tema_diskon }}</td>
                            <td>{{ $diskon->persentase }}%</td>
                            <td>{{ $diskon->mulai }}</td>
                            <td>{{ $diskon->berakhir }}</td>
                            <td>
                                <a href="{{ route('discount.edit', $diskon->tema_diskon) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('discount.destroy', $diskon->tema_diskon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No active discounts available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Kartu untuk Diskon Terhapus -->
        <div class="discount-card mt-5">
            <h2 class="text-danger mb-4">Deleted Discounts</h2>
            <table class="discount-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Discount Theme</th>
                        <th>Percentage</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($diskonTerhapus as $index => $diskon)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $diskon->tema_diskon }}</td>
                            <td>{{ $diskon->persentase }}%</td>
                            <td>{{ $diskon->mulai }}</td>
                            <td>{{ $diskon->berakhir }}</td>
                            <td>
                                <form action="{{ route('discount.restore', $diskon->tema_diskon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-undo"></i> Restore
                                    </button>
                                </form>
                                <form action="{{ route('discount.forceDelete', $diskon->tema_diskon) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete permanently?')">
                                        <i class="fas fa-trash-alt"></i> Delete Permanently
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No deleted discounts available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection