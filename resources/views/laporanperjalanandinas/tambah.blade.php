@extends('main')

@section('container')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tambah Laporan Surat Perjalanan Dinas</h6>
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
                <form action="{{ route('laporansurat.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Pilihan Surat Perjalanan Dinas --}}
                    @if ($suratPerjalananDinas->isEmpty())
                        <div class="alert alert-warning">
                            Tidak ada Surat Perjalanan Dinas yang tersedia untuk dibuatkan laporan.
                        </div>
                    @else
                        <div class="form-group">
                            <label for="surat_perjalanan_dinas_id">Pilih Surat Perjalanan Dinas</label>
                            <select name="surat_perjalanan_dinas_id" id="surat_perjalanan_dinas_id" class="form-control" required>
                                <option value="">-- Pilih Surat Perjalanan Dinas --</option>
                                @foreach ($suratPerjalananDinas as $surat)
                                    <option value="{{ $surat->id }}">
                                        {{ $surat->nomor_surat }} - {{ $surat->suratPerintahTugas->nomor_surat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- Area Dinamis --}}
                    <div id="details-container" style="display: none; margin-top: 20px;">
                        <h6>Detail Surat Perjalanan Dinas</h6>
                        <div class="form-group">
                            <label>Nomor Surat Perintah Tugas:</label>
                            <p id="nomor-surat-tugas-text"></p>
                        </div>
                        <div class="form-group">
                            <label>Perihal:</label>
                            <p id="perihal-text"></p>
                        </div>
                        <div class="form-group">
                            <label>Tujuan:</label>
                            <p id="tujuan-text"></p>
                        </div>
                        <div class="form-group">
                            <label>Tempat Berangkat:</label>
                            <p id="tempat-berangkat-text"></p>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Pergi - Tanggal Pulang:</label>
                            <p id="tanggal-pergi-pulang-text"></p>
                        </div>
                        <div class="form-group">
                            <label>Anggaran:</label>
                            <p id="anggaran-text"></p>
                        </div>
                    </div>

                    <br>

                    {{-- Output --}}
                    <div class="form-group">
                        <label for="output">Hasil Pelaksanaan Kegiatan (Output)</label>
                        <input id="output" type="hidden" name="output">
                        <trix-editor input="output"></trix-editor>
                      
                    </div>

                    {{-- Outcome --}}
                    <div class="form-group">
                        <label for="outcome">Manfaat (Outcome)</label>
                        <textarea name="outcome" id="outcome" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    {{-- Input Tanggal Surat --}}
                    <div class="form-group">
                        <label for="tanggal_surat">Tanggal Surat:</label>
                        <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control" required>
                    </div>

                    {{-- Gambar --}}
                    <div class="form-group">
                        <label for="gambar">Gambar</label>
                        <input type="file" name="gambar[]" id="gambar" class="form-control" multiple required>
                        <small>
                            Max 3 MB
                        </small>
                    </div>

                    {{-- File Surat --}}
                    <div class="form-group">
                        <label for="file_surat">File Surat</label>
                        <input type="file" name="file_surat" id="file_surat" class="form-control" required>
                        <small>
                            Max 10 MB
                        </small>
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('laporansurat.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('surat_perjalanan_dinas_id').addEventListener('change', function () {
    const suratId = this.value;

    if (suratId) {
        fetch(`/api/surat-perjalanan-dinas/${suratId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil data!');
                }
                return response.json();
            })
            .then(data => {
                // Tampilkan bagian detail
                document.getElementById('details-container').style.display = 'block';

                // Isi data dinamis
                document.getElementById('nomor-surat-tugas-text').textContent = data.surat_perintah_tugas.nomor_surat;
                document.getElementById('perihal-text').textContent = data.surat_perintah_tugas.perihal;
                document.getElementById('tujuan-text').textContent = data.surat_perintah_tugas.tujuan.nama;
                document.getElementById('tempat-berangkat-text').textContent = data.tempat_berangkat.nama;
                document.getElementById('tanggal-pergi-pulang-text').textContent = `${data.tanggal_pergi} - ${data.tanggal_pulang}`;
                document.getElementById('anggaran-text').textContent = `Rp. ${parseFloat(data.anggaran).toLocaleString()}`;
            })
            .catch(error => {
                console.error(error);
                alert('Terjadi kesalahan saat memuat data.');
            });
    } else {
        document.getElementById('details-container').style.display = 'none';
    }
});

</script>


@endsection
