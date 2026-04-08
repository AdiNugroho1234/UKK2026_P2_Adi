<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TarifController extends Controller
{
    public function tarif()
    {
        $data = "Adi";
        $tarif = DB::table('t_tarif')->get();

        return view('Tarif.tarif', ['data' => $data, 'tarif' => $tarif]);
    }

    public function show($id)
    {
        $cek = DB::table('t_tarif')->where('id', $id)->first();

        if (!$cek) {
            return redirect()->route('tarif.tarif')->with('error', 'Data tarif tidak ditemukan.');
        }

        $tarif = [
            'id' => $cek->id,
            'jenis_kendaraan' => $cek->jenis_kendaraan,
            'tarif_per_jam' => $cek->tarif_per_jam
        ];

        return view('formView', ['tarif' => $tarif]);
    }

    public function create(Request $request)
    {
        $tarif = [
            'id' => '',
            'jenis_kendaraan' => '',
            'tarif_per_jam' => ''
        ];
        if ($request->input('id') != '') {
            $cek = DB::table('t_tarif')->where('id', $request->input('id'))->first();
            $tarif = [
                'id' => $cek->id,
                'jenis_kendaraan' => $cek->jenis_kendaraan,
                'tarif_per_jam' => $cek->tarif_per_jam
            ];
        }
        return view('Tarif.create', ['tarif' => $tarif]);
    }

    public function destroy($id)
    {
        DB::table('t_tarif')->where('id', $id)->delete();
        return redirect()->route('Tarif.tarif');
    }

    public function store(Request $request)
    {
        $data = [
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam,
        ];

        if ($request->filled('id')) {
            DB::table('t_tarif')->where('id', $request->id)->update($data);
        } else {
            DB::table('t_tarif')->insert($data);
        }

        return redirect()->route('Tarif.tarif');
    }
}
