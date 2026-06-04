@extends('main')

@section('container')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h6>Detail Surat Perintah Tugas</h6>
                @if(auth()->user()->level == User::ADMIN)
                {{-- Tombol Kembali di kanan --}}
                <a href="{{ route('suratperintah.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                @endif
                @if(auth()->user()->level == User::PIMPINAN)
                <a href="{{ route('pimpinan.route') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                @endif
            </div>
            <div class="card-body">
                <div class="row">
                    {{-- Kolom Kiri --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Surat:</label>
                            <p>{{ $suratPerintahTugas->nomor_surat }}</p>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Surat:</label>
                            <p>{{ \Carbon\Carbon::parse($suratPerintahTugas->tanggal_surat)->format('d-m-Y') }}</p>
                        </div>
                        <div class="form-group">
                            <label>Dasar Surat:</label>
                            <p>{{ $suratPerintahTugas->dasar_surat }}</p>
                        </div>
                        <div class="form-group">
                            <label>Perihal:</label>
                            <p>{{ $suratPerintahTugas->perihal }}</p>
                        </div>
                        <div class="form-group">
                            <label>Tujuan:</label>
                            <p>{{ $suratPerintahTugas->kota->nama }}</p>
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Deskripsi:</label>
                            <p>{{ $suratPerintahTugas->deskripsi }}</p>
                        </div>
                        <div class="form-group">
                            <label>File Surat:</label>
                            @if ($suratPerintahTugas->file_surat)
                                <a href="{{ asset('storage/' . $suratPerintahTugas->file_surat) }}" 
                                   target="_blank" 
                                   class="btn btn-info btn-sm mt-2">
                                    <i class="fa fa-eye"></i> Lihat File Surat
                                </a>
                            @else
                                <p>Tidak ada file yang diunggah.</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tambahkan Daftar Staff --}}
                <div class="row mt-4">
                    <div class="col-md-12">
                        <h5>Daftar Staff yang Terkait</h5>
                        <table class="table table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>Nama</th>
                                    <th>NIP</th>
                                    <th>Bagian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($suratPerintahTugas->staff as $staff)
                                    <tr>
                                        <td>{{ $staff->nama }}</td>
                                        <td>{{ $staff->nip }}</td>
                                        <td>{{ $staff->bagian->nama ?? 'Tidak Ada Bagian' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
