@extends('layouts.index')

@section('content')
    <style>
        /* Style untuk form */
        .form-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-container h1 {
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

        .form-control-custom {
            border: 1px solid #A9DBCE;
            border-radius: 12px;
            padding: 10px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control-custom:focus {
            border-color: #1BB39F;
            box-shadow: 0px 0px 8px rgba(27, 179, 159, 0.3);
        }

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

        .education-section {
            margin-top: 1.5rem;
        }

        .education-section .row {
            margin-bottom: 1rem;
        }

        .education-section .btn-add {
            background: #F4F5F7;
            border: 1px dashed #A9DBCE;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 14px;
            color: #2F3A4A;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
        }

        .education-section .btn-add:hover {
            background: #E8ECEF;
        }
    </style>

    <div class="container">
        <div class="form-container">
            <h1>Edit Diskon</h1>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('discount.update', $diskon->tema_diskon) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Tema Diskon -->
                <div class="mb-3">
                    <label for="tema_diskon" class="form-label">Tema Diskon:</label>
                    <input type="text" id="tema_diskon" name="tema_diskon" class="form-control-custom"
                        value="{{ old('tema_diskon', $diskon->tema_diskon) }}" required>
                    @error('tema_diskon')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Persentase Diskon -->
                <div class="mb-3">
                    <label for="persentase" class="form-label">Total Diskon (%):</label>
                    <input type="number" id="persentase" name="persentase" class="form-control-custom"
                        value="{{ old('persentase', $diskon->persentase) }}" min="1" max="100" required>
                    @error('persentase')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Waktu Mulai -->
                <div class="mb-3">
                    <label for="mulai" class="form-label">Waktu Mulai:</label>
                    <input type="datetime-local" id="mulai" name="mulai" class="form-control-custom"
                        value="{{ old('mulai', $diskon->mulai ? \Carbon\Carbon::parse($diskon->mulai)->format('Y-m-d\TH:i') : '') }}"
                        required>
                    @error('mulai')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Waktu Selesai -->
                <div class="mb-3">
                    <label for="berakhir" class="form-label">Waktu Selesai:</label>
                    <input type="datetime-local" id="berakhir" name="berakhir" class="form-control-custom"
                        value="{{ old('berakhir', $diskon->berakhir ? \Carbon\Carbon::parse($diskon->berakhir)->format('Y-m-d\TH:i') : '') }}"
                        required>
                    @error('berakhir')
                        <div class="alert alert-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <div class="mt-4 d-flex gap-3">
                    <button type="button" class="btn btn-secondary">Cancel</button>
                    <button type="submit" class="btn btn-custom">
                        <i class="fas fa-save"></i> Update Diskon
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection