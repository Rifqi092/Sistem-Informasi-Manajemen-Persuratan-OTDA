@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Surat Masuk</h6>
            </div>
            <div class="card-body px-3 pt-3 pb-3">
                <!-- Tampilkan Pesan Error -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('suratmasuk.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" class="form-control" value="{{ old('tanggal_masuk', $surat->tanggal_masuk) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nomor_surat" class="form-label">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $surat->nomor_surat) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', $surat->tanggal_surat) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="pengirim" class="form-label">Asal Surat</label>
                        <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim', $surat->pengirim) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="perihal" class="form-label">Perihal</label>
                        <textarea name="perihal" class="form-control" rows="3" required>{{ old('perihal', $surat->perihal) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="kota_id" class="form-label">Alamat (Kota)</label>
                        <select name="kota_id" id="kota_id" class="form-control" required>
                            <option value="">Pilih Kota</option>
                            @foreach ($kotas as $kota)
                                <option value="{{ $kota->id }}" {{ $kota->id == $surat->kota_id ? 'selected' : '' }}>
                                    {{ $kota->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori</label>
                        <select name="kategori_id" id="kategori_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ $kategori->id == $surat->kategori_id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="file_surat" class="form-label">File Surat (Opsional, hanya jika ingin mengganti)</label>
                        <input type="file" name="file_surat" class="form-control" accept=".pdf">
                        @if ($surat->file_surat)
                            <small class="text-muted">File saat ini: <a href="{{ asset('storage/' . $surat->file_surat) }}" target="_blank">Lihat File</a></small>
                        @endif
                        @error('file_surat')
                        <div class="text-danger">
                            {{ $message }}
                        </div>
                        @enderror
                        <small class="form-text text-muted">Maksimum ukuran file adalah 10 MB.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('suratmasuk.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
