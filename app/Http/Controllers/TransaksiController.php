<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Midtrans\Snap;
use Midtrans\Config;

class TransaksiController extends Controller
{
    public function dashboard()
    {
        // Ambil area
        $area = DB::table('t_area')
            ->get();

        $kendaraanTersedia = DB::table('t_kendaraan')
            ->join('t_tarif', 't_kendaraan.id_tarif', '=', 't_tarif.id')
            ->whereNull('t_kendaraan.status')
            ->select('t_kendaraan.id', 't_kendaraan.plat_kendaraan', 't_tarif.jenis_kendaraan')
            ->get();

        // Transaksi
        $transaksi = DB::table('t_transaksi')
            ->join('t_kendaraan', 't_transaksi.id_kendaraan', '=', 't_kendaraan.id')
            ->join('t_tarif', 't_transaksi.id_tarif', '=', 't_tarif.id')
            ->join('t_area', 't_transaksi.id_area', '=', 't_area.id')
            ->select(
                't_transaksi.*',
                't_kendaraan.plat_kendaraan',
                't_tarif.jenis_kendaraan',
                't_tarif.tarif_per_jam',
                't_area.nama_area'
            )
            ->get();

        // Terisi per area
        $terisiPerArea = DB::table('t_transaksi')
            ->select('id_area', DB::raw('COUNT(*) as terisi'))
            ->where('status', 'parkir')
            ->groupBy('id_area')
            ->pluck('terisi', 'id_area');

        return view('Transaksi.transaksi', compact(
            'kendaraanTersedia',
            'area',
            'transaksi',
            'terisiPerArea'
        ));
    }

    public function masuk(Request $request)
    {
        $cekParkir = DB::table('t_transaksi')
            ->where('id_kendaraan', $request->id_kendaraan)
            ->where('status', 'parkir')
            ->first();

        if ($cekParkir) return back()->with('error', 'Kendaraan ini sedang parkir!');

        $kendaraan = DB::table('t_kendaraan')->where('id', $request->id_kendaraan)->first();

        DB::table('t_kendaraan')->where('id', $kendaraan->id)->update([
            'status' => 'parkir'
        ]);

        // 🔥 ambil shift dari user login
        $shift = auth()->user()->shift;

        DB::table('t_transaksi')->insert([
            'id_kendaraan' => $kendaraan->id,
            'id_tarif' => $kendaraan->id_tarif,
            'waktu_masuk' => now(),
            'status' => 'parkir',
            'id_user' => Auth::id() ?? null,
            'id_area' => $request->id_area,
            'shift' => $shift // 🔥 simpan shift
        ]);

        // Log aktivitas
        DB::table('t_log_aktivitas')->insert([
            'id_user' => Auth::id(),
            'aktivitas' => "Masuk: {$kendaraan->plat_kendaraan}",
            'waktu_aktivitas' => now()
        ]);

        return back()->with('success', 'Kendaraan berhasil masuk.');
    }

    public function keluar($id)
    {
        $transaksi = DB::table('t_transaksi')->where('id', $id)->first();
        if (!$transaksi) {
            return response()->json(['error' => 'Transaksi tidak ditemukan'], 404);
        }

        $waktu_keluar = now();
        $tarif = DB::table('t_tarif')->where('id', $transaksi->id_tarif)->first();

        $diffDetik = strtotime($waktu_keluar) - strtotime($transaksi->waktu_masuk);
        $totalMenit = ceil($diffDetik / 60);

        $jam = floor($totalMenit / 60);
        $menit = $totalMenit % 60;
        $durasiText = $jam . ' jam ' . $menit . ' menit';
        $tarifPerMenit = $tarif->tarif_per_jam / 60;
        $biaya_total = $totalMenit * $tarifPerMenit;

        DB::table('t_transaksi')->where('id', $id)->update([
            'waktu_keluar' => $waktu_keluar,
            'durasi_jam' => $jam,
            'durasi_menit' => $menit,
            'durasi' => $durasiText,
            'status' => 'keluar',
            'biaya_total' => round($biaya_total)
        ]);

        $kendaraan = DB::table('t_kendaraan')->where('id', $transaksi->id_kendaraan)->first();

        // Log aktivitas keluar
        $userId = Auth::id() ?? null;
        DB::table('t_log_aktivitas')->insert([
            'id_user' => $userId,
            'aktivitas' => "Keluar: {$kendaraan->plat_kendaraan}",
            'waktu_aktivitas' => now()
        ]);

        return response()->json([
            'success' => true,
            'biaya_total' => round($biaya_total),
            'durasi' => $durasiText
        ]);
    }

