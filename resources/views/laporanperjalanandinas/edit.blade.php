@extends('main')

@section('container')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Laporan Surat Perjalanan Dinas</h6>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card-body">
                <form action="{{ route('laporansurat.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Pilihan Surat Perjalanan Dinas --}}
                    <div class="form-group">
                        <label for="surat_perjalanan_dinas_id">Pilih Surat Perjalanan Dinas</label>
                        <select name="surat_perjalanan_dinas_id" id="surat_perjalanan_dinas_id" class="form-control" disabled>
                            <option value="{{ $laporan->suratPerjalananDinas->id }}" selected>
                                {{ $laporan->suratPerjalananDinas->nomor_surat }} - {{ $laporan->suratPerjalananDinas->suratPerintahTugas->nomor_surat }}
                            </option>
                        </select>
                        <input type="hidden" name="surat_perjalanan_dinas_id" value="{{ $laporan->suratPerjalananDinas->id }}">
                    </div>

                    {{-- Area Dinamis --}}
                    <div id="details-container" style="margin-top: 20px;">
                        <h6>Detail Surat Perjalanan Dinas</h6>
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
                            <label>Tempat Berangkat:</label>
                            <p>{{ $laporan->suratPerjalananDinas->kota->nama }}</p>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Pergi - Tanggal Pulang:</label>
                            <p>{{ \Carbon\Carbon::parse($laporan->suratPerjalananDinas->tanggal_pergi)->format('d-m-Y') }} - {{ \Carbon\Carbon::parse($laporan->suratPerjalananDinas->tanggal_pulang)->format('d-m-Y') }}</p>
                        </div>
                        <div class="form-group">
                            <label>Anggaran:</label>
                            <p>Rp {{ number_format($laporan->suratPerjalananDinas->anggaran, 2) }}</p>
                        </div>
                    </div>

                    <br>

                    {{-- Output --}}
                    <div class="form-group">
                        <label for="output">Hasil Pelaksanaan Kegiatan (Output)</label>
                        <input id="output" type="hidden" name="output" value="{{ old('output', $laporan->output) }}">
                        <trix-editor input="output"></trix-editor>
                    </div>

                    {{-- Outcome --}}
                    <div class="form-group">
                        <label for="outcome">Manfaat (Outcome)</label>
                        <textarea name="outcome" id="outcome" class="form-control" rows="3" required>{{ old('outcome', $laporan->outcome) }}</textarea>
                    </div>
                    
                    {{-- Input Tanggal Surat --}}
                    <div class="form-group">
                        <label for="tanggal_surat">Tanggal Surat:</label>
                        <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $laporan->tanggal_surat) }}" required>
                    </div>

                    {{-- Gambar --}}
                    <div class="form-group">
                        <label for="gambar">Gambar</label>
                        <input type="file" name="gambar[]" id="gambar" class="form-control" multiple>
                        <small>
                            Max 3 MB
                        </small>
                        @if ($laporan->gambar)
                            <div class="row mt-2">
                                @foreach (json_decode($laporan->gambar, true) as $gambar)
                                    <div class="col-md-4 mb-2">
                                        <img src="{{ asset('storage/' . $gambar) }}" alt="Gambar" class="img-thumbnail">
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- File Surat --}}
                    <div class="form-group">
                        <label for="file_surat">File Surat</label>
                        <input type="file" name="file_surat" id="file_surat" class="form-control">
                        <small>
                            Max 10 MB
                        </small>
                        @if ($laporan->file_surat)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $laporan->file_surat) }}" target="_blank" class="btn btn-warning btn-sm">
                                    <i class="fa fa-eye"></i> Lihat File Surat
                                </a>
                            </div>
                        @endif
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('laporansurat.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
