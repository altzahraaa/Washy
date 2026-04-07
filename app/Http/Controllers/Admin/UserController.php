<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction; // Pastikan ini diimport untuk dashboard
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;

class UserController extends Controller
{
    // Method untuk Dashboard Customer (Tampilkan Snap Token)
    public function customerDashboard()
{
    $user = Auth::user();

    // 1. Tentukan harga member VIP di sini agar bisa tampil di Blade
    $price = 50000; // Sesuaikan dengan harga yang Anda inginkan

    // 2. Ambil data transaksi
    $transactions = \App\Models\Transaction::where('user_id', $user->id)
                    ->with('service')
                    ->orderBy('created_at', 'desc')
                    ->get();

    $snapToken = null;

    // 3. Logika Midtrans
    if (!$user->is_member) {
        $params = [
            'transaction_details' => [
                'order_id' => 'VIP-' . $user->id . '-' . time(),
                'gross_amount' => $price, // Gunakan variabel $price
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            // Log error jika diperlukan
        }
    }

    // 4. Pastikan 'price' dimasukkan ke dalam compact()
    return view('customer.dashboard', compact('user', 'snapToken', 'transactions', 'price'));
}

    // Callback Sukses (Frontend Redirect)
    public function paymentSuccess()
    {
        $user = User::find(Auth::id());
        $user->update([
            'is_member' => true,
            'vip_status' => 'active'
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Selamat! Pembayaran berhasil, Anda sekarang adalah VIP.');
    }
    public function index()
    {
        $users = User::where('role', 'customer')
            ->orderByRaw("FIELD(vip_status, 'pending', 'active') DESC")
            ->get();

        return view('admin.users.index', compact('users'));
    }

    // Sisanya (store, destroy) tetap sama seperti kode Anda sebelumnya
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'role' => 'customer',
        ]);

        return back()->with('success', 'User baru berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Akun pelanggan berhasil dihapus.');
    }

    public function handleNotification(Request $request)
{
    $auth = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . config('midtrans.server_key'));

    if ($auth == $request->signature_key) {
        if ($request->transaction_status == 'settlement') {
            // Logika jika pembayaran berhasil
            // Contoh: Cari user berdasarkan ID yang ada di order_id, lalu set is_member = true
            $order_parts = explode('-', $request->order_id); // VIP-ID-TIME
            $userId = $order_parts[1];

            $user = \App\Models\User::find($userId);
            if ($user) {
                $user->update(['is_member' => true]);
            }
        }
    }

    return response()->json(['status' => 'ok']);
}
}
