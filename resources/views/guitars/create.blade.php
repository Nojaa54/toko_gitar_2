<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Gitar Baru | ChordStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f1f5f9] flex items-center justify-center min-h-screen p-6">
    <div class="max-w-2xl w-full bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200 overflow-hidden border border-white">
        <div class="bg-slate-900 p-8 text-white flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-black italic tracking-tighter">NEW <span class="text-indigo-400">ARRIVAL.</span></h1>
                <p class="text-slate-400 text-xs font-medium mt-1 uppercase tracking-widest">Input Koleksi Gitar Terbaru</p>
            </div>
            <a href="/admin/dashboard" class="text-slate-400 hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </a>
        </div>

        <form action="/guitars" method="POST" enctype="multipart/form-data" class="p-10 space-y-6">
            @csrf
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-wider ml-1">Merk Gitar</label>
                    <input type="text" name="brand" placeholder="Contoh: Fender" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-100 transition-all outline-none font-semibold">
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-wider ml-1">Model / Seri</label>
                    <input type="text" name="model" placeholder="Contoh: Stratocaster" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-100 transition-all outline-none font-semibold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-wider ml-1">Jenis</label>
                    <select name="type" class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-100 transition-all outline-none font-semibold text-slate-600 appearance-none">
                        <option value="Elektrik">🎸 Elektrik</option>
                        <option value="Akustik">🎻 Akustik</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-xs font-black uppercase text-slate-400 tracking-wider ml-1">Stok Awal</label>
                    <input type="number" name="stock" placeholder="0" required class="w-full px-5 py-4 bg-slate-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-100 transition-all outline-none font-semibold">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-wider ml-1">Harga (IDR)</label>
                <input type="number" name="price" placeholder="Rp" required class="w-full px-5 py-4 bg-indigo-50 border-none rounded-2xl focus:ring-4 focus:ring-indigo-100 transition-all outline-none font-bold text-indigo-600 text-xl">
            </div>

            <div class="space-y-2">
                <label class="text-xs font-black uppercase text-slate-400 tracking-wider ml-1">Foto Produk</label>
                <input type="file" name="image" required class="w-full px-5 py-4 border-2 border-dashed border-slate-200 rounded-3xl cursor-pointer hover:border-indigo-400 transition-colors font-medium text-slate-400">
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition-all active:scale-95">
                SIMPAN KE DATABASE
            </button>
        </form>
    </div>
</body>
</html>