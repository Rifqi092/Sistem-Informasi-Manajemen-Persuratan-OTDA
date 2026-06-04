@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Staff</h6>
            </div>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('staffs.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</a>
                <hr>
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover" id="dataStaff" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="20%">Nama</th>
                                <th width="20%">Email</th>
                                <th width="10%">Nomor HP</th>
                                <th width="10%">NIP</th>
                                <th width="15%">Bagian</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($staffs as $staff)
                                <tr>
                                    <td>{{ $staff->nama }}</td>
                                    <td>{{ $staff->email }}</td>
                                    <td class="text-center">{{ $staff->nomor_hp }}</td>
                                    <td class="text-center">{{ $staff->nip ?? '-' }}</td>
                                    <td>{{ $staff->bagian ? $staff->bagian->nama : '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('staffs.edit', $staff->id) }}"
                                            class="btn btn-xs btn-circle btn-success" data-toggle="tooltip"
                                            data-placement="top" title="Edit Data">
                                            <i class="fa fa-pen"></i>
                                        </a>
                                        <form action="{{ route('staffs.destroy', $staff->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-xs btn-circle"
                                                onclick="return confirm('Anda yakin ingin menghapus staff ini?')">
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