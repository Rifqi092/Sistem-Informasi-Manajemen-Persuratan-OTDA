@extends('main')

@section('container')

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tambah Surat Perjalanan Dinas</h6>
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
                <form action="{{ route('suratperjalanan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- Surat Perintah Tugas --}}
                    @if ($suratPerintahTugas->isEmpty())
    <div class="alert alert-warning">
        Tidak ada Surat Perintah Tugas yang tersedia untuk dibuatkan Surat Perjalanan Dinas.
    </div>
@else
    <select name="surat_perintah_tugas_id" id="surat_perintah_tugas_id" class="form-control">
        <option value="">-- Pilih Surat Perintah Tugas --</option>
        @foreach ($suratPerintahTugas as $surat)
            <option value="{{ $surat->id }}">
                {{ $surat->nomor_surat }}
            </option>
        @endforeach
    </select>
@endif

                    {{-- Area Dinamis --}}
                    <div id="details-container" style="display: none; margin-top: 20px;">
                        <h6>Detail Surat Perintah Tugas</h6>
                        <div class="form-group">
                            <label>Perihal:</label>
                            <p id="perihal-text"></p>
                        </div>
                        <div class="form-group">
                            <label>Tujuan:</label>
                            <p id="tujuan-text"></p>
                        </div>

                        <h6>Daftar Staff yang Ikut</h6>
                        <ul id="staff-list" class="list-group">
                            <!-- Daftar staff akan diisi secara dinamis -->
                        </ul>
                    </div>
                    <br>
                    {{-- Nomor Surat Perjalanan Dinas --}}
                    <div class="form-group">
                        <label for="nomor_surat">Nomor Surat Perjalanan Dinas</label>
                        <input type="text" name="nomor_surat" id="nomor_surat" class="form-control" required>
                    </div>

                    {{-- Tanggal Pergi --}}
                    <div class="form-group">
                        <label for="tanggal_pergi">Tanggal Pergi</label>
                        <input type="date" name="tanggal_pergi" id="tanggal_pergi" class="form-control" onchange="calculateLamaBerangkat()">
                    </div>

                    {{-- Tanggal Pulang --}}
                    <div class="form-group">
                        <label for="tanggal_pulang">Tanggal Pulang</label>
                        <input type="date" name="tanggal_pulang" id="tanggal_pulang" class="form-control" onchange="calculateLamaBerangkat()">
                    </div>

                    {{-- Lama Berangkat --}}
                    <div class="form-group">
                        <label for="lama_berangkat">Lama Berangkat (Hari)</label>
                        <input type="text" name="lama_berangkat" id="lama_berangkat" class="form-control" readonly>
                    </div>

                    {{-- Tempat Berangkat --}}
                    <div class="form-group">
                    <label for="tempat_berangkat_id">Tempat Berangkat</label>
                    <select name="tempat_berangkat_id" id="tempat_berangkat_id" class="form-control">
                        <option value="">-- Pilih Kota --</option>
                        @foreach ($kotas as $kota)
                            <option value="{{ $kota->id }}">
                                {{ $kota->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                    {{-- Pembebanan Anggaran --}}
                    <div class="form-group">
                        <label for="pembebanan_anggaran">Pembebanan Anggaran</label>
                        <input type="text" name="pembebanan_anggaran" id="pembebanan_anggaran" class="form-control">
                    </div>

                    {{-- Anggaran --}}
                    <div class="form-group">
                        <label for="anggaran">Anggaran</label>
                        <input type="number" step="0.01" name="anggaran" id="anggaran" class="form-control">
                    </div>
                    
                    {{-- Tanggal Surat --}}
                    <div class="form-group">
                        <label for="tanggal_surat">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control">
                    </div>

                    {{-- File Kwitansi --}}
                    <div class="form-group">
                        <label for="file_kwitansi">File Kwitansi</label>
                        <input type="file" name="file_kwitansi" id="file_kwitansi" class="form-control">
                    </div>

                    {{-- File Surat --}}
                    <div class="form-group">
                        <label for="file_surat">File Surat</label>
                        <input type="file" name="file_surat" id="file_surat" class="form-control">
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
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // Tambah 1 untuk inklusif

            // Tampilkan hasil ke field lama berangkat
            if (diffDays > 0) {
                document.getElementById('lama_berangkat').value = diffDays;
            } else {
                document.getElementById('lama_berangkat').value = '0';
            }
        } else {
            document.getElementById('lama_berangkat').value = '';
        }
    }

   document.getElementById('surat_perintah_tugas_id').addEventListener('change', function () {
    const suratId = this.value;

    if (suratId) {
        fetch(`/api/surat-perintah-tugas/${suratId}`)
            .then(response => response.json())
            .then(data => {
                // Show the details container
                document.getElementById('details-container').style.display = 'block';

                // Fill in details
                document.getElementById('perihal-text').textContent = data.perihal;
                document.getElementById('tujuan-text').textContent = data.tujuan.nama;

                // Populate staff list
                const staffList = document.getElementById('staff-list');
                staffList.innerHTML = '';
                data.staff.forEach(staff => {
                    const listItem = document.createElement('li');
                    listItem.classList.add('list-group-item');

                    // Add staff details
                    listItem.innerHTML = `
                        <strong>Nama:</strong> ${staff.nama}<br>
                        <strong>NIP:</strong> ${staff.nip}<br>
                        <strong>Bagian:</strong> ${staff.bagian.nama}
                    `;
                    staffList.appendChild(listItem);
                });
            });
    } else {
        // Hide the container
        document.getElementById('details-container').style.display = 'none';
    }
});

</script>

@endsection
