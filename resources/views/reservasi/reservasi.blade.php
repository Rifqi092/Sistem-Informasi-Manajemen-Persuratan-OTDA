@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Reservasi Aula</h6>
            </div>
            @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('reservasis.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah Reservasi</a>
                <hr>
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover" id="dataReservasi" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="30%">Nama Bagian</th>
                                <th width="40%">Perihal Rapat</th>
                                <th width="20%">Tanggal</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservasis as $reservasi)
                            <tr>
                                <td class="text-center">{{ $reservasi->bagian->nama }}</td>
                                <td>{{ $reservasi->perihal_rapat }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($reservasi->tanggal)->format('d-m-Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('reservasis.edit', $reservasi->id) }}" 
                                       class="btn btn-xs btn-circle btn-success" 
                                       data-toggle="tooltip" 
                                       data-placement="top" 
                                       title="Edit Data">
                                        <i class="fa fa-pen"></i>
                                    </a>
                                    <form action="{{ route('reservasis.destroy', $reservasi->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs btn-circle" onclick="return confirm('Anda yakin ingin menghapus reservasi ini?')">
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
