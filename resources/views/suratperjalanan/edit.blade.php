@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Surat Perjalanan</h6>
            </div>
            <div class="card-body px-3 pt-3 pb-3">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('suratperjalanan.update', $suratPerjalanan->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
                    @if(auth()->user()->level == User::ADMIN)
                    <div class="mb-3">
                        <label for="nomor_surat" class="form-label">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $suratPerjalanan->nomor_surat) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_berangkat" class="form-label">Tanggal Berangkat</label>
                        <input type="date" name="tanggal_berangkat" class="form-control" value="{{ old('tanggal_berangkat', $suratPerjalanan->tanggal_berangkat) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" class="form-control" value="{{ old('tanggal_kembali', $suratPerjalanan->tanggal_kembali) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="anggaran" class="form-label">Anggaran</label>
                        <input type="text" name="anggaran" class="form-control" value="{{ old('anggaran', $suratPerjalanan->anggaran) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="perihal" class="form-label">Perihal</label>
                        <textarea name="perihal" class="form-control" rows="3" required>{{ old('perihal', $suratPerjalanan->perihal) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="tujuan_id" class="form-label">Tujuan</label>
                        <select name="tujuan_id" class="form-control" required>
                            <option value="">Pilih Kota</option>
                            @foreach ($kotas as $kota)
                                <option value="{{ $kota->id }}" {{ $kota->id == $suratPerjalanan->tujuan_id ? 'selected' : '' }}>
                                    {{ $kota->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="staff_id" class="form-label">Staff</label>
                        <select name="staff_id[]" class="form-control select2" multiple required>
                            @foreach ($staffs as $staff)
                                <option value="{{ $staff->id }}" {{ in_array($staff->id, $selectedStaff) ? 'selected' : '' }}>
                                    {{ $staff->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    @if(auth()->user()->level == User::PIMPINAN)
                    <div class="mb-3">
                        <label for="status_izin" class="form-label">Status Perizinan</label>
                        <select name="status_izin" class="form-control" required>
                            <option value="pending" selected>Pending</option>
                            <option value="disetujui">Disetujui</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                    </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('suratperjalanan.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
