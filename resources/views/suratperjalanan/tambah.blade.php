@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Tambah Surat Perjalanan</h6>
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
                
                <form action="{{ route('suratperjalanan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                 
                    <div class="mb-3">
                        <label for="nomor_surat" class="form-label">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_berangkat" class="form-label">Tanggal Berangkat</label>
                        <input type="date" name="tanggal_berangkat" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" class="form-control" required>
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
                            <option value="">Pilih Staff</option>
                            @foreach ($staffs as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="anggaran" class="form-label">Anggaran</label>
                        <input type="number" name="anggaran" class="form-control" required>
                        @error('anggaran')
            <div class="text-danger">{{ $message }}</div>
        @enderror
                    </div>
                   
             
                    
                    <button type="submit" class="btn btn-primary">Simpan Surat Perjalanan Dinas</button>
                    <a href="{{ route('suratperjalanan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection