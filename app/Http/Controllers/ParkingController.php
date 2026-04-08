<?php

namespace App\Http\Controllers;

use App\Models\Parking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ParkingController extends Controller
{
    public function dashboard()
    {
        $aktif = Parking::where('status', 'Aktif')->orderBy('waktu_masuk', 'desc')->get();

        $stats = [
            'total'    => $aktif->count(),
            'mobil'    => $aktif->where('jenis_kendaraan', 'Mobil')->count(),
            'motor'    => $aktif->where('jenis_kendaraan', 'Motor')->count(),
            'tersedia' => 100 - $aktif->count(),
        ];


        return view('dashboard', compact('aktif', 'stats'));
    }

    public function masukPage()
    {
        $today = Carbon::today();
        $statsHariIni = [
            'total' => Parking::whereDate('created_at', $today)->count(),
            'mobil' => Parking::whereDate('created_at', $today)->where('jenis_kendaraan', 'Mobil')->count(),
            'motor' => Parking::whereDate('created_at', $today)->where('jenis_kendaraan', 'Motor')->count(),
        ];
        return view('masuk', compact('statsHariIni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:15',
            'jenis_kendaraan' => 'required|in:Mobil,Motor',
        ]);

        $cek = Parking::where('plat_nomor', $request->plat_nomor)->where('status', 'Aktif')->first();
        if ($cek) {
            return redirect()->back()->with('error', 'Kendaraan ini masih berada di area parkir!');
        }

        Parking::create([
            'plat_nomor' => strtoupper($request->plat_nomor),
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'waktu_masuk' => Carbon::now(),
            'status' => 'Aktif'
        ]);

        return redirect()->route('dashboard')->with('success', 'Kendaraan berhasil masuk!');
    }
}