    public function bayar($id)
    {
        $transaksi = DB::table('t_transaksi')->where('id', $id)->first();

        if (!$transaksi) {
            return response()->json(['error' => 'Transaksi tidak ditemukan'], 404);
        }

        // 🔥 CEGAH DOUBLE BAYAR
        if ($transaksi->status !== 'keluar') {
            return response()->json(['error' => 'Transaksi belum bisa dibayar'], 400);
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $transaction = [
            'transaction_details' => [
                'order_id' => 'TX-' . $transaksi->id,
                'gross_amount' => round($transaksi->biaya_total),
            ],
            'customer_details' => [
                'first_name' => 'Pengunjung',
                'email' => 'pengunjung@example.com',
            ],
        ];

        $snapToken = Snap::getSnapToken($transaction);

        return response()->json(['snapToken' => $snapToken]);
    }

    public function bayarSukses($id)
    {
        $transaksi = DB::table('t_transaksi')->where('id', $id)->first();

        if (!$transaksi) {
            return response()->json(['error' => 'Transaksi tidak ditemukan'], 404);
        }

        if ($transaksi->status !== 'keluar') {
            return response()->json(['error' => 'Sudah diproses'], 400);
        }

        DB::table('t_kendaraan')->where('id', $transaksi->id_kendaraan)->update([
            'status' => 'selesai'
        ]);

        $kendaraan = DB::table('t_kendaraan')->where('id', $transaksi->id_kendaraan)->first();
        $tarif = DB::table('t_tarif')->where('id', $transaksi->id_tarif)->first();
        $area = DB::table('t_area')->where('id', $transaksi->id_area)->first();

        DB::table('t_riwayat')->insert([
            'id_transaksi' => $transaksi->id,
            'plat_kendaraan' => $kendaraan->plat_kendaraan,
            'jenis_kendaraan' => $tarif->jenis_kendaraan,
            'nama_area' => $area->nama_area,
            'waktu_masuk' => $transaksi->waktu_masuk,
            'waktu_keluar' => $transaksi->waktu_keluar,
            'durasi' => $transaksi->durasi,
            'biaya_total' => $transaksi->biaya_total,

            'uang_dibayar' => $transaksi->biaya_total,
            'kembalian' => 0,

            'id_user' => $transaksi->id_user,

            // 🔥 ambil dari transaksi (BEST PRACTICE)
            'shift' => $transaksi->shift,

            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'midtrans',
            'created_at' => now()
        ]);

        DB::table('t_transaksi')->where('id', $id)->delete();

        return response()->json(['success' => true]);
    }

    public function bayarCash(Request $request, $id)
    {
        $transaksi = DB::table('t_transaksi')->where('id', $id)->first();

        if (!$transaksi) {
            return response()->json(['error' => 'Transaksi tidak ditemukan'], 404);
        }

        if ($transaksi->status !== 'keluar') {
            return response()->json(['error' => 'Transaksi belum bisa dibayar'], 400);
        }

        if ($request->uang_dibayar < $transaksi->biaya_total) {
            return response()->json(['error' => 'Uang kurang'], 400);
        }

        $kembalian = $request->uang_dibayar - $transaksi->biaya_total;

        DB::table('t_kendaraan')->where('id', $transaksi->id_kendaraan)->update([
            'status' => 'selesai'
        ]);

        $kendaraan = DB::table('t_kendaraan')->where('id', $transaksi->id_kendaraan)->first();
        $tarif = DB::table('t_tarif')->where('id', $transaksi->id_tarif)->first();
        $area = DB::table('t_area')->where('id', $transaksi->id_area)->first();

        DB::table('t_riwayat')->insert([
            'id_transaksi' => $transaksi->id,
            'plat_kendaraan' => $kendaraan->plat_kendaraan,
            'jenis_kendaraan' => $tarif->jenis_kendaraan,
            'nama_area' => $area->nama_area,
            'waktu_masuk' => $transaksi->waktu_masuk,
            'waktu_keluar' => $transaksi->waktu_keluar,
            'durasi' => $transaksi->durasi,
            'biaya_total' => $transaksi->biaya_total,

            'uang_dibayar' => $request->uang_dibayar,
            'kembalian' => $kembalian,

            'id_user' => $transaksi->id_user,

            // 🔥 ambil dari transaksi
            'shift' => $transaksi->shift,

            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => 'cash',
            'created_at' => now()
        ]);

        DB::table('t_transaksi')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'kembalian' => $kembalian
        ]);
    }

    public function struk($id)
    {
        $data = DB::table('t_riwayat')->where('id_transaksi', $id)->first();

        if (!$data) {
            return "Data tidak ditemukan";
        }

        $petugas = Auth::user(); // ambil petugas login

        return view('Transaksi.struk', compact('data', 'petugas'));
    }
}
