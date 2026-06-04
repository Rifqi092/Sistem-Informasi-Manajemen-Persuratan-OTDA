@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4 shadow-lg rounded-lg border-0">
            <div class="card-body text-center py-5">
                <h1 class="display-4 text-primary font-weight-bold">Selamat Datang, Pimpinan</h1>
                <p class="lead text-secondary mt-3">
                    Anda memiliki akses untuk melihat data surat masuk, surat keluar, surat perintah tugas, surat perjalanan dinas, dan laporan surat perjalanan dinas.
                </p>
                <hr class="my-4">
                <p class="text-muted">
                    "Efisiensi dan manajemen yang baik adalah dasar keberhasilan organisasi."
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <!-- Statistik Surat -->
    <div class="col-md-2 d-flex">
        <div class="card shadow-lg rounded-lg bg-info text-white w-100">
            <div class="card-body text-center">
                <h5 class="card-title font-weight-bold">Surat Masuk</h5>
                <h2 class="font-weight-bold">{{ $suratMasuks->count() }}</h2>
                <p>Total surat masuk</p>
            </div>
        </div>
    </div>
    <div class="col-md-2 d-flex">
        <div class="card shadow-lg rounded-lg bg-success text-white w-100">
            <div class="card-body text-center">
                <h5 class="card-title font-weight-bold">Surat Keluar</h5>
                <h2 class="font-weight-bold">{{ $suratKeluars->count() }}</h2>
                <p>Total surat keluar</p>
            </div>
        </div>
    </div>
    <div class="col-md-2 d-flex">
        <div class="card shadow-lg rounded-lg bg-warning text-white w-100">
            <div class="card-body text-center">
                <h5 class="card-title font-weight-bold">Surat Perintah Tugas</h5>
                <h2 class="font-weight-bold">{{ $suratPerintahTugas->count() }}</h2>
                <p>Total surat tugas</p>
            </div>
        </div>
    </div>
    <div class="col-md-2 d-flex">
        <div class="card shadow-lg rounded-lg bg-danger text-white w-100">
            <div class="card-body text-center">
                <h5 class="card-title font-weight-bold">Surat Perjalanan Dinas</h5>
                <h2 class="font-weight-bold">{{ $suratPerjalanan->count() }}</h2>
                <p>Total surat perjalanan</p>
            </div>
        </div>
    </div>
    <div class="col-md-2 d-flex">
        <div class="card shadow-lg rounded-lg bg-primary text-white w-100">
            <div class="card-body text-center">
                <h5 class="card-title font-weight-bold">Laporan Surat Perjalanan Dinas</h5>
                <h2 class="font-weight-bold">{{ $laporanSurat->count() }}</h2>
                <p>Total laporan surat perjalanan dinas</p>
            </div>
        </div>
    </div>
</div>




<!-- Tabel Surat Masuk -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg">
            <div class="card-header pb-0">
                <h6 class="font-weight-bold text-primary">Tabel Surat Masuk</h6>
            </div>
            <div class="card-body">
                <a style="margin-left:10px " class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#masuk"><i class="fa fa-print"></i> Print</a>
                <hr>
           <!-- Modal -->
<div class="modal fade" id="masuk" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header">
<h1 class="modal-title fs-5" id="exampleModalLabel">Cetak Rekap</h1>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
 <form action="{{ route('suratmasuk.print') }}" method="POST">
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
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center " id="dataMasuk">
                        <thead>
                            <tr>
                                <th>Tanggal Masuk</th>
                                <th>Nomor Surat</th>
                                <th>Tanggal Surat</th>
                                <th>Asal Surat</th>
                                <th>Alamat</th>
                                <th>Kategori</th>
                                <th>Perihal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratMasuks as $surat)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($surat->tanggal_masuk)->format('d-m-Y') }}</td>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</td>
                                    <td>{{ $surat->pengirim }}</td>
                                    <td>{{ $surat->kota ? $surat->kota->nama : 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->kategori ? $surat->kategori->nama_kategori : 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->perihal }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $surat->file_surat) }}" 
                                           class="btn btn-info btn-sm" 
                                           target="_blank">
                                           <i class="fa fa-eye"></i> Lihat
                                        </a>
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

<!-- Tabel Surat Keluar -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg">
            <div class="card-header pb-0">
                <h6 class="font-weight-bold text-success">Tabel Surat Keluar</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <a style="margin-left:10px " href="{{ route('suratkeluar.create') }}" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#keluar"><i class="fa fa-print"></i> Print</a>
                    <hr>
                    <div class="table-responsive t-4">
      <!-- Modal -->
      <div class="modal fade" id="keluar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                    <table class="table table-bordered table-hover text-center" id="dataKeluar">
                        <thead>
                            <tr>
                                <th>Tanggal Keluar</th>
                                <th>Nomor Surat</th>
                                <th>Tanggal Surat</th>
                                <th>Tujuan</th>
                                <th>Alamat</th>
                                <th>Kategori</th>
                                <th>Perihal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratKeluars as $surat)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($surat->tanggal_keluar)->format('d-m-Y') }}</td>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</td>
                                    <td>{{ $surat->kepada }}</td>
                                    <td>{{ $surat->kota ? $surat->kota->nama : 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->kategori ? $surat->kategori->nama_kategori : 'Tidak Diketahui' }}</td>
                                    <td>{{ $surat->perihal }}</td>
                                    <td>
                                        <a href="{{ asset('storage/' . $surat->file_surat) }}" 
                                           class="btn btn-info btn-sm" 
                                           target="_blank">
                                           <i class="fa fa-eye"></i> Lihat
                                        </a>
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

