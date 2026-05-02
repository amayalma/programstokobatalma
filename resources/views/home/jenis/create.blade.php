@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Jenis Obat</h1>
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
                            <h3 class="card-title">Form Input Jenis Obat Baru</h3>
                        </div>
                        
                        <form action="/jenis_obat/store" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama_jenis">Nama Jenis</label>
                                    <input type="text" name="nama_jenis" id="nama_jenis" class="form-control" placeholder="Masukkan nama jenis" required>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Simpan Data
                                </button>
                                <a href="/jenis_obat" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection