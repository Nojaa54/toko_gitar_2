<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | ChordStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f1f5f9] flex min-h-screen">

    <aside class="w-72 bg-slate-900 text-white p-8 fixed h-full shadow-2xl">
        <h1 class="text-2xl font-black mb-12 italic tracking-tighter uppercase">CHORD<span class="text-indigo-500">ADMIN.</span></h1>
        <nav class="space-y-4">
            <a href="/admin/dashboard" class="flex items-center gap-4 bg-white/10 p-4 rounded-2xl font-bold border border-white/5 shadow-inner text-indigo-400">
                <span>🏠</span> Dashboard
            </a>
            <a href="/guitars" class="flex items-center gap-4 p-4 rounded-2xl font-medium text-slate-400 hover:bg-white/5 transition-all">
                <span>🏪</span> Lihat Toko
            </a>
            <a href="/guitars/create" class="flex items-center gap-4 p-4 rounded-2xl font-medium text-slate-400 hover:bg-white/5 transition-all">
                <span>➕</span> Tambah Produk
            </a>
        </nav>
        
        <div class="absolute bottom-8 left-8 right-8">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full bg-red-500/10 text-red-500 py-4 rounded-2xl font-bold hover:bg-red-500 hover:text-white transition-all">Keluar Sesi</button>
            </form>
        </div>
    </aside>

    <main class="ml-72 flex-1 p-12">
        <header class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Dashboard Admin</h2>
                <p class="text-slate-500 mt-2 font-medium">Pantau pesanan dan stok gitar kamu di sini.</p>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-indigo-600 p-8 rounded-[2rem] text-white shadow-2xl shadow-indigo-200">
                <p class="text-sm font-bold opacity-80 uppercase tracking-widest">Total Produk</p>
                <h3 class="text-4xl font-black mt-2">{{ $guitars->count() }}</h3>
            </div>
            <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Pesanan</p>
                <h3 class="text-3xl font-black mt-2 text-slate-900">{{ $orders->count() }}</h3>
            </div>
            <div class="bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm">
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Aksi Cepat</p>
                <a href="/guitars/create" class="inline-block mt-3 text-indigo-600 font-bold hover:underline">+ Tambah Stok Baru</a>
            </div>
        </div>

        <h3 class="text-2xl font-bold text-slate-900 mb-6">Daftar Transaksi Pembeli</h3>
        <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden shadow-sm">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">
                    <tr>
                        <th class="px-8 py-6">Customer & Produk</th>
                        <th class="px-8 py-6">Bukti Transfer</th>
                        <th class="px-8 py-6">Status</th>
                        <th class="px-8 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $o)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-8 py-6">
                            <p class="font-bold text-slate-800">{{ $o->user->name ?? 'User Dihapus' }}</p>
                            <p class="text-xs text-indigo-600 font-semibold italic">
                                @if($o->guitar)
                                    {{ $o->guitar->brand }} - {{ $o->guitar->model }}
                                @else
                                    Produk Dihapus
                                @endif
                            </p>
                            <p class="text-[10px] text-slate-400 mt-1">{{ $o->address }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <a href="{{ asset('storage/' . $o->proof_of_payment) }}" target="_blank" class="group relative inline-block">
                                <img src="{{ asset('storage/' . $o->proof_of_payment) }}" class="w-16 h-16 object-cover rounded-xl border-2 border-slate-100 group-hover:opacity-75 transition">
                                <span class="absolute inset-0 flex items-center justify-center text-[10px] text-white font-bold opacity-0 group-hover:opacity-100 bg-black/40 rounded-xl transition">LIHAT</span>
                            </a>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $o->status == 'pending' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                                {{ $o->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            @if($o->status == 'pending')
                            <form action="/admin/confirm/{{ $o->id }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-emerald-500 text-white px-5 py-2 rounded-xl text-xs font-bold hover:bg-emerald-600 transition shadow-lg shadow-emerald-100">
                                    Konfirmasi
                                </button>
                            </form>
                            @else
                            <span class="text-xs font-bold text-slate-300 italic">Selesai ✅</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-20 text-center text-slate-400 font-bold italic">Belum ada transaksi masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>