@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Surat Perjalanan Dinas</h6>
            </div>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('suratperjalanan.create') }}" class="btn btn-primary mb-3">
                    <i class="fa fa-plus"></i> Tambah
                </a>
                <hr>
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover mydatatable" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="25%">Nomor Surat</th>
                                <th width="15%">Tanggal Pergi</th>
                                <th width="15%">Tanggal Pulang</th>
                                <th width="15%">Tempat Berangkat</th>
                                {{-- <th width="20%">Pembebanan Anggaran</th> --}}
                                <th width="15%">Tanggal Surat</th>
                                <th width="15%">Anggaran</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratPerintahTugas as $suratTugas)
                                <tr>
                                    {{-- Kolom Nomor Surat --}}
                                    <td>
                                        @foreach ($suratTugas->staff as $staff)
                                            {{ $staff->pivot->nomor_surat }}
                                            @if (!$loop->last)
                                                , 
                                            @endif
                                        @endforeach
                                    </td>

                                    {{-- Tanggal Pergi --}}
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($suratTugas->tanggal_pergi)->format('d-m-Y') }}
                                    </td>

                                    {{-- Tanggal Pulang --}}
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($suratTugas->tanggal_pulang)->format('d-m-Y') }}
                                    </td>

                                    {{-- Tempat Berangkat --}}
                                    <td>
                                        {{ $suratTugas->tempatBerangkat->nama ?? 'Tidak Diketahui' }}
                                    </td>

                                    {{-- Pembebanan Anggaran --}}
                                    {{-- <td>{{ $suratTugas->pembebanan_anggaran }}</td> --}}

                                    {{-- Tanggal Surat --}}
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($suratTugas->tanggal_surat)->format('d-m-Y') }}
                                    </td>

                                    {{-- Anggaran --}}
                                    <td class="text-center">
                                        {{ number_format($suratTugas->suratPerjalananDinas->sum('anggaran'), 2) }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="text-center">
                                        <a href="{{ route('suratperjalanan.edit', $suratTugas->id) }}" 
                                           class="btn btn-xs btn-circle btn-success" 
                                           data-toggle="tooltip" 
                                           data-placement="top" 
                                           title="Edit Data">
                                           <i class="fa fa-pen"></i>
                                        </a>
                                        <form action="{{ route('suratperjalanan.destroy', $suratTugas->id) }}" 
                                              method="POST" 
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger btn-xs btn-circle" 
                                                    onclick="return confirm('Anda yakin ingin menghapus surat ini?')">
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
