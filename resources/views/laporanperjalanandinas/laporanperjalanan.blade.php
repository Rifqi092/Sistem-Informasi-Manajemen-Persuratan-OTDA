@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Laporan Surat Perjalanan Dinas</h6>
            </div>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif   
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('laporansurat.create') }}" class="btn btn-primary mb-3">
                    <i class="fa fa-plus"></i> Tambah
                </a>
                <a style="margin-left:10px "class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fa fa-print"></i> Print</a>
                <hr>
                   <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Cetak Rekap</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
           <form action="{{ route('laporansurat.print') }}" method="POST">
            @csrf
            
            <div>
                <label for="bulan_surat" class="form-label">Filter Berdasarkan Bulan</label>
                <input type="month" name="bulan_surat" class="form-control" value="{{ old('tanggal_surat') }}">
            </div>
            <button style="margin-top:10px" type="submit" class="btn btn-success">Print</button>
           </form>
        </div>
        
        {{-- <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div> --}}
      </div>
    </div>
  </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mydatatable" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="5%">No</th>
                                <th width="10%">Nomor Perintah Tugas</th>
                                <th width="30%">Perihal</th>
                                <th width="10%">Nomor Surat Perjalanan Dinas</th>
                                {{-- <th width="30%">Output</th> --}}
                                <th width="40%">Manfaat (Outcome)</th>
                                <th width="10%">Tanggal Surat</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporanSurat as $index => $laporan)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    {{-- Nomor Surat Perintah Tugas --}}
                                    <td>
                                        {{ $laporan->suratPerjalananDinas->suratPerintahTugas->nomor_surat }}
                                    </td>
                                    
                                    {{-- Perihal --}}
                                    <td class="text-wrap">
                                        {{ $laporan->suratPerjalananDinas->suratPerintahTugas->perihal }}
                                    </td>

                                    {{-- Nomor Surat Perjalanan Dinas --}}
                                    <td>
                                        {{ $laporan->suratPerjalananDinas->nomor_surat }}
                                    </td>

                                    {{-- Output
                                    <td style="word-wrap:break-word; white-space:normal">
                                        {!! $laporan->output !!}
                                    </td> --}}

                                    {{-- Outcome --}}
                                    <td style="word-wrap:break-word; white-space:normal">
                                        {{ Str::limit($laporan->outcome, 150, '...') }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($laporan->tanggal_surat)->format('d-m-Y') }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td>
                                        {{-- Tombol lihat detail --}}
                                        <a href="{{ route('laporansurat.show', $laporan->id) }}" 
                                           class="btn btn-xs btn-circle btn-info" 
                                           data-toggle="tooltip" 
                                           data-placement="top" 
                                           title="Lihat Detail">
                                           <i class="fa fa-info-circle"></i>
                                        </a>
                                        
                                        <a href="{{ route('laporansurat.edit', $laporan->id) }}" 
                                            class="btn btn-xs btn-circle btn-success" 
                                            data-toggle="tooltip" 
                                            data-placement="top" 
                                            title="Lihat Detail">
                                            <i class="fa fa-pen"></i>
                                         </a>

                                        {{-- Tombol hapus --}}
                                        <form action="{{ route('laporansurat.destroy', $laporan->id) }}" 
                                              method="POST" 
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger btn-xs btn-circle" 
                                                    onclick="return confirm('Anda yakin ingin menghapus laporan ini?')">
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
