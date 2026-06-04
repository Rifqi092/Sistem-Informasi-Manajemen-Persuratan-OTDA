@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Staff</h6>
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

                <form action="{{ route('staffs.update', $staff->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $staff->nama) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $staff->email) }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="nomor_hp" class="form-label">Nomor HP</label>
                        <input type="text" name="nomor_hp" class="form-control"
                            value="{{ old('nomor_hp', $staff->nomor_hp) }}" required>
                    </div>


                    <div class="mb-3">
                        <label for="nip" class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control" value="{{ old('nip', $staff->nip) }}">
                    </div>

                    <div class="mb-3">
                        <label for="bagian_id" class="form-label">Bagian</label>
                        <select name="bagian_id" class="form-control">
                            <option value="">Pilih Bagian</option>
                            @foreach($bagians as $bagian)
                                <option value="{{ $bagian->id }}" {{ old('bagian_id', $staff->bagian_id) == $bagian->id ? 'selected' : '' }}>
                                    {{ $bagian->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Staff</button>
                    <a href="{{ route('staffs.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection