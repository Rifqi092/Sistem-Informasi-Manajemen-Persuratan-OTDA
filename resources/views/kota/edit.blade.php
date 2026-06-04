@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Kota</h6>
            </div>
            <div class="card-body px-3 pt-3 pb-3">
                <form action="{{ route('kotas.update', $kota->id) }}" method="POST">
                    @csrf
                    @method('PUT') <!-- Menyatakan bahwa ini adalah permintaan PUT -->
                    <div class="form-group">
                        <label for="nama">Nama Kota</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $kota->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('kotas.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection