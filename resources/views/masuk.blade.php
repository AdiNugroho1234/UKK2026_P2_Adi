<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parkir Masuk | Smart Parking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .orange-gradient-header {
            background: linear-gradient(90deg, #f97316 0%, #fb923c 100%);
        }
    </style>
</head>

<body class="p-4 md:p-8">

    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <a href="dashboard.html" class="flex items-center gap-2 text-orange-500 hover:text-orange-600 transition-all font-medium">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <div class="text-gray-500 text-sm font-medium">
                <i class="far fa-clock mr-1"></i> 06 January 2026, 18:44
            </div>
        </div>

        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 bg-orange-500 rounded-xl flex items-center justify-center shadow-lg shadow-orange-200">
                <i class="fas fa-sign-in-alt text-white text-xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800">Parkir Masuk</h1>
                <p class="text-slate-400 text-sm">Input data kendaraan yang masuk area parkir</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
                <div class="orange-gradient-header p-6 flex items-center gap-3">
                    <i class="fas fa-car text-white text-lg"></i>
                    <div>
                        <h2 class="text-white font-bold tracking-wide leading-tight">Form Input Kendaraan</h2>
                        <p class="text-orange-100 text-[11px]">Isi data kendaraan dengan lengkap</p>
                    </div>
                </div>

                <div class="p-8 space-y-8">
                    <form action="{{ route('parkir.store') }}" method="POST">
                        @csrf
                        <div class="p-8 space-y-8">
                            <div>
                                <label class="flex items-center gap-2 text-slate-700 font-bold text-sm mb-3">
                                    <i class="fas fa-id-card text-orange-400"></i> Plat Nomor Kendaraan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="plat_nomor" placeholder="BC 9000" required
                                    class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:outline-none focus:border-orange-500 transition-all text-xl font-bold uppercase tracking-widest text-slate-700">
                            </div>

                            <div>
                                <label class="flex items-center gap-2 text-slate-700 font-bold text-sm mb-3">
                                    <i class="fas fa-motorcycle text-orange-400"></i> Jenis Kendaraan <span class="text-red-500">*</span>
                                </label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="jenis_kendaraan" value="Motor" class="hidden peer" required>
                                        <div class="flex items-center gap-4 p-4 rounded-2xl border-2 border-slate-50 bg-slate-50 peer-checked:border-orange-500 peer-checked:bg-orange-50 transition-all group">
                                            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-500">
                                                <i class="fas fa-motorcycle text-xl"></i>
                                            </div>
                                            <div class="text-left">
                                                <p class="font-bold text-slate-700">Motor</p>
                                                <p class="text-[10px] text-slate-400">Sepeda motor, skuter, dll</p>
                                            </div>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input type="radio" name="jenis_kendaraan" value="Mobil" class="hidden peer">
                                        <div class="flex items-center gap-4 p-4 rounded-2xl border-2 border-slate-50 bg-slate-50 peer-checked:border-orange-500 peer-checked:bg-blue-50/30 transition-all group">
                                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600">
                                                <i class="fas fa-car-side text-xl"></i>
                                            </div>
                                            <div class="text-left">
                                                <p class="font-bold text-slate-700">Mobil</p>
                                                <p class="text-[10px] text-slate-400">Mobil penumpang, SUV, MPV</p>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                                <button type="submit" class="flex-[2] py-4 orange-gradient-header text-white rounded-2xl font-bold flex items-center justify-center gap-3 shadow-lg shadow-orange-100 hover:opacity-90 transition-all">
                                    <i class="fas fa-save"></i> Simpan Data Masuk
                                </button>
                                <button type="reset" class="flex-1 py-4 bg-white border-2 border-slate-100 text-slate-500 rounded-2xl font-bold flex items-center justify-center gap-3 hover:bg-slate-50 transition-all">
                                    <i class="fas fa-sync-alt"></i> Reset Form
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-orange-50/50 rounded-[2rem] border border-orange-100 p-6">
                    <h3 class="flex items-center gap-2 text-orange-700 font-bold mb-4">
                        <i class="fas fa-info-circle"></i>
                        Informasi Parkir Masuk
                    </h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-xs text-orange-600/80 font-medium">
                            <i class="fas fa-check-circle mt-0.5"></i>
                            <span>Pastikan plat nomor terbaca dengan jelas</span>
                        </li>
                        <li class="flex items-start gap-2 text-xs text-orange-600/80 font-medium">
                            <i class="fas fa-check-circle mt-0.5"></i>
                            <span>Pilih jenis kendaraan sesuai kategori</span>
                        </li>
                        <li class="flex items-start gap-2 text-xs text-orange-600/80 font-medium">
                            <i class="fas fa-check-circle mt-0.5"></i>
                            <span>Waktu masuk akan tercatat otomatis</span>
                        </li>
                        <li class="flex items-start gap-2 text-xs text-orange-600/80 font-medium">
                            <i class="fas fa-exclamation-triangle mt-0.5"></i>
                            <span>Kendaraan yang belum keluar tidak bisa masuk lagi</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-6">
                    <h3 class="font-bold text-slate-800 mb-4 text-sm uppercase tracking-wider">Statistik Hari Ini</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Total Masuk</p>
                            <p class="text-2xl font-black text-orange-600">7</p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Mobil</p>
                            <p class="text-2xl font-black text-blue-500">3</p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Motor</p>
                            <p class="text-2xl font-black text-green-500">4</p>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] text-slate-400 font-bold uppercase">Waktu</p>
                            <p class="text-xl font-black text-slate-700">18:44</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-4">
                    <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2 px-2">
                        <i class="fas fa-bolt text-yellow-500"></i> Aksi Cepat
                    </h3>
                    <button class="w-full flex items-center justify-between p-4 rounded-2xl hover:bg-slate-50 transition-all group border border-transparent hover:border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center text-slate-500 group-hover:bg-orange-500 group-hover:text-white transition-all">
                                <i class="fas fa-th-large text-xs"></i>
                            </div>
                            <div class="text-left">
                                <p class="text-xs font-bold text-slate-700">Dashboard</p>
                                <p class="text-[9px] text-slate-400">Kembali ke dashboard utama</p>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-[10px] text-slate-300 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>