<!-- Tabel Surat Perintah Tugas -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg">
            <div class="card-header pb-0">
                <h6 class="font-weight-bold text-warning">Tabel Surat Perintah Tugas</h6>
            </div>
            <div class="card-body">
                <a style="margin-left:10px "class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#perintah"><i class="fa fa-print"></i> Print</a>
                <hr>
                  <!-- Modal -->
  <div class="modal fade" id="perintah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Cetak Rekap</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
           <form action="{{ route('suratperintah.print') }}" method="POST">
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
                    <table class="table table-bordered table-hover text-center mydatatable">
                        <thead>
                            <tr>
                                <th>Nomor Surat</th>
                                <th>Tanggal Surat</th>
                                <th>Tujuan</th>
                                <th>Perihal</th>
                                <th>Staff</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratPerintahTugas as $surat)
                                <tr>
                                    <td>{{ $surat->nomor_surat }}</td>
                                    <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d-m-Y') }}</td>
                                    <td>{{ $surat->kota->nama }}</td>
                                    <td>{{ $surat->perihal }}</td>
                                    <td>
                                        <ul>
                                            @foreach ($surat->staff as $s)
                                                <li>{{ $s->nama }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <a href="{{ route('suratperintah.show', $surat->id) }}" 
                                           class="btn btn-info btn-sm">
                                           <i class="fa fa-info-circle"></i> Detail
                                        </a>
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

<!-- Tabel Surat Perjalanan Dinas -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg">
            <div class="card-header pb-0">
                <h6 class="font-weight-bold text-danger">Tabel Surat Perjalanan Dinas</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <a style="margin-left:10px "class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#dinas"><i class="fa fa-print"></i> Print</a>
                    <hr>
                      <!-- Modal -->
      <div class="modal fade" id="dinas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                    <table class="table table-bordered table-hover text-center mydatatable">
                        <thead>
                            <tr>
                                <th>Nomor Surat</th>
                                <th>Perihal</th>
                                <th>Tujuan</th>
                                <th>Tanggal Pergi - Pulang</th>
                                <th>Tempat Berangkat</th>
                                <th>Anggaran</th>
                                <th>Tanggal Surat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suratPerjalanan as $perjalanan)
                                <tr>
                                    <td>{{ $perjalanan->nomor_surat }}</td>
                                    <td>{{ $perjalanan->suratPerintahTugas->perihal }}</td>
                                    <td>{{ $perjalanan->suratPerintahTugas->tujuan->nama }}</td>
                                    <td>{{ \Carbon\Carbon::parse($perjalanan->tanggal_pergi)->format('d-m-Y') }} - 
                                        {{ \Carbon\Carbon::parse($perjalanan->tanggal_pulang)->format('d-m-Y') }}</td>
                                    <td>{{ $perjalanan->kota->nama }}</td>
                                    <td>Rp. {{ number_format($perjalanan->anggaran, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($perjalanan->tanggal_surat)->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="{{ route('suratperjalanan.show', $perjalanan->id) }}" 
                                           class="btn btn-info btn-sm">
                                           <i class="fa fa-info-circle"></i> Detail
                                        </a>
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

<!-- Tabel Laporan Surat -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg">
            <div class="card-header pb-0">
                <h6 class="font-weight-bold text-secondary">Tabel Laporan Surat Perjalanan Dinas</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <a style="margin-left:10px "class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#laporan"><i class="fa fa-print"></i> Print</a>
                    <hr>
                       <!-- Modal -->
      <div class="modal fade" id="laporan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
      <table class="table table-bordered table-hover mydatatable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th width="10%">Nomor Perintah Tugas</th>
                                <th width="30%">Perihal</th>
                                <th width="10%">Nomor Surat Perjalanan Dinas</th>
                                {{-- <th width="30%">Output</th> --}}
                                <th width="50%">Manfaat (Outcome)</th>
                                <th width="10%">Tanggal Surat</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporanSurat as $laporan)
                                <tr>
                                    <td>{{ $laporan->suratPerjalananDinas->suratPerintahTugas->nomor_surat }}</td>
                                    <td>{{ $laporan->suratPerjalananDinas->suratPerintahTugas->perihal }}</td>
                                    <td>{{ $laporan->suratPerjalananDinas->nomor_surat }}</td>
                                    <td style="word-wrap:break-word; white-space:normal">
                                        {{ Str::limit($laporan->outcome, 150, '...') }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal_surat)->format('d-m-Y') }}</td>
                                    <td>
                                        <a href="{{ route('laporansurat.show', $laporan->id) }}" 
                                           class="btn btn-info btn-sm">
                                           <i class="fa fa-info-circle"></i> Detail
                                        </a>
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
