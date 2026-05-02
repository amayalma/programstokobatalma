@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <div class="card">
        <div class="card-header">
            <h3>Edit Data Obat</h3>
        </div>

        <div class="card-body">
            <form action="/data_obat/update/{{ $data->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Obat</label>
                    <input type="text" name="nama_obat" class="form-control" value="{{ $data->nama_obat }}">
                </div>

                <div class="form-group">
                    <label>Jenis Obat</label>
                    <select name="id_jenis" class="form-control">
                        @foreach($jenis as $j)
                            <option value="{{ $j->id }}" {{ $data->id_jenis == $j->id ? 'selected' : '' }}>
                                {{ $j->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection