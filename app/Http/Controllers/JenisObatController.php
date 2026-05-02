<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisObat;
use App\Models\DataObat; 

class JenisObatController extends Controller {
    
    public function index() {
        $data = JenisObat::all();
        return view('home.jenis.index', compact('data'));
    }

    public function create() {
        return view('home.jenis.create');
    }

    public function store(Request $request) {
        $request->validate(['nama_jenis' => 'required']);
        JenisObat::create(['nama_jenis' => $request->nama_jenis]);
        return redirect('/jenis_obat')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id) {
        $data = JenisObat::find($id);
        return view('home.jenis.edit', compact('data'));
    }

    public function update(Request $request, $id) {
        $request->validate(['nama_jenis' => 'required']);
        $data = JenisObat::find($id);
        $data->update(['nama_jenis' => $request->nama_jenis]);
        return redirect('/jenis_obat')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = JenisObat::findOrFail($id);
        $data->delete();
        return redirect('/jenis_obat')->with('success', 'Data berhasil dihapus');
    }
}