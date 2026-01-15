<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja | ChordStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 p-6 md:p-12">
    <div class="max-w-5xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-black mb-0 italic uppercase tracking-tighter">Shopping <span class="text-indigo-600">Cart.</span></h1>
            <a href="/guitars" class="text-sm font-bold text-slate-400 hover:text-indigo-600 transition">← Kembali Belanja</a>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 space-y-4">
                @php $total = 0; @endphp
                @forelse($cartItems as $item)
                    {{-- CEK APAKAH GITAR MASIH ADA DI DATABASE --}}
                    @if($item->guitar)
                        @php $total += $item->guitar->price * $item->qty; @endphp
                        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-6">
                            <img src="{{ asset('storage/'.$item->guitar->image) }}" class="w-24 h-24 object-cover rounded-2xl shadow-md">
                            <div class="flex-1">
                                <h3 class="text-xl font-bold text-slate-800">{{ $item->guitar->brand }}</h3>
                                <p class="text-slate-400 text-sm mb-2">{{ $item->guitar->model }}</p>
                                <p class="text-indigo-600 font-black">Rp{{ number_format($item->guitar->price) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-bold text-slate-300 uppercase tracking-widest">Jumlah</p>
                                <p class="font-bold text-slate-700">{{ $item->qty }}x</p>
                            </div>
                        </div>
                    @else
                        {{-- OTOMATIS BERSIHKAN JIKA GITAR SUDAH DIHAPUS ADMIN --}}
                        @php $item->delete(); @endphp
                    @endif
                @empty
                    <div class="bg-white p-20 rounded-[2.5rem] text-center border-2 border-dashed border-slate-200">
                        <p class="text-slate-400 font-bold italic">Keranjangmu masih kosong...</p>
                    </div>
                @endforelse
            </div>

            @if($total > 0)
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl border border-white h-fit sticky top-10">
                <form action="/checkout" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <input type="hidden" name="total" value="{{ $total }}">
                    
                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest block mb-2">Alamat Lengkap Pengiriman</label>
                        <textarea name="address" required class="w-full p-4 bg-slate-50 rounded-2xl border-none outline-none focus:ring-4 focus:ring-indigo-100 h-32 text-sm font-semibold" placeholder="Contoh: Jl. Melati No. 12, Jakarta Selatan"></textarea>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-slate-400 tracking-widest block mb-2">Bukti Transfer (Gambar)</label>
                        <div class="bg-indigo-50 p-4 rounded-2xl border-2 border-dashed border-indigo-200">
                            <input type="file" name="proof" required class="text-xs font-bold text-indigo-700 file:hidden">
                            <p class="text-[9px] text-indigo-400 mt-2 italic">*Upload foto struk atau screenshot m-banking</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Total Bayar</p>
                        <p class="text-3xl font-black text-slate-900 tracking-tighter">Rp{{ number_format($total) }}</p>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black hover:bg-indigo-700 transition shadow-xl shadow-indigo-100 active:scale-95">
                        KONFIRMASI PEMBAYARAN
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</body>
</html>