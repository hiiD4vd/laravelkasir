@extends('layouts.index')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg border-0" style="border-radius: 12px;">
            <div class="card-header text-center bg-gradient" style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h2>Create New Product</h2>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- Photo -->
                        <div class="col-md-6 mb-4">
                            <label for="photo" class="form-label">Product Photo</label>
                            <input type="file" class="form-control form-control-custom" id="photo" name="photo">
                        </div>
                        <!-- Product Name -->
                        <div class="col-md-6 mb-4">
                            <label for="name" class="form-label">Product Name</label>
                            <input type="text" class="form-control form-control-custom" id="name" name="name" required placeholder="Enter product name">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Stock -->
                        <div class="col-md-6 mb-4">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control form-control-custom" id="stock" name="stock" required placeholder="Enter stock quantity">
                        </div>
                        <!-- Price -->
                        <div class="col-md-6 mb-4">
                            <label for="price" class="form-label">Price</label>
                            <input type="number" class="form-control form-control-custom" id="price" name="price" required placeholder="Enter price">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Harga Beli -->
                        <div class="col-md-6 mb-4">
                            <label for="harga_beli" class="form-label">Harga Beli</label>
                            <input type="number" step="0.01" class="form-control form-control-custom" id="harga_beli" name="harga_beli" required placeholder="Enter purchase price">
                        </div>
                        <!-- Harga Jual -->
                        <div class="col-md-6 mb-4">
                            <label for="harga_jual" class="form-label">Harga Jual</label>
                            <input type="number" step="0.01" class="form-control form-control-custom" id="harga_jual" name="harga_jual" required placeholder="Enter selling price">
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-control form-control-custom" id="category_id" name="category_id" required>
                                <option value="" disabled selected>Select category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <div class="d-flex justify-content-center gap-3">
                            <button type="submit" class="btn btn-primary btn-custom">Save</button>
                            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-custom">Cancel</a>
                        </div>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
@endsection
