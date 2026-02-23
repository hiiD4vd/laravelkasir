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
        .form-container .form-control:focus {
            border-color: #84DCCF;
            box-shadow: 0 0 5px rgba(132, 220, 207, 0.5);
        }
        .form-container .btn-success {
            background-color: #84DCCF;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .form-container .btn-success:hover {
            background-color: #6fc4b8;
        }
    </style>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3" style="padding: 10px; border-bottom: 2px solid #CCE4DE;">
            <h1 class="h3" style="color: #2F3A4A; font-weight: bold; font-size: 24px; margin: 0;">Tambah Karyawan</h1>
        </div>

        <div class="form-container">
            <form action="{{ route('karyawan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="mb-3">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <input type="text" class="form-control" id="jabatan" name="jabatan" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label">Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon">
                </div>
                <div class="mb-3">
                    <label for="foto" class="form-label">Foto</label>
                    <input type="file" class="form-control" id="foto" name="foto">
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
            </form>
        </div>
    </div>
@endsection