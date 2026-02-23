@extends('layouts.index')

@section('content')
    <style>
        .form-container {
            background-color: #CCE4DE;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }
        .form-container .form-label {
            color: #2F3A4A;
            font-weight: bold;
        }
        .form-container .form-control {
            border: 1px solid #E8ECEF;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
        }
        .form-container .btn-primary {
            background-color: #84DCCF;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .form-container .btn-secondary {
            background-color: #2F3A4A;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .form-container .btn-primary:hover {
            background-color: #6fc4b8;
        }
        .form-container .btn-secondary:hover {
            background-color: #1e2833;
        }
    </style>
    <div class="container">
        <div class="form-container">
            <h1 style="color: #2F3A4A; font-weight: bold; font-size: 24px; margin-bottom: 20px;">Edit Karyawan</h1>
            <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control"
                        value="{{ old('nama', $karyawan->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input type="text" name="jabatan" id="jabatan" class="form-control"
                        value="{{ old('jabatan', $karyawan->jabatan) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                        value="{{ old('email', $karyawan->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label">Telepon</label>
                    <input type="text" name="telepon" id="telepon" class="form-control"
                        value="{{ old('telepon', $karyawan->telepon) }}">
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection