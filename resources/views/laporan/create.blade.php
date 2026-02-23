@extends('layouts.index')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm p-4">
            <h1 class="dashboard-title mb-4">Tambah Laporan Keuangan</h1>

            <form action="{{ route('laporan.keuangan.store') }}" method="POST">
                @csrf
            
                <!-- Pilih Periode -->
                <div class="mb-3">
                    <label for="periode" class="form-label">Periode:</label>
                    <select id="periode" name="periode" class="form-control-custom" required>
                        <option value="mingguan">Mingguan</option>
                        <option value="bulanan">Bulanan</option>
                    </select>
                </div>
            
                <!-- Tanggal Mulai -->
                <div class="mb-3">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai:</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control-custom" required>
                </div>
            
                <!-- Total Pengeluaran -->
                <div class="mb-3">
                    <label for="total_pengeluaran" class="form-label">Total Pengeluaran:</label>
                    <input type="number" id="total_pengeluaran" name="total_pengeluaran" class="form-control-custom" required>
                </div>
            
                <!-- Tombol Submit -->
                <div class="mt-4  d-flex">
                    <button type="submit" class="btn btn-custom me-2">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('laporan.keuangan') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection