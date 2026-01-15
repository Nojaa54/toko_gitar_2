<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChordStore | Premium Guitar Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900">

    @if(session('success'))
        <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] bg-emerald-500 text-white px-8 py-4 rounded-2xl shadow-2xl font-bold animate-bounce">
            {{ session('success') }}
        </div>
    @endif

    <nav class="sticky top-0 z-50 glass border-b border-white/20 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-extrabold tracking-tighter text-slate-900 italic">
                CHORD<span class="text-indigo-600 italic">STORE.</span>
            </h1>
            
            <div class="flex items-center gap-4 md:gap-8">
                @auth
                    @if(auth()->user()->role == 'pembeli')
                    <div class="flex items-center gap-6">
                        <a href="/cart" class="relative group flex items-center gap-2">
                            <span class="text-xl">🛒</span>
                            <span class="text-sm font-bold text-slate-600 group-hover:text-indigo-600 transition-colors">Keranjang</span>
                        </a>
                        <a href="/history" class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors">📦 Riwayat</a>
                    </div>
                    @endif

                    <div class="hidden md:block text-right">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ auth()->user()->role }}</p>
                        <p class="text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</p>
                    </div>

                    @if(auth()->user()->role == 'admin')
                        <a href="/admin/dashboard" class="bg-slate-900 text-white px-5 py-2 rounded-full text-sm font-bold hover:bg-indigo-600 transition-all shadow-lg">Admin Panel</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="text-slate-400 hover:text-red-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                @else
                    <a href="/login" class="text-sm font-bold text-slate-600">Login</a>
                    <a href="/register" class="bg-indigo-600 text-white px-6 py-2 rounded-full text-sm font-bold hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all">Join Now</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="max-w-3xl mx-auto mb-16 text-center">
            <h2 class="text-4xl font-extrabold text-slate-900 mb-6 tracking-tight">Cari Instrumen <span class="text-indigo-600 italic">Impianmu.</span></h2>
            <form action="/guitars" method="GET" class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Fender, Gibson, Yamaha..." 
                    class="w-full bg-white border border-slate-200 rounded-3xl py-5 px-8 shadow-2xl shadow-slate-100 focus:ring-4 focus:ring-indigo-100 outline-none transition-all">
                <button class="absolute right-4 top-3.5 bg-indigo-600 text-white px-6 py-2 rounded-2xl hover:scale-105 transition-transform font-bold">Cari</button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($guitars as $g)
            <div class="group bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden hover:shadow-2xl transition-all duration-500">
                <div class="h-72 overflow-hidden relative">
                    <img src="{{ asset('storage/' . $g->image) }}" class="w-full h-full object-cover">
                    <span class="absolute top-6 left-6 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest text-slate-800">{{ $g->type }}</span>
                </div>
                
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-slate-900">{{ $g->brand }}</h3>
                    <p class="text-slate-400 text-sm mb-6">{{ $g->model }}</p>
                    
                    <div class="flex justify-between items-end bg-slate-50 p-4 rounded-2xl mb-8">
                        <div>
                            <p class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Price</p>
                            <p class="text-xl font-extrabold text-indigo-600">Rp{{ number_format($g->price) }}</p>
                        </div>
                        <p class="text-xs font-bold text-slate-400">Stok: {{ $g->stock }}</p>
                    </div>

                    @auth
                        @if(auth()->user()->role == 'pembeli')
                            <form action="/cart/add/{{ $g->id }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black hover:bg-indigo-600 shadow-xl transition-all active:scale-95 flex items-center justify-center gap-3">
                                    <span>🛒</span> Masuk Keranjang
                                </button>
                            </form>
                        @else
                            <div class="flex gap-2">
                                <a href="/guitars/{{ $g->id }}/edit" class="flex-1 text-center py-4 bg-slate-100 rounded-2xl font-bold text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 transition-all">Edit Data</a>
                            </div>
                        @endif
                    @else
                        <a href="/login" class="block text-center w-full py-4 border-2 border-slate-100 rounded-2xl font-bold text-slate-400 hover:border-indigo-600 hover:text-indigo-600 transition-all italic">Login to Buy</a>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>