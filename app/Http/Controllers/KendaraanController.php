<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KendaraanController extends Controller
{
    public function kendaraan()
    {
        $data = "Adi";

        $kendaraan = DB::table('t_kendaraan')
            ->join('t_tarif', 't_kendaraan.id_tarif', '=', 't_tarif.id')
            ->select('t_kendaraan.*', 't_tarif.jenis_kendaraan', 't_tarif.tarif_per_jam')
            ->whereNull('t_kendaraan.status')
            ->get();

        return view('Kendaraan.kendaraan', [
            'data' => $data,
            'kendaraan' => $kendaraan
        ]);
    }

    public function show($id)
    {
        $cek = DB::table('t_kendaraan')->where('id', $id)->first();

        if (!$cek) {
            return redirect()->route('Kendaraan.kendaraan')
                ->with('error', 'Data kendaraan tidak ditemukan.');
        }

        $kendaraan = [
            'id' => $cek->id,
            'plat_kendaraan' => $cek->plat_kendaraan,
            'id_tarif' => $cek->id_tarif,
            'warna' => $cek->warna
        ];

        $tarif = DB::table('t_tarif')->get();

        return view('Kendaraan.form', [
            'kendaraan' => $kendaraan,
            'tarif' => $tarif
        ]);
    }

    public function create(Request $request)
    {
        $kendaraan = [
            'id' => '',
            'plat_kendaraan' => '',
            'id_tarif' => '',
            'warna' => '',
            'created_at' => now()
        ];

        $tarif = DB::table('t_tarif')->get();

        if ($request->input('id') != '') {
            $cek = DB::table('t_kendaraan')
                ->where('id', $request->input('id'))->first();

            $kendaraan = [
                'id' => $cek->id,
                'plat_kendaraan' => $cek->plat_kendaraan,
                'id_tarif' => $cek->id_tarif,
                'warna' => $cek->warna,
                'created_at' => now()
            ];
        }

        return view('Kendaraan.form', [
            'kendaraan' => $kendaraan,
            'tarif' => $tarif
        ]);
    }

    public function destroy($id)
    {
        $kendaraan = DB::table('t_kendaraan')->where('id', $id)->first();

        if ($kendaraan) {
            $plat = $kendaraan->plat_kendaraan;
            DB::table('t_kendaraan')->where('id', $id)->delete();

            $userId = auth()->user()->id;
            $this->logAktivitas($userId, "Hapus: {$plat}");
        }

        return redirect()->route('Kendaraan.kendaraan');
    }

    public function store(Request $request)
    {
        $data = [
            'plat_kendaraan' => $request->plat_kendaraan,
            'id_tarif' => $request->id_tarif,
            'warna' => $request->warna,
            'created_at' => now()
        ];

        $userId = auth()->user()->id;

        if ($request->filled('id')) {
            DB::table('t_kendaraan')
                ->where('id', $request->id)
                ->update($data);

            $this->logAktivitas($userId, "Edit: {$request->plat_kendaraan}");
        } else {
            DB::table('t_kendaraan')->insert($data);

            $this->logAktivitas($userId, "Tambah: {$request->plat_kendaraan}");
        }

        return redirect()->route('Kendaraan.kendaraan');
    }

    private function logAktivitas($id_user, $aktivitas)
    {
        DB::table('t_log_aktivitas')->insert([
            'id_user' => $id_user,
            'aktivitas' => $aktivitas,
            'waktu_aktivitas' => now()
        ]);
    }
}
