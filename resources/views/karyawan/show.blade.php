@extends('layouts.index')

@section('content')
    <style>
        .detail-container {
            background-color: #CCE4DE;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }
        .detail-container h1 {
            color: #2F3A4A;
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .detail-container .btn-secondary {
            background-color: #84DCCF;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .detail-container .btn-secondary:hover {
            background-color: #6fc4b8;
        }
        .detail-container .table {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .detail-container .table th {
            background-color: #84DCCF;
            color: white;
            font-weight: bold;
            padding: 12px;
        }
        .detail-container .table td {
            padding: 12px;
        }
        .detail-container .btn-success {
            background-color: #84DCCF;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .detail-container .btn-success:hover {
            background-color: #6fc4b8;
        }
        .text-success {
            color: #28a745 !important;
        }
        .text-danger {
            color: #dc3545 !important;
        }
    </style>
    <div class="container">
        <div class="detail-container">
            <h1>Detail Karyawan</h1>
            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary mb-3">Kembali</a>
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $karyawan->nama }}</td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td>{{ $karyawan->jabatan }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $karyawan->email }}</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>{{ $karyawan->telepon }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($karyawan->trashed())
                            <span class="text-danger">Dihapus</span>
                        @else
                            <span class="text-success">Aktif</span>
                        @endif
                    </td>
                </tr>
            </table>

            @if ($karyawan->trashed())
                <form action="{{ route('karyawan.restore', $karyawan->id) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-success">Pulihkan</button>
                </form>
            @endif
        </div>
    </div>
@endsection