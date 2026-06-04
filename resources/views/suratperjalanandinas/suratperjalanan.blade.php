@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6 >Tabel Surat Perjalanan Dinas</h6>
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
           <form action="{{ route('suratperjalanan.print') }}" method="POST">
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
                <div class="table-responsive t-4">
                    <table class="table table-bordered table-hover mydatatable text-center" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                
                          <th width="5%">No</th>
                                <th width="20%">Nomor Surat</th>
                                <th width="40%">Perihal</th>
                                <th width="10%">Tujuan</th>
                                <th width="20%">Tanggal Pergi - Pulang</th>
                                {{-- <th width="10%">Lama (Hari)</th> --}}
                                <th class="text-wrap" width="10%">Tempat Berangkat</th>
                                {{-- <th class="text-wrap" width="20%">Pembebanan Anggaran</th> --}}
                                <th width="15%">Anggaran</th>
                                <th width="15%">Tanggal Surat</th>
                                <th width="30%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratPerjalanan as $index => $perjalanan)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    {{-- Tampilkan nomor surat --}}
                                    <td>
                                        {{ $perjalanan->nomor_surat }}
                                    </td>
                                    
                                    {{-- Tampilkan perihal dari Surat Perintah Tugas --}}
                                    <td class="text-wrap">
                                        {{ $perjalanan->suratPerintahTugas->perihal }}
                                    </td>

                                    {{-- Tampilkan tujuan dari Surat Perintah Tugas --}}
                                    <td>
                                        {{ $perjalanan->suratPerintahTugas->tujuan->nama }}
                                    </td>

                                    {{-- Tampilkan tanggal pergi dan pulang dalam satu kolom --}}
                                    <td>
                                        {{ \Carbon\Carbon::parse($perjalanan->tanggal_pergi)->format('d-m-Y') }} - 
                                        {{ \Carbon\Carbon::parse($perjalanan->tanggal_pulang)->format('d-m-Y') }}
                                    </td>

                                    {{-- Tampilkan lama perjalanan dalam hari --}}
                                    {{-- <td>
                                        {{ $perjalanan->lama_berangkat }} Hari
                                    </td> --}}

                                    {{-- Tampilkan tempat berangkat --}}
                                    <td>
                                        {{  $perjalanan->kota->nama }}
                                    </td>

                                    {{-- Tampilkan pembebanan anggaran --}}
                                    {{-- <td>
                                        {{ $perjalanan->pembebanan_anggaran }}
                                    </td> --}}

                                    {{-- Tampilkan anggaran --}}
                                    <td>
                                        Rp. {{ number_format($perjalanan->anggaran, 2) }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($perjalanan->tanggal_surat)->format('d-m-Y') }} 
                                    </td>

                                    {{-- Tampilkan aksi --}}
                                    <td >
                                        {{-- Tombol edit --}}
                                        <a href="{{ route('suratperjalanan.edit', $perjalanan->id) }}" 
                                           class="btn btn-xs btn-circle btn-success" 
                                           data-toggle="tooltip" 
                                           data-placement="top" 
                                           title="Edit Data">
                                           <i class="fa fa-pen"></i>
                                        </a>

                                        {{-- Tombol hapus --}}
                                        <form action="{{ route('suratperjalanan.destroy', $perjalanan->id) }}" 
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

                                        <a href="{{ route('suratperjalanan.show', $perjalanan->id) }}" 
                                            class="btn btn-xs btn-circle btn-info" 
                                            data-toggle="tooltip" 
                                            data-placement="top" 
                                            title="Lihat Detail">
                                            <i class="fa fa-info-circle"></i>
                                         </a>

                                        {{-- Preview file kwitansi --}}
                                        {{-- @if ($perjalanan->file_kwitansi)
                                            <a href="{{ asset('storage/' . $perjalanan->file_kwitansi) }}" 
                                               class="btn btn-xs btn-circle btn-info" 
                                               target="_blank" 
                                               data-toggle="tooltip" 
                                               data-placement="top" 
                                               title="Preview Kwitansi">
                                               <i class="fa fa-eye"></i>
                                            </a>
                                        @endif --}}

                                        {{-- Preview file surat --}}
                                        {{-- @if ($perjalanan->file_surat)
                                            <a href="{{ asset('storage/' . $perjalanan->file_surat) }}" 
                                               class="btn btn-xs btn-circle btn-warning" 
                                               target="_blank" 
                                               data-toggle="tooltip" 
                                               data-placement="top" 
                                               title="Preview Surat">
                                               <i class="fa fa-eye"></i>
                                            </a>
                                        @endif --}}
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
