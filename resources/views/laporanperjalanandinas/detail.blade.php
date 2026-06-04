@extends('main')

@section('container')

    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="card mb-4">
                <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                    <h6>Detail Surat Laporan Perjalanan Dinas</h6>
                    @if(auth()->user()->level == User::ADMIN)
                        {{-- Tombol Kembali di kanan --}}
                        <a href="{{ route('laporansurat.index') }}" class="btn btn-secondary">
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
                                <label>Nomor Surat Perjalanan Dinas:</label>
                                <p>{{ $laporan->suratPerjalananDinas->nomor_surat }}</p>
                            </div>
                            <div class="form-group">
                                <label>Nomor Surat Perintah Tugas:</label>
                                <p>{{ $laporan->suratPerjalananDinas->suratPerintahTugas->nomor_surat }}</p>
                            </div>
                            <div class="form-group">
                                <label>Perihal:</label>
                                <p>{{ $laporan->suratPerjalananDinas->suratPerintahTugas->perihal }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tujuan:</label>
                                <p>{{ $laporan->suratPerjalananDinas->suratPerintahTugas->tujuan->nama }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Pergi:</label>
                                <p>{{ \Carbon\Carbon::parse($laporan->suratPerjalananDinas->tanggal_pergi)->format('d-m-Y') }}
                                </p>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Pulang:</label>
                                <p>{{ \Carbon\Carbon::parse($laporan->suratPerjalananDinas->tanggal_pulang)->format('d-m-Y') }}
                                </p>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Lama Berangkat (Hari):</label>
                                <p>{{ $laporan->suratPerjalananDinas->lama_berangkat }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tempat Berangkat:</label>
                                <p>{{ $laporan->suratPerjalananDinas->kota->nama }}</p>
                            </div>
                            <div class="form-group">
                                <label>Pembebanan Anggaran:</label>
                                <p>{{ $laporan->suratPerjalananDinas->pembebanan_anggaran }}</p>
                            </div>
                            <div class="form-group">
                                <label>Anggaran:</label>
                                <p>Rp {{ number_format($laporan->suratPerjalananDinas->anggaran, 2) }}</p>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Surat:</label>
                                <p>{{ \Carbon\Carbon::parse($laporan->tanggal_surat)->format('d-m-Y') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Output dan Outcome --}}
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hasil Pelaksanaan Kegiatan (Output):</label>
                                <p>{!! $laporan->output !!}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Manfaat (Outcome):</label>
                                <p>{{ $laporan->outcome }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Daftar Staff --}}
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
                                    @foreach ($laporan->suratPerjalananDinas->suratPerintahTugas->staff as $staff)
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

                    <div class="row mt-4">
                        {{-- Gambar --}}
                        <div class="col-md-6">
                            @if ($laporan->gambar)
                                <div class="form-group">
                                    <label>Gambar:</label>
                                    <div class="row">
                                        @foreach (json_decode($laporan->gambar, true) as $gambar)
                                            <div class="col-md-4 mb-2">
                                                <a href="{{ asset('storage/' . $gambar) }}" data-lightbox="laporan-images"
                                                    data-title="Gambar">
                                                    <img src="{{ asset('storage/' . $gambar) }}" alt="Gambar" class="img-thumbnail"
                                                        style="cursor: pointer;">
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- File Surat --}}
                    <div class="col-md-6">
                        @if ($laporan->file_surat)
                            <div class="form-group">
                                <label>File Surat:</label>
                                <br>
                                <a href="{{ asset('storage/' . $laporan->file_surat) }}" target="_blank"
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

@endsection