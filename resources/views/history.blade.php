<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan | ChordStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-10 font-sans">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-end mb-10">
            <h1 class="text-3xl font-black italic tracking-tighter uppercase">My <span class="text-indigo-600">Orders.</span></h1>
            <a href="/guitars" class="text-sm font-bold text-indigo-600">Kembali Belanja →</a>
        </div>

        <div class="space-y-4">
            @foreach($transactions as $t)
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-white flex justify-between items-center">
                <div>
                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest">Order ID: #CS-{{ $t->id }}</span>
                    <h3 class="text-2xl font-black text-slate-800">Rp{{ number_format($t->total_price) }}</h3>
                    <p class="text-xs text-slate-400 mt-1">{{ $t->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Status</p>
                    <span class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-widest {{ $t->status == 'pending' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                        {{ $t->status }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>