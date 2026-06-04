@extends('main')

@section('container')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Surat Perjalanan Dinas</h6>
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
                <form action="{{ route('suratperjalanan.update', $suratPerjalanan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Surat Perintah Tugas --}}
                    <div class="form-group">
                        <label for="surat_perintah_tugas_id">Nomor Surat Perintah Tugas</label>
                        <select name="surat_perintah_tugas_id" id="surat_perintah_tugas_id" class="form-control" disabled>
                            @foreach ($suratPerintahTugas as $surat)
                                <option value="{{ $surat->id }}" 
                                    {{ $surat->id == $suratPerjalanan->surat_perintah_tugas_id ? 'selected' : '' }}>
                                    {{ $surat->nomor_surat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                   {{-- Area Dinamis --}}
                    <div id="details-container" style="margin-top: 20px;">
                        <h6>Detail Surat Perintah Tugas</h6>
                            <div class="form-group">
                                <label>Perihal:</label>
                                    <p id="perihal-text">{{ $suratPerintahTugas->where('id', $suratPerjalanan->surat_perintah_tugas_id)->first()->perihal }}</p>
                            </div>
                            <div class="form-group">
                                 <label>Tujuan:</label>
                                     <p id="tujuan-text">{{ $suratPerintahTugas->where('id', $suratPerjalanan->surat_perintah_tugas_id)->first()->tujuan->nama }}</p>
                            </div>
                        <h6>Daftar Staff yang Ikut</h6>
                             <ul id="staff-list" class="list-group">
                                @foreach ($suratPerintahTugas->where('id', $suratPerjalanan->surat_perintah_tugas_id)->first()->staff as $staff)
                                        <li class="list-group-item">
                                            <strong>Nama:</strong> {{ $staff->nama }}<br>
                                            <strong>NIP:</strong> {{ $staff->nip }}<br>
                                            <strong>Bagian:</strong> {{ $staff->bagian->nama }}
                                        </li>
                                @endforeach
                            </ul>
                    </div>


                    {{-- Nomor Surat Perjalanan Dinas --}}
                    <div class="form-group">
                        <label for="nomor_surat">Nomor Surat Perjalanan Dinas</label>
                        <input type="text" name="nomor_surat" id="nomor_surat" class="form-control" value="{{ old('nomor_surat', $suratPerjalanan->nomor_surat) }}" required>
                    </div>

                    {{-- Tanggal Pergi --}}
                    <div class="form-group">
                        <label for="tanggal_pergi">Tanggal Pergi</label>
                        <input type="date" name="tanggal_pergi" id="tanggal_pergi" class="form-control" value="{{ $suratPerjalanan->tanggal_pergi }}" onchange="calculateLamaBerangkat()">
                    </div>

                    {{-- Tanggal Pulang --}}
                    <div class="form-group">
                        <label for="tanggal_pulang">Tanggal Pulang</label>
                        <input type="date" name="tanggal_pulang" id="tanggal_pulang" class="form-control" value="{{ $suratPerjalanan->tanggal_pulang }}" onchange="calculateLamaBerangkat()">
                    </div>

                    {{-- Lama Berangkat --}}
                    <div class="form-group">
                        <label for="lama_berangkat">Lama Berangkat (Hari)</label>
                        <input type="text" name="lama_berangkat" id="lama_berangkat" class="form-control" value="{{ $suratPerjalanan->lama_berangkat }}" readonly>
                    </div>

                    {{-- Tempat Berangkat --}}
                    <div class="form-group">
                        <label for="tempat_berangkat_id">Tempat Berangkat</label>
                        <select name="tempat_berangkat_id" id="tempat_berangkat_id" class="form-control">
                            <option value="">-- Pilih Kota --</option>
                            @foreach ($kotas as $kota)
                                <option value="{{ $kota->id }}" 
                                    {{ $kota->id == $suratPerjalanan->tempat_berangkat_id ? 'selected' : '' }}>
                                    {{ $kota->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Pembebanan Anggaran --}}
                    <div class="form-group">
                        <label for="pembebanan_anggaran">Pembebanan Anggaran</label>
                        <input type="text" name="pembebanan_anggaran" id="pembebanan_anggaran" class="form-control" value="{{ $suratPerjalanan->pembebanan_anggaran }}">
                    </div>

                    {{-- Anggaran --}}
                    <div class="form-group">
                        <label for="anggaran">Anggaran</label>
                        <input type="number" step="0.01" name="anggaran" id="anggaran" class="form-control" value="{{ $suratPerjalanan->anggaran }}">
                    </div>
                    
                    {{-- Tanggal Surat --}}
                    <div class="form-group">
                        <label for="tanggal_surat">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control" value="{{ $suratPerjalanan->tanggal_surat }}">
                    </div>

                    {{-- File Kwitansi --}}
                    <div class="form-group">
                        <label for="file_kwitansi">File Kwitansi</label>
                        <input type="file" name="file_kwitansi" id="file_kwitansi" class="form-control">
                        @if ($suratPerjalanan->file_kwitansi)
                            <p>File Kwitansi Saat Ini: <a href="{{ asset('storage/' . $suratPerjalanan->file_kwitansi) }}" target="_blank">Lihat File</a></p>
                        @endif
                    </div>

                    {{-- File Surat --}}
                    <div class="form-group">
                        <label for="file_surat">File Surat</label>
                        <input type="file" name="file_surat" id="file_surat" class="form-control">
                        @if ($suratPerjalanan->file_surat)
                            <p>File Surat Saat Ini: <a href="{{ asset('storage/' . $suratPerjalanan->file_surat) }}" target="_blank">Lihat File</a></p>
                        @endif
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('suratperjalanan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Hitung lama berangkat berdasarkan tanggal pergi dan pulang
    function calculateLamaBerangkat() {
        const tanggalPergi = document.getElementById('tanggal_pergi').value;
        const tanggalPulang = document.getElementById('tanggal_pulang').value;

        if (tanggalPergi && tanggalPulang) {
            const datePergi = new Date(tanggalPergi);
            const datePulang = new Date(tanggalPulang);

            // Hitung selisih hari
            const diffTime = datePulang - datePergi;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

            // Tampilkan hasil ke field lama berangkat
            document.getElementById('lama_berangkat').value = diffDays > 0 ? diffDays : '0';
        } else {
            document.getElementById('lama_berangkat').value = '';
        }
    }
</script>

@endsection
