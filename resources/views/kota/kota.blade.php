@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Kota</h6>
            </div>
            @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('kotas.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Kota</a>
                <hr>
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover" id="dataKota" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="70%">Nama Kota</th>
                                <th width="30%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kotas as $kota)
                            <tr>
                                <td class="text-center">{{ $kota->nama }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kotas.edit', $kota->id) }}" 
                                        class="btn btn-xs btn-circle btn-success" 
                                        data-toggle="tooltip" 
                                        data-placement="top" 
                                        title="Edit Kota">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <form action="{{ route('kotas.destroy', $kota->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs btn-circle" onclick="return confirm('Anda yakin ingin menghapus kota ini?')">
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
