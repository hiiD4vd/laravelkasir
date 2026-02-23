@extends('layouts.index')

@section('content')
    <div class="container">
        <h1 class="dashboard-title mb-4">Daftar Laporan Keuangan</h1>
        <a href="{{ route('laporan.create') }}" class="btn-custom mb-3">
            <i class="fas fa-plus"></i> Tambah Laporan
        </a>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Laporan yang masih aktif -->
        <div class="card mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white;">
                <h3 class="mb-0">Laporan</h3>
            </div>
            <div class="card-body"> 
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Total Pendapatan</th>
                            <th>Total Pengeluaran</th>
                            <th>Laba Bersih</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Akhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporanAktif as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>Rp {{ number_format($item->total_pendapatan, 2) }}</td>
                                <td>Rp {{ number_format($item->total_pengeluaran, 2) }}</td>
                                <td>Rp {{ number_format($item->laba_bersih, 2) }}</td>
                                <td>{{ $item->tanggal_mulai }}</td>
                                <td>{{ $item->tanggal_akhir }}</td>
                                <td>
                                    <form action="{{ route('laporan-keuangan.destroy', $item->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Laporan yang sudah dihapus -->
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #84DCCF, #1BB39F); color: white;">
                <h4 class="mb-0">Laporan Dihapus (Soft Deleted)</h4>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Total Pendapatan</th>
                            <th>Total Pengeluaran</th>
                            <th>Laba Bersih</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Akhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laporanDihapus as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>Rp {{ number_format($item->total_pendapatan, 2) }}</td>
                                <td>Rp {{ number_format($item->total_pengeluaran, 2) }}</td>
                                <td>Rp {{ number_format($item->laba_bersih, 2) }}</td>
                                <td>{{ $item->tanggal_mulai }}</td>
                                <td>{{ $item->tanggal_akhir }}</td>
                                <td>
                                    <form action="{{ route('laporan-keuangan.restore', $item->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Kembalikan</button>
                                    </form>
                                    <form action="{{ route('laporan-keuangan.destroy', $item->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini secara permanen?')">Hapus
                                            Permanen</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
