<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\Category;
use App\Models\LaporanKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {


        $totalProducts = Product::count();
        $totalTransactions = Transaction::count();
        $totalKeuntungan = LaporanKeuangan::sum('laba_bersih');
        $user = Auth::user(); // Mengambil user login

        // Data tambahan
        $today = now()->startOfDay();
        $totalPenjualanHariIni = Transaction::whereDate('transaction_date', $today)->sum('total');
        $jumlahTransaksiHariIni = Transaction::whereDate('transaction_date', $today)->count();

        // Produk Terlaris
        $produkTerlaris = Product::select('name', DB::raw('SUM(transaction_details.quantity) as total_jumlah'))
            ->join('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->whereDate('transactions.transaction_date', $today)
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_jumlah')
            ->first();

        // Kategori Terlaris
        $kategoriTerlaris = Category::select('categories.nama', DB::raw('SUM(transaction_details.quantity) as total_jumlah'))
            ->join('products', 'categories.id', '=', 'products.category_id')
            ->join('transaction_details', 'products.id', '=', 'transaction_details.product_id')
            ->join('transactions', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->whereDate('transactions.transaction_date', $today)
            ->groupBy('categories.id', 'categories.nama')
            ->orderByDesc('total_jumlah')
            ->first();

        // Mendapatkan rentang bulan 6 bulan terakhir
        $startDate = now()->subMonths(5)->startOfMonth();
        $endDate = now()->endOfMonth();

        // Membuat daftar bulan dari rentang waktu
        $allMonths = collect(range(0, 5))->map(function ($i) use ($startDate) {
            return $startDate->copy()->addMonths($i)->format('Y-m');
        });

        // Mendapatkan data penjualan per bulan
        $penjualanBulananRaw = Transaction::select(
            DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
            DB::raw('SUM(total) as total')
        )
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Menggabungkan daftar bulan dengan data penjualan
        $penjualanBulanan = $allMonths->map(fn($month) => [
            'month' => $month,
            'total' => $penjualanBulananRaw[$month] ?? 0, // Default ke 0 jika tidak ada data
        ]);



        // dd($penjualanBulanan);




        // Tren Pelanggan (Pelanggan Baru vs Setia) anjayyy
        $pelangganBaru = Transaction::whereDate('transaction_date', '>=', Carbon::now()->startOfMonth())
            ->distinct('users_id')
            ->count();

        $pelangganSetia = Transaction::whereDate('transaction_date', '>=', Carbon::now()->subMonths(6))
            ->distinct('users_id')
            ->count();

        // Produk dengan Stok Rendah
        $produkStokRendah = Product::where('stock', '<', 10)->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalTransactions',
            'totalKeuntungan',
            'user',
            'totalPenjualanHariIni',
            'jumlahTransaksiHariIni',
            'produkTerlaris',
            'kategoriTerlaris',
            'penjualanBulanan',
            'pelangganBaru',
            'pelangganSetia',
            'produkStokRendah'
        ));
    }
}
