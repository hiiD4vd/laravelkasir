@extends('layouts.index')
@section('content')
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="dashboard-title">
                Daftar Produk
            </h1>
        </div>

        <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-custom">Create New Product</a>
            <a href="{{ route('products.deleted') }}" class="btn btn-secondary btn-custom">Lihat Produk Terhapus</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Filter Form -->
        <form method="GET" action="{{ route('products.index') }}" class="card p-4 shadow mb-4">
            <div class="row">
                <!-- Input Pencarian -->
                <div class="col-md-3 mb-3">
                    <label for="search" class="form-label">Cari Produk</label>
                    <input type="text" name="search" id="search" class="form-control form-control-custom"
                        placeholder="Cari produk..." value="{{ request('search') }}">
                </div>

                <!-- Filter Kategori -->
                <div class="col-md-3 mb-3">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id" class="form-select form-control-custom">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ isset($filters['category_id']) && $filters['category_id'] == $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Harga -->
                <div class="col-md-3 mb-3">
                    <label for="min_price" class="form-label">Harga Minimum</label>
                    <input type="number" name="min_price" id="min_price" class="form-control form-control-custom"
                        value="{{ $filters['min_price'] ?? '' }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="max_price" class="form-label">Harga Maksimum</label>
                    <input type="number" name="max_price" id="max_price" class="form-control form-control-custom"
                        value="{{ $filters['max_price'] ?? '' }}">
                </div>
            </div>

            <!-- Tombol Filter -->
            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary btn-custom me-2">Filter</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-custom">Reset</a>
            </div>
        </form>

        <!-- Tabel Produk -->
        <table class="table table-hover table-custom">
            <thead class="table-light">
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Stock</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            @if ($product->photo)
                                <img src="{{ asset('storage/' . $product->photo) }}" alt="Product Photo" width="100"
                                    class="rounded shadow-sm">
                            @else
                                <span>No Image</span>
                            @endif
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->category->nama ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
