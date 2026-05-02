@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data Obat</h1>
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
                            <h3 class="card-title">Form Perubahan Data: <strong>{{ $data->nama_obat }}</strong></h3>
                        </div>
                        
                        <form action="/obat/update/{{ $data->id }}" method="POST">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nama_obat">Nama Obat</label>
                                    <input type="text" name="nama_obat" id="nama_obat" value="{{ $data->nama_obat }}" class="form-control" placeholder="Masukkan nama obat" required>
                                </div>

                                <div class="form-group">
                                    <label for="id_jenis">Jenis Obat</label>
                                    <select name="id_jenis" id="id_jenis" class="form-control select2">
                                        @foreach($jenis as $j)
                                            <option value="{{ $j->id }}" {{ $data->id_jenis == $j->id ? 'selected' : '' }}>
                                                {{ $j->nama_jenis }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="stok">Stok</label>
                                    <input type="number" name="stok" id="stok" value="{{ $data->stok }}" class="form-control" placeholder="0" required>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Simpan Perubahan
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