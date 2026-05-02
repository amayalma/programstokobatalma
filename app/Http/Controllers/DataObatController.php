<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataObat; 
use App\Models\JenisObat;

class DataObatController extends Controller
{
    public function index() {
        $data = DataObat::with('jenis')->get(); 
        return view('home.data_obat.index', compact('data'));
    }

    public function create()
    {
        $jenis = JenisObat::all();
        return view('home.data_obat.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        DataObat::create([
            'nama_obat' => $request->nama_obat,
            'id_jenis' => $request->id_jenis, 
        ]);

        return redirect('/data_obat')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $data = DataObat::find($id);
        $jenis = JenisObat::all();
        return view('home.data_obat.edit', compact('data', 'jenis'));
    }

    public function update(Request $request, $id)
    {
        $data = DataObat::find($id);
        $data->update([
            'nama_obat' => $request->nama_obat,
            'id_jenis' => $request->id_jenis, 
        ]);

        return redirect('/data_obat')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        DataObat::destroy($id);
        return redirect('/data_obat')->with('success', 'Data berhasil dihapus');
    }
}