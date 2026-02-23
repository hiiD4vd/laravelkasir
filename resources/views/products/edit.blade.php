@extends('layouts.index')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg border-0" style="border-radius: 12px;">
            <div class="card-header text-center"
                style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h2>Edit Produk</h2>
            </div>
            <div class="card-body">
                <!-- Success Message -->
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <!-- Form -->
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Foto Produk -->
                    <div class="mb-4">
                        <label for="photo" class="form-label">Foto Produk:</label>
                        <div class="text-center">
                            @if ($product->photo)
                                <img src="{{ asset('storage/' . $product->photo) }}" alt="Product Photo" width="150"
                                    class="mb-3 rounded shadow-sm">
                            @else
                                <p class="text-muted">Belum ada foto</p>
                            @endif
                        </div>
                        <input type="file" id="photo" name="photo" class="form-control">
                        @error('photo')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama Produk -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk:</label>
                        <input type="text" id="name" name="name" class="form-control"
                            value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stok -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stok:</label>
                        <input type="number" id="stock" name="stock" class="form-control"
                            value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga -->
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga:</label>
                        <input type="number" id="price" name="price" class="form-control"
                            value="{{ old('price', $product->price) }}" required>
                        @error('price')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga Beli dan Harga Jual -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga_beli" class="form-label">Harga Beli:</label>
                            <input type="number" step="0.01" id="harga_beli" name="harga_beli" class="form-control"
                                value="{{ old('harga_beli', $product->harga_beli) }}" required>
                            @error('harga_beli')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="harga_jual" class="form-label">Harga Jual:</label>
                            <input type="number" step="0.01" id="harga_jual" name="harga_jual" class="form-control"
                                value="{{ old('harga_jual', $product->harga_jual) }}" required>
                            @error('harga_jual')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori:</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-center gap-3">
                        <button type="submit" class="btn btn-primary btn-custom">Update Produk</button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-custom">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
