@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Bagian</h6> <!-- Judul diubah -->
            </div>
            @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('bagians.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Bagian</a> <!-- Rute diubah -->
                <hr>
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover" id="dataBagian" width="100%" cellspacing="0"> <!-- ID tabel diubah -->
                        <thead>
                            <tr class="text-center">
                                <th width="50%">Nama Bagian</th> <!-- Diubah dari Nama Kota -->
                                <th width="30%">Deskripsi</th> <!-- Kolom Deskripsi ditambahkan -->
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bagians as $bagian) <!-- Variabel diubah -->
                            <tr>
                                <td class="text-center">{{ $bagian->nama }}</td> <!-- Diubah dari $kota menjadi $bagian -->
                                <td class="text-center">{{ $bagian->deskripsi }}</td> <!-- Menampilkan deskripsi bagian -->
                                <td class="text-center">
                                    <a href="{{ route('bagians.edit', $bagian->id) }}" 
                                        class="btn btn-xs btn-circle btn-success" 
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Edit Bagian">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <form action="{{ route('bagians.destroy', $bagian->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs btn-circle" onclick="return confirm('Anda yakin ingin menghapus bagian ini?')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
