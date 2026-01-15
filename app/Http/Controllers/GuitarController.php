<?php

namespace App\Http\Controllers;

use App\Models\Guitar;
use App\Models\Cart;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuitarController extends Controller
{
    // 1. HALAMAN UTAMA (KATALOG)
    public function index(Request $request) {
        $query = Guitar::query();
        if ($request->search) {
            $query->where('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
        }
        $guitars = $query->latest()->get();
        return view('guitars.index', compact('guitars'));
    }

    // 2. DASHBOARD ADMIN
    public function adminIndex() {
        $guitars = Guitar::all();
        // Memuat relasi user dan guitar agar tidak error brand on null
        $orders = Transaction::with(['user', 'guitar'])->latest()->get();
        return view('admin.dashboard', compact('guitars', 'orders'));
    }

    // 3. TAMBAH PRODUK (CREATE)
    public function create() {
        return view('guitars.create');
    }

    public function store(Request $request) {
        $request->validate([
            'brand' => 'required',
            'model' => 'required',
            'type' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'required|image|max:2048',
        ]);

        $path = $request->file('image')->store('guitars', 'public');

        Guitar::create([
            'brand' => $request->brand,
            'model' => $request->model,
            'type' => $request->type,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $path,
        ]);

        return redirect('/admin/dashboard')->with('success', 'Gitar berhasil ditambahkan!');
    }

    // 4. FITUR KERANJANG
    public function addToCart($id) {
        Cart::create([
            'user_id' => Auth::id(),
            'guitar_id' => $id,
            'qty' => 1
        ]);
        return back()->with('success', 'Berhasil masuk keranjang!');
    }

    public function showCart() {
        $cartItems = Cart::with('guitar')->where('user_id', Auth::id())->get();
        return view('cart', compact('cartItems'));
    }

    // 5. CHECKOUT
    public function checkout(Request $request) {
        $request->validate([
            'address' => 'required',
            'proof' => 'required|image',
            'total' => 'required'
        ]);

        $cart = Cart::where('user_id', Auth::id())->first();

        if (!$cart) {
            return back()->with('error', 'Keranjang kosong!');
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'guitar_id' => $cart->guitar_id,
            'address' => $request->address,
            'total_price' => $request->total,
            'proof_of_payment' => $request->file('proof')->store('proofs', 'public'),
            'status' => 'pending'
        ]);

        Cart::where('user_id', Auth::id())->delete();
        return redirect('/history')->with('success', 'Pesanan sedang diproses!');
    }

    // 6. RIWAYAT PESANAN (USER)
    public function history() {
        $transactions = Transaction::with('guitar')->where('user_id', Auth::id())->latest()->get();
        return view('history', compact('transactions'));
    }

    // 7. EDIT & UPDATE PRODUK
    public function edit($id) {
        $guitar = Guitar::findOrFail($id);
        return view('guitars.edit', compact('guitar'));
    }

    public function update(Request $request, $id) {
        $guitar = Guitar::findOrFail($id);
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('guitars', 'public');
        }
        $guitar->update($data);
        return redirect('/admin/dashboard');
    }

    // 8. HAPUS PRODUK
    public function destroy($id) {
        Guitar::destroy($id);
        return back();
    }

    public function confirmOrder($id) {
        Transaction::where('id', $id)->update(['status' => 'confirmed']);
        return back()->with('success', 'Pesanan berhasil dikonfirmasi!');
    }

    public function destroyTransaction($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Opsional: Hapus file gambar dari folder storage agar tidak penuh
        if (\Storage::disk('public')->exists($transaction->proof_of_payment)) {
            \Storage::disk('public')->delete($transaction->proof_of_payment);
        }

        $transaction->delete();
        return back()->with('success', 'Transaksi berhasil dihapus karena bukti tidak valid.');
    }
}