<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\LaporanKeuangan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanKeuanganController extends Controller
{

    public function index()
{
    // Ambil semua laporan yang masih aktif (belum dihapus)
    $laporanAktif = LaporanKeuangan::all();

    // Ambil semua laporan yang sudah dihapus (soft deleted)
    $laporanDihapus = LaporanKeuangan::onlyTrashed()->get();

    // Tampilkan view dengan data laporan
    return view('laporan.keuangan', compact('laporanAktif', 'laporanDihapus'));
}

    public function create()
    {
        return view('laporan.create');
    }


    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'total_pengeluaran' => 'required|numeric|min:0',
            'periode' => 'required|in:mingguan,bulanan', // Pilihan periode
            'tanggal_mulai' => 'required|date', // Tanggal mulai untuk periode
        ]);

        // Tentukan tanggal mulai dan akhir berdasarkan periode
        $tanggal_mulai = Carbon::parse($request->tanggal_mulai);
        $tanggal_akhir = $request->periode === 'mingguan'
            ? $tanggal_mulai->copy()->endOfWeek() // Akhir minggu
            : $tanggal_mulai->copy()->endOfMonth(); // Akhir bulan

        // Hitung total pendapatan dari tabel transactions berdasarkan periode
        $total_pendapatan = Transaction::whereBetween('transaction_date', [$tanggal_mulai, $tanggal_akhir])
            ->sum('total');

        // Hitung laba bersih
        $laba_bersih = $total_pendapatan - $request->total_pengeluaran;

        // Simpan data ke tabel laporan_keuangan
        LaporanKeuangan::create([
            'total_pendapatan' => $total_pendapatan,
            'total_pengeluaran' => $request->total_pengeluaran,
            'laba_bersih' => $laba_bersih,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_akhir' => $tanggal_akhir,
            'periode' => $request->periode,
            // Hapus kolom `tanggal` dari sini
        ]);

        return redirect()->route('laporan.keuangan')
            ->with('success', 'Laporan keuangan berhasil dibuat.');
    }
    public function restore($id)
    {
        // Temukan laporan yang dihapus
        $laporan = LaporanKeuangan::withTrashed()->find($id);

        if ($laporan) {
            // Restore laporan yang dihapus
            $laporan->restore();

            return redirect()->route('laporan.keuangan')->with('success', 'Laporan keuangan berhasil dikembalikan.');
        }

        return redirect()->route('laporan.keuangan')->with('error', 'Laporan keuangan tidak ditemukan.');
    }
    public function destroy($id)
    {
        // Temukan laporan berdasarkan ID
        $laporan = LaporanKeuangan::find($id);

        // Periksa apakah laporan ditemukan
        if ($laporan) {
            // Soft delete laporan
            $laporan->delete();

            // Kembalikan response sukses
            return redirect()->route('laporan.keuangan')->with('success', 'Laporan keuangan berhasil dihapus.');
        } else {
            // Jika laporan tidak ditemukan, kembalikan response error
            return redirect()->route('laporan.keuangan')->with('error', 'Laporan keuangan tidak ditemukan.');
        }
    }
    public function forceDelete($id)
{
    // Temukan laporan yang dihapus
    $laporan = LaporanKeuangan::withTrashed()->find($id);

    if ($laporan) {
        // Hapus laporan secara permanen
        $laporan->forceDelete();

        return redirect()->route('laporan.index')->with('success', 'Laporan keuangan berhasil dihapus permanen.');
    }

    return redirect()->route('laporan.index')->with('error', 'Laporan keuangan tidak ditemukan.');
}
}
