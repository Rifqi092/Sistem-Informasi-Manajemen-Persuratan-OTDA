@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tabel Surat Keluar</h6>
            </div>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card-body px-3 pt-3 pb-3">
                <a href="{{ route('suratkeluar.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah</a>

                <a style="margin-left:10px " href="{{ route('suratkeluar.create') }}" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fa fa-print"></i> Print</a>
                <hr>
                <div class="table-responsive t-4">
  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Cetak Rekap</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
           <form action="{{ route('suratkeluar.print') }}" method="POST">
            @csrf
            <div>
                <label for="kategori" class="form-label">Filter Berdasarkan Kategori</label>
                <select id="kategori" name="kategori" class="form-control">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                </select>
            </div>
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
                    <table class="table table-bordered table-hover" id="dataKeluar" width="100%" cellspacing="0">
                        <thead>
                            <tr class="text-center">
                                <th width="5%">No</th>
                                <th width="5%">Tanggal Keluar</th>
                                <th width="15%">Nomor Surat</th>
                                <th width="5%">Tanggal Surat</th>
                                <th width="14%">Tujuan</th> 
                                <th width="10%">Alamat</th> 
                                <th width="15%">Kategori</th>
                                <th width="25%">Perihal</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratKeluars as $index => $surat) 
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($surat->tanggal_keluar)->format('d-m-Y') }}</td>
                                    <td class="text-center">{{ $surat->nomor_surat }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</td>
                                    <td class="text-center">{{ $surat->kepada }}</td>
                                    <td class="text-center">{{ $surat->kota ? $surat->kota->nama : 'Tidak Diketahui' }}</td>
                                    <td class="text-center">{{ $surat->kategori ? $surat->kategori->nama_kategori : 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->perihal }}</td>
                                    <td class="text-center">
                                        <a href="{{ asset('storage/' . $surat->file_surat) }}" 
                                           class="btn btn-xs btn-circle btn-info" 
                                           target="_blank" 
                                           data-toggle="tooltip" 
                                           data-placement="top" 
                                           title="Preview PDF">
                                           <i class="fa fa-eye"></i>
                                       </a>
                                       <a href="{{ route('suratkeluar.edit', $surat->id) }}" 
                                          class="btn btn-xs btn-circle btn-success" 
                                          data-toggle="tooltip" 
                                          data-placement="top" 
                                          title="Edit Data">
                                           <i class="fa fa-pen"></i>
                                       </a>
                                       <a href="{{ route('suratkeluar.cetak-amplop', $surat->id) }}" 
                                          class="btn btn-xs btn-circle btn-warning" 
                                          data-toggle="tooltip" 
                                          data-placement="top" 
                                          title="Cetak Amplop">
                                           <i class="fa fa-print"></i>
                                       </a>
                                       <form action="{{ route('suratkeluar.destroy', $surat->id) }}" method="POST" style="display: inline;">
                                           @csrf
                                           @method('DELETE')
                                           <button type="submit" class="btn btn-danger btn-xs btn-circle" onclick="return confirm('Anda yakin ingin menghapus surat ini?')">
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
