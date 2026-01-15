<body class="bg-[#f8fafc] p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-black text-slate-900 mb-8 uppercase italic">ORDER <span class="text-indigo-600">HISTORY.</span></h1>
        
        @foreach($transactions as $t)
        <div class="bg-white mb-4 p-6 rounded-3xl shadow-sm border border-slate-100 flex justify-between items-center">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">ID Pesanan: #CS-{{ $t->id }}</p>
                <p class="font-black text-lg text-slate-800">Rp{{ number_format($t->total_price) }}</p>
                <p class="text-xs text-slate-500">{{ $t->created_at->format('d M Y') }}</p>
            </div>
            <div class="text-right">
                <span class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-tighter 
                    {{ $t->status == 'pending' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }}">
                    {{ $t->status }}
                </span>
            </div>
        </div>
        @endforeach
    </div>
</body>