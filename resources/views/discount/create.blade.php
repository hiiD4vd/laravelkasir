@extends('layouts.index')

@section('content')
    <style>
        /* Style untuk form */
        .form-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-top: 2rem;
        }

        .form-container h2 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(90deg, #84DCCF, #1BB39F);
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #2F3A4A;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid #A9DBCE;
            border-radius: 12px;
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #1BB39F;
            box-shadow: 0px 0px 8px rgba(27, 179, 159, 0.3);
        }

        /* Tombol dengan efek hover yang lebih halus */
        .btn-success {
            background: linear-gradient(135deg, #84DCCF, #1BB39F);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #1BB39F, #22D5B9);
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #5a6268;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
    </style>

    <div class="container mt-4">
        <div class="form-container">
            <h2>Tambah Diskon Baru</h2>
            <form action="{{ route('discount.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="tema_diskon" class="form-label">Tema Diskon</label>
                    <input type="text" name="tema_diskon" id="tema_diskon" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="persentase" class="form-label">Persentase Diskon</label>
                    <input type="number" name="persentase" id="persentase" class="form-control" min="1" max="100" required>
                </div>
                <div class="mb-3">
                    <label for="mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="mulai" id="mulai" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="berakhir" class="form-label">Tanggal Berakhir</label>
                    <input type="date" name="berakhir" id="berakhir" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('discount.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection