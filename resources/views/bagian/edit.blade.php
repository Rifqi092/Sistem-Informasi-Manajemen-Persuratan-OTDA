@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Bagian</h6> <!-- Judul diubah -->
            </div>
            <div class="card-body px-3 pt-3 pb-3">
                <form action="{{ route('bagians.update', $bagian->id) }}" method="POST"> <!-- Rute diubah -->
                    @csrf
                    @method('PUT') <!-- Menyatakan bahwa ini adalah permintaan PUT -->
                    <div class="form-group">
                        <label for="nama">Nama Bagian</label> <!-- Label diubah -->
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $bagian->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label> <!-- Menambahkan deskripsi -->
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $bagian->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('bagians.index') }}" class="btn btn-secondary">Kembali</a> <!-- Rute diubah -->
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
