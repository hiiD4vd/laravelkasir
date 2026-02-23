@extends('layouts.index')

@section('content')
<div class="container py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <!-- Form Transaksi -->
            <div class="col-md-7">
                <div class="card border-0 shadow-lg rounded-4"
                    style="background: linear-gradient(135deg, #ECF7F4, #F4F5F7); backdrop-filter: blur(8px);">
                    <div class="card-header"
                        style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                        <h3 class="text-center fw-bold mb-0">Detail Transaksi</h3>
                        <p class="text-muted text-center">Lengkapi informasi pembelian Anda</p>
                    </div>
                    <div class="card-body px-5">
                        <form action="{{ route('transaction.store') }}" method="POST" id="transactionForm">
                            @csrf
                            <input type="hidden" name="total" id="totalInput">
                            <input type="hidden" name="products" id="productsInput">

                            <!-- Pilih User -->
                            <div class="mb-4">
                                <label for="id_user" class="form-label fw-semibold">Nama User</label>
                                <select class="form-select rounded-pill" name="id_user" id="id_user" required
                                    style="background: #F5FAFF; border: 1px solid #A9DBCE;">
                                    <option value="">-- Pilih User --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Pilih Barang -->
                            <div class="mb-4">
                                <label for="product-dropdown" class="form-label fw-semibold">Cari Barang</label>
                                <select class="form-select rounded-pill" id="product-dropdown"
                                    style="background: #F5FAFF; border: 1px solid #A9DBCE;">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-image="{{ $product->photo ? asset('storage/' . $product->photo) : asset('images/default.png') }}">
                                            {{ $product->name }} (Rp {{ number_format($product->price, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Tabel Barang yang Dipilih -->
                            <table class="table align-middle text-center table-striped"
                                style="background: #FFFFFF; border-radius: 12px;">
                                <thead style="background: #D7EAE5;">
                                    <tr>
                                        <th>Gambar</th>
                                        <th>Nama Barang</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="selected-products"></tbody>
                            </table>

                            <!-- Uang Pembeli -->
                            <div class="mb-4">
                                <label for="uang_pembeli" class="form-label fw-semibold">Uang Pembeli</label>
                                <input type="number" class="form-control rounded-pill" id="uang_pembeli"
                                    name="uang_pembeli" min="0" placeholder="Masukkan jumlah uang" required
                                    style="background: #F5FAFF; border: 1px solid #A9DBCE;">
                            </div>

                            <!-- Diskon -->
                            <div class="mb-4">
                                <label for="tema_diskon" class="form-label fw-semibold">Pilih Diskon</label>
                                <select class="form-select rounded-pill" id="tema_diskon" name="tema_diskon"
                                    style="background: #F5FAFF; border: 1px solid #A9DBCE;">
                                    <option value="" data-persentase="0">-- Tidak Ada Diskon --</option>
                                    @foreach ($diskon as $d)
                                        <option value="{{ $d->tema_diskon }}" data-persentase="{{ $d->persentase }}">
                                            {{ $d->tema_diskon }} ({{ $d->persentase }}%)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary rounded-pill btn-lg"
                                    style="background: linear-gradient(135deg, #16877B, #1BB39F); border: none;">
                                    Simpan Transaksi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Ringkasan -->
            <div class="col-md-5 mt-md-0 mt-4">
                <div class="card border-0 shadow-lg rounded-4" style="background: linear-gradient(135deg, #ECF7F4, #FFFFFF);">
                    <!-- Tambahkan bar gradasi di bagian header -->
                    <div class="card-header"
                        style="background: linear-gradient(135deg, #16877B, #1BB39F); color: white; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                        <h4 class="text-center fw-bold mb-0">Ringkasan Pesanan</h4>
                    </div>
                    <div class="card-body px-5">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Subtotal:</span>
                            <span id="total-before-discount" class="fw-semibold" style="color: #16877B;">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Diskon:</span>
                            <span id="discount-amount" class="fw-semibold" style="color: #FF6F61;">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Uang Pembeli:</span>
                            <span id="uang-pembeli-summary" class="fw-semibold" style="color: #2F3A4A;">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 fs-5">
                            <span>Total:</span>
                            <span id="total-price" class="fw-bold" style="color: #16877B;">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between mt-2 fs-5">
                            <span>Kembalian:</span>
                            <span id="kembalian-summary" class="fw-bold" style="color: #16877B;">Rp 0</span>
                        </div>
                    </div>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger mt-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            
        </div>
    </div>

    <script>
        // JavaScript untuk memperbarui ringkasan dan validasi form
        const productDropdown = document.getElementById('product-dropdown');
        const selectedProducts = document.getElementById('selected-products');

        productDropdown.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const productId = selectedOption.value;
            const productName = selectedOption.getAttribute('data-name');
            const productPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const productImage = selectedOption.getAttribute('data-image');

            if (!productId) return;

            // Check if product already exists in the table
            if ([...selectedProducts.children].some(row => row.dataset.productId === productId)) {
                alert('Produk sudah ditambahkan');
                return;
            }

            const newRow = document.createElement('tr');
            newRow.dataset.productId = productId;
            newRow.innerHTML = `
            <td><img src="${productImage}" alt="${productName}" class="img-fluid" style="max-width: 50px;"></td>
            <td>${productName}</td>
            <td>Rp ${productPrice.toFixed(2)}</td>
            <td>
                <input type="number" class="form-control quantity-input" value="1" min="1">
            </td>
            <td class="subtotal">Rp ${productPrice.toFixed(2)}</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-product">Hapus</button>
            </td>
        `;
            selectedProducts.appendChild(newRow);

            updateSummary();

            // Add event listeners to the new row
            newRow.querySelector('.quantity-input').addEventListener('input', updateSummary);
            newRow.querySelector('.remove-product').addEventListener('click', function() {
                newRow.remove();
                updateSummary();
            });
        });

        function updateSummary() {
            let totalPrice = 0;
            let products = [];

            selectedProducts.querySelectorAll('tr').forEach(row => {
                const productId = row.dataset.productId;
                const quantity = parseInt(row.querySelector('.quantity-input').value) || 0;
                const price = parseFloat(row.querySelector('td:nth-child(3)').textContent.replace('Rp ', '')
                    .replace(',', '')) || 0;
                const subtotal = quantity * price;

                row.querySelector('.subtotal').textContent = `Rp ${subtotal.toFixed(2)}`;
                totalPrice += subtotal;

                products.push({
                    id: productId,
                    quantity: quantity,
                    price: price,
                    subtotal: subtotal
                });
            });

            // Update input hidden untuk pengiriman data produk
            document.getElementById('productsInput').value = JSON.stringify(products);

            const diskonSelect = document.getElementById('tema_diskon');
            const persentaseDiskon = parseFloat(diskonSelect.selectedOptions[0].getAttribute('data-persentase')) || 0;
            const totalDiskon = totalPrice * (persentaseDiskon / 100);
            const totalAfterDiscount = totalPrice - totalDiskon;

            document.getElementById('total-before-discount').textContent = `Rp ${totalPrice.toFixed(2)}`;
            document.getElementById('discount-amount').textContent = `Rp ${totalDiskon.toFixed(2)}`;
            document.getElementById('total-price').textContent = `Rp ${totalAfterDiscount.toFixed(2)}`;
            document.getElementById('totalInput').value = totalAfterDiscount;

            // Hitung Kembalian
            const uangPembeli = parseFloat(document.getElementById('uang_pembeli').value) || 0;
            const kembalian = uangPembeli - totalAfterDiscount;
            document.getElementById('kembalian-summary').textContent = kembalian > 0 ? `Rp ${kembalian.toFixed(2)}` :
            'Rp 0';
            document.getElementById('uang-pembeli-summary').textContent = `Rp ${uangPembeli.toFixed(2)}`;
        }

        document.getElementById('uang_pembeli').addEventListener('input', updateSummary);
        document.getElementById('tema_diskon').addEventListener('change', updateSummary);

        // Form submission handler
        document.getElementById('transactionForm').addEventListener('submit', function(e) {
            const products = selectedProducts.querySelectorAll('tr');
            if (products.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu produk');
                return;
            }

            const uangPembeli = parseFloat(document.getElementById('uang_pembeli').value) || 0;
            const totalPrice = parseFloat(document.getElementById('totalInput').value) || 0;

            if (uangPembeli < totalPrice) {
                e.preventDefault();
                alert('Uang pembeli kurang dari total belanja');
                return;
            }
        });
    </script>
@endsection
