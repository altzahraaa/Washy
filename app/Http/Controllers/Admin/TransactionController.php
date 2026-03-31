<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil data transaksi terbaru, beserta data user dan service-nya
        $transactions = Transaction::with(['user', 'service'])->latest()->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function updateStatus(Request $request, $id)
{
    // 1. Ambil transaksi beserta relasi
    $trx = Transaction::with(['voucher', 'service', 'user'])->findOrFail($id);
    $oldPaymentStatus = $trx->payment_status;

    if (!$trx->user_voucher_id) {
        $availableVoucher = \App\Models\UserVoucher::where('user_id', $trx->user_id)
                            ->where('is_used', false)
                            ->first(); // Ambil 1 voucher hasil tukar poin yang tersedia

        if ($availableVoucher) {
            $trx->user_voucher_id = $availableVoucher->id;
            $trx->load('voucher'); // Muat ulang relasi voucher-nya
        }
    }

    // 2. Hitung Harga Dasar & Diskon
    $berat = $request->weight;
    $hargaPerKg = $trx->service->price_per_kg;
    $totalHarga = $berat * $hargaPerKg;

    if ($trx->user_voucher_id && $trx->voucher) {
        $totalHarga -= $trx->voucher->discount_value;
        if ($request->payment_status == 'paid') {
            $trx->voucher->update(['is_used' => true]);
        }
    }
    $totalHarga = ($totalHarga < 0) ? 0 : $totalHarga;

    // 3. LOGIKA POIN DENGAN PEMBEDA VIP (BARU ✨)
    if ($oldPaymentStatus !== 'paid' && $request->payment_status === 'paid') {

        // Base Calculation: misal setiap Rp 10.000 = 1 Poin
        $basePoints = floor($totalHarga / 10000);

        // Cek apakah user adalah VIP
        // (Sesuaikan 'is_meber' dengan nama kolom di tabel users Anda)
        $multiplier = ($trx->user->is_member) ? 2 : 1;

        $finalPoints = $basePoints * $multiplier;

        if ($finalPoints > 0) {
            $trx->user->increment('points', $finalPoints);
        }
    }

    // 4. Update Transaksi
    $trx->update([
        'weight' => $berat,
        'total_price' => $totalHarga,
        'status' => $request->status,
        'payment_status' => $request->payment_status,
    ]);

    return back()->with('success', 'Status diperbarui. Poin berhasil dikirim!');
}
}
