@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Stok Obat</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Form Input Stok Obat Baru</h3>
                        </div>

                        <form action="/obat/store" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama_obat">Nama Obat</label>
                                    <select name="nama_obat" id="nama_obat" class="form-control select2" required>
                                        <option value="" disabled selected>-- Pilih Obat dari Data Obat --</option>
                                        @foreach($master_obat as $mo)
                                            <option value="{{ $mo->nama_obat }}">{{ $mo->nama_obat }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="id_jenis">Jenis Obat</label>
                                    <select name="id_jenis" id="id_jenis" class="form-control select2">
                                        <option value="" disabled selected>-- Pilih Jenis Obat --</option>
                                        @foreach($jenis as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="stok">Stok</label>
                                    <input type="number" name="stok" id="stok" class="form-control" placeholder="0" required>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Simpan Data
                                </button>
                                <a href="/obat" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
