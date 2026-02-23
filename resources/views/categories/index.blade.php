@extends('layouts.index')

@section('content')
    <style>
        
        body {
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(90deg, #84DCCF, #1BB39F);
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 1.5rem;
        }

        .category-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .category-card .card-header {
            background: linear-gradient(135deg, #84DCCF, #1BB39F);
            color: white;
            font-weight: 600;
            padding: 1.5rem;
            border-radius: 16px 16px 0 0;
        }

        .category-card .card-body {
            padding: 1.5rem;
        }

        .category-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .category-table thead {
            background-color: #F4F5F7;
            color: #2F3A4A;
            font-weight: 600;
        }

        .category-table th,
        .category-table td {
            padding: 12px;
            text-align: left;
        }

        .category-table tbody tr {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .category-table tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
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

        /* Tombol aksi kecil dengan ikon */
        .btn-sm {
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 8px;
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
        
    </style>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="dashboard-title">Category List</h1>
            <a href="{{ route('categories.create') }}" class="btn btn-custom">
                <i class="fas fa-plus"></i> Add Category
            </a>
        </div>

        <div class="category-card">
            <div class="card-header">
                <h2 class="mb-0">Active Categories</h2>
            </div>
            <div class="card-body">
                <table class="category-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            @if (!$category->trashed())
                                <tr>
                                    <td>{{ $category->nama }}</td>
                                    <td>
                                        {{-- <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a> --}}
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="2" class="text-center">No active categories available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="category-card mt-5">
            <div class="card-header">
                <h2 class="mb-0">Deleted Categories</h2>
            </div>
            <div class="card-body">
                <table class="category-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Deleted At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            @if ($category->trashed())
                                <tr>
                                    <td>{{ $category->nama }}</td>
                                    <td>{{ $category->deleted_at->format('d-m-Y H:i:s') }}</td>
                                    <td>
                                        <a href="{{ route('categories.restore', $category->id) }}" class="btn btn-success btn-sm">
                                            <i class="fas fa-undo"></i> Restore
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No deleted categories available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
@endsection