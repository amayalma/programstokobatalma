@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Manajemen Obat</h1>
                </div>
            </div>
        </div>
    </div>
<section class="content">
    <div class="container-fluid">
        <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Obat</h3>
                    <div class="card-tools">
                        <a href="/data_obat/create" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Data
                        </a>
                    </div>
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered m-0">
                        <thead class="text-center" style="background-color:#f8f9fa;">
                            <tr>
                                <th style="width: 60px">No</th>
                                <th>Nama Obat</th>
                                <th>Jenis</th>
                                <th style="width: 150px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>

                                <td>{{ $item->nama_obat }}</td>

                                <td class="text-center">
                                    {{ $item->jenis->nama_jenis ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <a href="/data_obat/edit/{{ $item->id }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="/data_obat/delete/{{ $item->id }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    Data belum ada
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</section>
</div>
@endsection
