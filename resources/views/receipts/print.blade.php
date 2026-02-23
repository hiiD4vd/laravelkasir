@extends('layouts.index')

@section('content')
    <div class="receipt-container" id="receipt">
        <div class="receipt-header">
            <h1>STRUK TRANSAKSI</h1>
        </div>
        <div class="receipt-body">
            <p class="receipt-text"><strong>Kode Resi:</strong> {{ $receipt->receipt_code }}</p>
            <p class="receipt-text"><strong>Waktu Cetak:</strong> {{ $receipt->printed_at }}</p>
            <p class="receipt-text"><strong>Nama Kasir:</strong> {{ $transaction->user->name }}</p>
            <hr class="receipt-line">
            <div class="receipt-items">
                @if ($transaction->details && count($transaction->details) > 0)
                    @foreach ($transaction->details as $detail)
                        <p class="receipt-item">
                            {{ $detail->product->name }}
                            <span class="quantity">({{ $detail->quantity }}x)</span>
                            <span class="price">{{ number_format($detail->price, 0, ',', '.') }}</span>
                        </p>
                    @endforeach
                @else
                    <p class="receipt-item">Tidak ada item transaksi.</p>
                @endif
            </div>
            <hr class="receipt-line">
            <div class="receipt-total">
                <p class="receipt-text"><strong>Total:</strong> <span
                        class="price">{{ number_format($transaction->total, 0, ',', '.') }}</span></p>
            </div>
            <div class="receipt-footer">
                <p class="receipt-text">Terima kasih telah berbelanja bersama kami!</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <button onclick="printReceipt()" class="btn btn-primary">Cetak Resi</button>
        <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Kembali ke Daftar Transaksi</a>
    </div>

    <style>
        /* Gaya khusus untuk struk */
        .receipt-container {
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #000;
            background-color: #fff;
            font-family: 'Courier New', Courier, monospace;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .receipt-header h1 {
            font-size: 24px;
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .receipt-text {
            margin: 5px 0;
            font-size: 14px;
            line-height: 1.4;
        }

        .receipt-line {
            border: 0;
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .receipt-items {
            margin: 10px 0;
        }

        .receipt-item {
            margin: 5px 0;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
        }

        .quantity {
            font-style: italic;
            margin: 0 5px;
        }

        .price {
            font-weight: bold;
        }

        .receipt-total {
            text-align: right;
            margin-top: 10px;
        }

        .receipt-total .price {
            font-size: 16px;
        }

        .receipt-footer {
            margin-top: 20px;
            text-align: center;
            font-style: italic;
            font-size: 12px;
        }

        /* Gaya khusus untuk mode cetak */
        @media print {
            body * {
                visibility: hidden;
            }

            #receipt,
            #receipt * {
                visibility: visible;
            }

            #receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
                box-shadow: none;
            }

            .btn {
                display: none;
            }
        }
    </style>

    <script>
        function printReceipt() {
            window.print();
        }
    </script>
@endsection
