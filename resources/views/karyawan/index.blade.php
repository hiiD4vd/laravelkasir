@extends('layouts.index')

@section('content')
    <style>
        img.rounded-circle {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }
    </style>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3" style="padding: 10px; border-bottom: 2px solid #CCE4DE;">
            <h1 class="h3" style="color: #2F3A4A; font-weight: bold; font-size: 24px; margin: 0;">Daftar Karyawan</h1>
            <a href="{{ route('karyawan.create') }}" class="btn btn-primary" style="background-color: #84DCCF; border: none; color: white; padding: 10px 20px; border-radius: 20px; font-size: 14px; font-weight: bold;">
                Tambah Karyawan
            </a>
        </div>
        

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card mb-4"
            style="background-color: #CCE4DE; border-radius: 12px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
            <div class="card-header d-flex justify-content-between align-items-center"
                style="background-color: #84DCCF; color: #2F3A4A; padding: 10px 15px;">
                <span style="font-weight: bold;">Filter & Sort</span>
                <form class="d-flex align-items-center" method="GET" action="{{ route('karyawan.index') }}">
                    <div class="input-group" style="border-radius: 20px; overflow: hidden;">
                        <input type="text" name="search" class="form-control"
                            style="border: 1px solid #E8ECEF; padding: 10px;" placeholder="Cari nama..."
                            value="{{ request()->search }}">
                        <button class="btn btn-primary" type="submit"
                            style="background-color: #2F3A4A; color: white; border: none; padding: 8px 15px;">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>

                    @if (request()->search)
                        <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm ms-2"
                            style="border: 1px solid #E8ECEF; color: #2F3A4A; padding: 8px 12px; border-radius: 20px;">Reset
                            Pencarian</a>
                    @endif
                </form>
            </div>
        </div>




        <table class="table table-hover align-middle" style="box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);">
            <thead class="table-light" style="background-color: #CCE4DE; color: #2F3A4A;">
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($karyawans as $karyawan)
                    <tr style="background-color: white;">
                        <td>
                            @if ($karyawan->foto)
                                <img src="{{ asset('storage/' . $karyawan->foto) }}" alt="Foto" width="40"
                                    class="rounded-circle">
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>{{ $karyawan->nama }}</td>
                        <td>{{ $karyawan->jabatan }}</td>
                        <td>{{ $karyawan->email }}</td>
                        <td>{{ $karyawan->telepon }}</td>
                        <td>
                            <span class="badge {{ $karyawan->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($karyawan->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('karyawan.show', $karyawan->id) }}" class="btn btn-info btn-sm"
                                style="color: white;">Lihat</a>
                            <a href="{{ route('karyawan.edit', $karyawan->id) }}" class="btn btn-warning btn-sm"
                                style="color: white;">Edit</a>
                            <form action="{{ route('karyawan.destroy', $karyawan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="color: white;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <h2 class="my-4" style="color: #2F3A4A;">Karyawan Nonaktif</h2>
        <div class="table-responsive"
            style="box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); border-radius: 12px; overflow: hidden;">
            <table class="table table-striped">
                <thead class="table-light" style="background-color: #CCE4DE; color: #2F3A4A;">
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($deletedKaryawans as $karyawan)
                        <tr style="background-color: white; transition: background-color 0.3s;">
                            <td>
                                @if ($karyawan->foto)
                                    <img src="{{ asset('storage/' . $karyawan->foto) }}" alt="Foto"
                                        class="rounded-circle" width="40">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                            <td>{{ $karyawan->nama }}</td>
                            <td>{{ $karyawan->jabatan }}</td>
                            <td>{{ $karyawan->email }}</td>
                            <td>{{ $karyawan->telepon }}</td>
                            <td>
                                <form action="{{ route('karyawan.restore', $karyawan->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm"
                                        style="background-color: #84DCCF; border: none; color: white; border-radius: 20px; padding: 6px 12px;">
                                        Pulihkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection
