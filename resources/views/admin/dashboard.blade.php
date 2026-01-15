<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | ChordStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen text-slate-900">

    <aside class="w-72 bg-slate-900 text-white p-8 fixed h-full shadow-2xl z-10">
        <h1 class="text-2xl font-black mb-12 italic tracking-tighter uppercase">CHORD<span class="text-indigo-500">ADMIN.</span></h1>
        <nav class="space-y-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 bg-indigo-600 p-4 rounded-2xl font-bold shadow-lg shadow-indigo-500/20 transition-all">
                <span>🏠</span> Dashboard
            </a>
            <a href="/guitars" class="flex items-center gap-4 p-4 rounded-2xl font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-all">
                <span>🏪</span> Lihat Toko
            </a>
            <a href="{{ route('guitars.create') }}" class="flex items-center gap-4 p-4 rounded-2xl font-medium text-slate-400 hover:bg-white/5 hover:text-white transition-all">
                <span>➕</span> Tambah Produk
            </a>
        </nav>
        
        <div class="absolute bottom-8 left-8 right-8">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-500/10 text-red-500 py-4 rounded-2xl font-bold hover:bg-red-500 hover:text-white transition-all">Keluar Sesi</button>
            </form>
        </div>
    </aside>

    <main class="ml-72 flex-1 p-12">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-4xl font-extrabold tracking-tight">Dashboard Overview</h2>
                <p class="text-slate-500 mt-1 font-medium">Selamat datang, kelola transaksi dan inventori Anda di sini.</p>
            </div>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200">
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Inventori</p>
                <h3 class="text-3xl font-black mt-2 text-slate-900">{{ $guitars->count() }} <span class="text-sm font-normal text-slate-400 italic">Unit</span></h3>
            </div>
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200">
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Total Transaksi</p>
                <h3 class="text-3xl font-black mt-2 text-slate-900">{{ $orders->count() }} <span class="text-sm font-normal text-slate-400 italic">Pesanan</span></h3>
            </div>
            <div class="bg-indigo-600 p-8 rounded-[2rem] text-white shadow-xl shadow-indigo-100">
                <p class="text-xs font-black opacity-80 uppercase tracking-widest">Status Sistem</p>
                <h3 class="text-3xl font-black mt-2 italic tracking-tighter uppercase">AKTIF <span class="text-sm font-normal opacity-60">v1.0</span></h3>
            </div>
        </div>

        <div class="flex justify-between items-end mb-6">
            <h3 class="text-2xl font-bold">Transaksi Terbaru</h3>
            <span class="text-xs font-bold text-slate-400 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm">Real-time Data</span>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden shadow-sm mb-12">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">
                    <tr>
                        <th class="px-8 py-6">Customer & Produk</th>
                        <th class="px-8 py-6">Bukti Bayar</th>
                        <th class="px-8 py-6">Total Harga</th>
                        <th class="px-8 py-6 text-center">Status</th>
                        <th class="px-8 py-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($orders as $o)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-8 py-6">
                            <p class="font-bold text-slate-800">{{ $o->user->name ?? 'User Tidak Dikenal' }}</p>
                            <p class="text-xs text-indigo-600 font-bold uppercase tracking-tight">
                                {{ $o->guitar->brand ?? 'Gitar Dihapus' }} - {{ $o->guitar->model ?? '' }}
                            </p>
                            <p class="text-[10px] text-slate-400 mt-1 max-w-xs truncate">{{ $o->address }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <a href="{{ asset('storage/' . $o->proof_of_payment) }}" target="_blank" class="group relative inline-block">
                                <img src="{{ asset('storage/' . $o->proof_of_payment) }}" class="w-14 h-14 object-cover rounded-2xl shadow-sm border-2 border-slate-100 group-hover:scale-105 transition duration-300">
                                <div class="absolute inset-0 bg-black/40 rounded-2xl opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                                    <span class="text-[10px] text-white font-black">LIHAT</span>
                                </div>
                            </a>
                        </td>
                        <td class="px-8 py-6 font-black text-slate-900 text-sm">
                            Rp{{ number_format($o->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest {{ $o->status == 'pending' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                                {{ $o->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex justify-end gap-2">
                                @if($o->status == 'pending')
                                    <form action="{{ route('admin.confirm', $o->id) }}" method="POST">
                                        @csrf
                                        <button class="bg-emerald-500 text-white px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider hover:bg-emerald-600 shadow-lg shadow-emerald-100 transition active:scale-95">Terima</button>
                                    </form>
                                    <form action="{{ route('admin.transaction.destroy', $o->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini karena bukti tidak valid?')">
                                        @csrf @method('DELETE')
                                        <button class="bg-white text-red-500 border border-red-100 px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider hover:bg-red-500 hover:text-white transition active:scale-95">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs font-bold text-slate-300 italic flex items-center gap-1">
                                        Verified <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-slate-400 font-bold italic bg-slate-50/30">
                            Belum ada pesanan masuk hari ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex justify-between items-end mb-6">
            <h3 class="text-2xl font-bold">Kelola Stok Gitar</h3>
            <a href="{{ route('guitars.create') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">+ Tambah Produk</a>
        </div>

<div class="flex justify-between items-end mb-6 mt-12">
    <h3 class="text-2xl font-bold">Kelola Stok Gitar</h3>
    <a href="{{ route('guitars.create') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">+ Tambah Produk</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    @foreach($guitars as $g)
    <div class="bg-white p-5 rounded-[2rem] border border-slate-200 shadow-sm relative group overflow-hidden">
        <div class="absolute top-8 right-8 z-10">
            <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black shadow-sm {{ $g->stock <= 3 ? 'text-red-500' : 'text-slate-600' }}">
                STOK: {{ $g->stock }}
            </span>
        </div>

        <img src="{{ asset('storage/'.$g->image) }}" class="w-full h-44 object-cover rounded-[1.5rem] mb-4 group-hover:scale-105 transition duration-500">
        
        <div class="mb-4">
            <h4 class="font-bold text-slate-800 leading-tight">{{ $g->brand }}</h4>
            <p class="text-xs text-slate-400">{{ $g->model }}</p>
            <p class="font-black text-indigo-600 mt-2">Rp{{ number_format($g->price, 0, ',', '.') }}</p>
        </div>
        
        <div class="flex gap-2 pt-4 border-t border-slate-50">
            <a href="/guitars/{{ $g->id }}/edit" class="flex-1 text-center bg-amber-50 text-amber-600 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-amber-500 hover:text-white transition shadow-sm active:scale-95">
                Edit
            </a>
            
                    <form action="{{ route('guitars.destroy', $g->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus produk {{ $g->brand }} ini dari database?')">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-50 text-red-500 py-3 rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-red-500 hover:text-white transition shadow-sm active:scale-95">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>