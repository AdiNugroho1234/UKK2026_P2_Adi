<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AreaController extends Controller
{
    public function area()
    {
        $data = "Adi";

        // Ambil semua area
        $area = DB::table('t_area')->get();

        // Hitung jumlah kendaraan yang masih parkir per area
        $terisiPerArea = DB::table('t_transaksi')
            ->select('id_area', DB::raw('COUNT(*) as terisi'))
            ->where('status', 'parkir')  // pastikan status persis 'parkir'
            ->groupBy('id_area')
            ->pluck('terisi', 'id_area'); // hasil: [id_area => terisi]

        return view('Area.area', [
            'data' => $data,
            'area' => $area,
            'terisiPerArea' => $terisiPerArea
        ]);
    }

    public function show($id)
    {
        $cek = DB::table('t_area')->where('id', $id)->first();

        if (!$cek) {
            return redirect()->route('Area.area')->with('error', 'Data area tidak ditemukan.');
        }

        $area = [
            'id' => $cek->id,
            'nama_area' => $cek->nama_area,
            'kapasitas' => $cek->kapasitas
        ];

        return view('form', ['area' => $area]);
    }

    public function create(Request $request)
    {
        $area = [
            'id' => '',
            'nama_area' => '',
            'kapasitas' => ''
        ];
        if ($request->input('id') != '') {
            $cek = DB::table('t_area')->where('id', $request->input('id'))->first();
            $area = [
                'id' => $cek->id,
                'nama_area' => $cek->nama_area,
                'kapasitas' => $cek->kapasitas
            ];
        }
        return view('Area.form', ['area' => $area]);
    }

    public function destroy($id)
    {
        DB::table('t_area')->where('id', $id)->delete();
        return redirect()->route('Area.area');
    }

    public function store(Request $request)
    {
        $data = [
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
        ];

        if ($request->filled('id')) {
            DB::table('t_area')->where('id', $request->id)->update($data);
        } else {
            DB::table('t_area')->insert($data);
        }

        return redirect()->route('Area.area');
    }
}
