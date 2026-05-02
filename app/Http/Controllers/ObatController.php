<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;
use App\Models\JenisObat;
use App\Models\DataObat; // Tambahkan ini agar data master tersedia

class ObatController extends Controller
{
    public function index() {
        // Hapus 'data_obat' dari sini agar tidak error (sesuai image_cd67e8.png)
        $data = Obat::with('jenis')->get();
        return view('home.obat.index', compact('data'));
    }

    public function create()
    {
        $jenis = JenisObat::all();
        $master_obat = DataObat::all(); // Ambil data dari master DataObat

        // Kirim $master_obat ke view
        return view('home.obat.create', compact('jenis', 'master_obat'));
    }

    public function store(Request $request)
    {
        Obat::create([
            'nama_obat' => $request->nama_obat,
            'id_jenis' => $request->id_jenis,
            'stok' => $request->stok
        ]);
        return redirect('/obat')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Obat::find($id);
        $jenis = JenisObat::all();
        $master_obat = DataObat::all(); // Tambahkan agar dropdown muncul saat edit

        return view('home.obat.edit', compact('data', 'jenis', 'master_obat'));
    }

    public function update(Request $request, $id)
    {
        $data = Obat::find($id);
        $data->update([
            'nama_obat' => $request->nama_obat,
            'id_jenis' => $request->id_jenis,
            'stok' => $request->stok
        ]);
        return redirect('/obat')->with('success', 'Data berhasil diupdate');
    }

    public function cetak()
    {
        $data = \App\Models\Obat::all();

        if ($data->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data obat yang bisa dicetak!');
        }
        return view('home.cetak_struk.index', compact('data'));
    }

    public function destroy($id)
    {
        Obat::destroy($id);
        return redirect('/obat')->with('success', 'Data berhasil dihapus');
    }
}
