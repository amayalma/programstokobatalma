@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="card">
        <div class="card-header"><h3>Edit Jenis Obat</h3></div>
        <form action="/jenis_obat/update/{{ $data->id }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label>Nama Jenis</label>
                    <input type="text" name="nama_jenis" class="form-control" value="{{ $data->nama_jenis }}" required>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection