@extends('layouts.index')

@section('content')
    <div class="container mt-5">
        <div class="card shadow-lg border-0" style="border-radius: 12px;">
            <div class="card-header text-center"
                style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <h2>Produk yang Terhapus</h2>
            </div>
            <div class="card-body">
                <!-- Pesan Sukses -->
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Tabel Produk yang Terhapus -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Kategori</th>
                                <th>Pemasok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($deletedProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->stock }}</td>
                                    <td>Rp {{ number_format($product->price, 2, ',', '.') }}</td>
                                    <td>{{ $product->category->nama ?? 'N/A' }}</td>
                                    <td>{{ $product->supplier->nama ?? 'N/A' }}</td>
                                    <td>
                                        <form action="{{ route('products.restore', $product->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Pulihkan</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada produk yang terhapus.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Kembali -->
                <div class="text-center mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary btn-custom">Kembali ke Daftar Produk</a>
                </div>
            </div>
        </div>
    </div>
@endsection
