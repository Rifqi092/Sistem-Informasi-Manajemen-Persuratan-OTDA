@extends('main')

@section('container')

    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Detail Surat Perjalanan Dinas</h6>
                    @if(auth()->user()->level == User::ADMIN)
                        {{-- Tombol Kembali di kanan --}}
                        <a href="{{ route('suratperjalanan.index') }}" class="btn btn-secondary">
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
                                <p>{{ $suratPerjalanan->nomor_surat }}</p>
                            </div>
                            <div class="form-group">
                                <label>Nomor SPT:</label>
                                <p>{{ $suratPerjalanan->suratPerintahTugas->nomor_surat }}</p>
                            </div>
                            <div class="form-group">
                                <label>Perihal:</label>
                                <p>{{ $suratPerjalanan->suratPerintahTugas->perihal }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tujuan:</label>
                                <p>{{ $suratPerjalanan->suratPerintahTugas->tujuan->nama }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Pergi:</label>
                                <p>{{ \Carbon\Carbon::parse($suratPerjalanan->tanggal_pergi)->format('d-m-Y') }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Pulang:</label>
                                <p>{{ \Carbon\Carbon::parse($suratPerjalanan->tanggal_pulang)->format('d-m-Y') }}</p>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Lama Berangkat (Hari):</label>
                                <p>{{ $suratPerjalanan->lama_berangkat }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tempat Berangkat:</label>
                                <p>{{ $suratPerjalanan->kota->nama }}</p>
                            </div>
                            <div class="form-group">
                                <label>Pembebanan Anggaran:</label>
                                <p>{{ $suratPerjalanan->pembebanan_anggaran }}</p>
                            </div>
                            <div class="form-group">
                                <label>Anggaran:</label>
                                <p>Rp {{ number_format($suratPerjalanan->anggaran, 2) }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Surat:</label>
                                <p>{{ \Carbon\Carbon::parse($suratPerjalanan->tanggal_surat)->format('d-m-Y') }}</p>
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
                                    @foreach ($suratPerjalanan->suratPerintahTugas->staff as $staff)
                                        <tr>
                                            <td>{{ $staff->nama }}</td>
                                            <td>{{ $staff->nip }}</td>
                                            <td>{{ $staff->bagian->nama }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- File Section --}}
                    <div class="row mt-4">
                        {{-- File Kwitansi --}}
                        <div class="col-md-6">
                            @if ($suratPerjalanan->file_kwitansi)
                                <div class="form-group">
                                    <label>File Kwitansi:</label>
                                    <br>
                                    <a href="{{ asset('storage/' . $suratPerjalanan->file_kwitansi) }}" target="_blank"
                                        class="btn btn-info btn-sm mt-2">
                                        <i class="fa fa-eye"></i> Lihat File Kwitansi
                                    </a>
                                </div>
                            @endif
                        </div>

                        {{-- File Surat --}}
                        <div class="col-md-6">
                            @if ($suratPerjalanan->file_surat)
                                <div class="form-group">
                                    <label>File Surat:</label>
                                    <br>
                                    <a href="{{ asset('storage/' . $suratPerjalanan->file_surat) }}" target="_blank"
                                        class="btn btn-warning btn-sm mt-2">
                                        <i class="fa fa-eye"></i> Lihat File Surat
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection