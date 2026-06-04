@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Kategori</h6>
            </div>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('kategoris.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Kategori</a>
                <hr>
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover" id="dataKategori" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="70%">Nama Kategori</th>
                                <th width="30%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategoris as $kategori)
                            <tr>
                                <td class="text-center">{{ $kategori->nama_kategori }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kategoris.edit', $kategori->id) }}" 
                                        class="btn btn-xs btn-circle btn-success" 
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Edit Kategori">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <form action="{{ route('kategoris.destroy', $kategori->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs btn-circle" onclick="return confirm('Anda yakin ingin menghapus kategori ini?')">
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
