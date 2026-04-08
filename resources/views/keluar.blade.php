<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parkir Keluar | Smart Parking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .red-gradient-header { background: linear-gradient(90deg, #e11d48 0%, #fb7185 100%); }
    </style>
</head>
<body class="p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-rose-500 hover:text-rose-600 transition-all font-medium">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <div class="text-gray-400 text-sm font-medium">
                <i class="far fa-clock mr-1"></i> 06 January 2026, 18:44
            </div>
        </div>

        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 bg-rose-500 rounded-xl flex items-center justify-center shadow-lg shadow-rose-200">
                <i class="fas fa-sign-out-alt text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800">Parkir Keluar</h1>
                <p class="text-slate-400 text-sm">Proses checkout kendaraan dari area parkir</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="red-gradient-header p-6">
                        <h2 class="text-white font-bold flex items-center gap-2">
                            <i class="fas fa-search"></i> Pilih Kendaraan Keluar
                        </h2>
                        <p class="text-rose-100 text-[11px]">Pilih kendaraan yang akan keluar dari area parkir</p>
                    </div>

                    <div class="p-8 space-y-6">
                        <div>
                            <label class="block text-slate-700 font-bold text-sm mb-3 italic">
                                <i class="fas fa-list-ol text-rose-400 mr-1"></i> Plat Nomor Kendaraan <span class="text-red-500">*</span>
                            </label>
                            <select class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:outline-none focus:border-rose-500 transition-all font-bold text-slate-700">
                                <option>BC 2000 BS (Motor) - Masuk: 18:09</option>
                                <option>BA 1111 AQ (Mobil) - Masuk: 18:33</option>
                            </select>
                            <p class="text-[10px] text-rose-500 mt-2 font-medium italic">
                                <i class="fas fa-info-circle mr-1"></i> Pilih kendaraan yang akan melakukan checkout
                            </p>
                        </div>

                        <div class="bg-amber-50/50 border border-amber-100 rounded-[1.5rem] p-6">
                            <h3 class="text-amber-800 font-bold text-sm mb-4 flex items-center gap-2">
                                <i class="fas fa-calculator"></i> Estimasi Pembayaran
                            </h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-[10px] text-amber-600 font-bold uppercase">Durasi Parkir</p>
                                    <p class="text-xl font-black text-slate-800">0 jam 34 menit</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-amber-600 font-bold uppercase">Estimasi Biaya</p>
                                    <p class="text-2xl font-black text-orange-600">Rp 2.000</p>
                                </div>
                            </div>
                            <p class="text-[9px] text-slate-400 mt-4 italic">Perhitungan berdasarkan durasi parkir dan tarif per jam</p>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button class="flex-[3] py-4 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl font-extrabold flex items-center justify-center gap-2 shadow-lg shadow-rose-100 transition-all">
                                <i class="fas fa-sign-out-alt"></i> Proses Parkir Keluar
                            </button>
                            <button class="flex-1 py-4 bg-white border-2 border-slate-100 text-slate-400 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-slate-50 transition-all">
                                <i class="fas fa-times"></i> Batal
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 px-4 py-3 bg-white border border-slate-100 rounded-2xl w-fit">
                    <i class="fas fa-car text-orange-500"></i>
                    <span class="text-sm font-bold text-slate-700">Kendaraan Sedang Parkir</span>
                    <span class="px-2 py-0.5 bg-orange-100 text-orange-600 text-[10px] font-bold rounded-lg">3 Kendaraan</span>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-amber-50/30 rounded-[2rem] border border-amber-100 p-6">
                    <h3 class="flex items-center gap-2 text-amber-800 font-bold mb-4">
                        <i class="fas fa-info-circle text-amber-500"></i> Informasi Parkir Keluar
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-[11px] text-slate-600 font-medium leading-relaxed">
                            <i class="fas fa-check text-green-500 mt-1"></i> Pilih kendaraan yang akan keluar
                        </li>
                        <li class="flex items-start gap-2 text-[11px] text-slate-600 font-medium leading-relaxed">
                            <i class="fas fa-check text-green-500 mt-1"></i> Sistem hitung durasi otomatis
                        </li>
                        <li class="flex items-start gap-2 text-[11px] text-slate-600 font-medium leading-relaxed">
                            <i class="fas fa-check text-green-500 mt-1"></i> Biaya dihitung per jam (pembulatan ke atas)
                        </li>
                        <li class="flex items-start gap-2 text-[11px] text-slate-600 font-medium leading-relaxed">
                            <i class="fas fa-check text-green-500 mt-1"></i> Struk dapat dicetak atau disalin
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-4 text-xs uppercase tracking-wider">Tarif Parkir per Jam</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center p-3 bg-slate-50 rounded-xl">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-motorcycle text-emerald-500"></i>
                                <span class="text-xs font-bold text-slate-600 tracking-tight">Motor</span>
                            </div>
                            <span class="text-xs font-black text-emerald-600">Rp 2.000/jam</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-slate-50 rounded-xl">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-car text-blue-500"></i>
                                <span class="text-xs font-bold text-slate-600 tracking-tight">Mobil</span>
                            </div>
                            <span class="text-xs font-black text-blue-600">Rp 5.000/jam</span>
                        </div>
                    </div>
                </div>

                <div class="bg-emerald-50/30 rounded-[2rem] border border-emerald-100 p-6">
                    <p class="text-[10px] text-slate-400 font-bold uppercase mb-4 tracking-widest flex items-center gap-2">
                        <i class="fas fa-chart-line text-emerald-500"></i> Statistik Hari Ini
                    </p>
                    <p class="text-[10px] text-slate-400 font-medium">Pendapatan Hari Ini</p>
                    <p class="text-2xl font-black text-emerald-600 mt-1">Rp 18,000</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>