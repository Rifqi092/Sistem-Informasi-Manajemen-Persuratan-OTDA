@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tambah Surat Perintah Tugas</h6>
            </div>
            <div class="card-body px-3 pt-3 pb-3">
                <!-- Tampilkan pesan sukses jika ada -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('suratperintah.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="dasar_surat" class="form-label">Dasar Surat</label>
                        <textarea name="dasar_surat" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="nomor_surat" class="form-label">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_surat" class="form-label">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="tujuan_id" class="form-label">Tujuan</label>
                        <select name="tujuan_id" id="tujuan_id" class="form-control" required>
                            <option value="">Pilih Kota</option>
                            @foreach ($kotas as $kota)
                                <option value="{{ $kota->id }}">{{ $kota->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="perihal" class="form-label">Perihal</label>
                        <textarea name="perihal" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="staff_id" class="form-label">Staff</label>
                        <select name="staff_id[]" id="staff_id" class="form-control select2" multiple required>
                            @foreach ($staffs as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->nama }} ({{ $staff->nip }} : {{ $staff->bagian->nama }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="file_surat" class="form-label">Unggah File Surat</label>
                        <input type="file" name="file_surat" class="form-control" accept=".pdf" required>
                        @error('file_surat')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan Surat Perintah Tugas</button>
                    <a href="{{ route('suratperintah.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
