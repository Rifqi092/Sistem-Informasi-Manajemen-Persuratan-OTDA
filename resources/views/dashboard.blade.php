@extends('main')

@section('container')
{{-- staff --}}
@if(auth()->user()->level == User::STAFF)
<div class="row">
    <div class="col-12">
        <div class="card mb-4 shadow-lg rounded-lg border-0">
            <div class="card-body text-center py-5">
              
                <h1 class="display-4 text-primary font-weight-bold">Selamat Datang di Dashboard Staff</h1>
                <p class="lead text-secondary mt-3">
                    Anda dapat mengelola surat masuk dan keluar pada menu di sebelah kiri. Pastikan semua data telah diperbarui dengan baik.
                </p>
                <hr class="my-4">
                <p class="text-muted">
                    "Bekerja dengan semangat untuk pelayanan yang lebih baik."
                </p>
                
            </div>
        </div>
    </div>
</div>
@endif

@if(auth()->user()->level == User::ADMIN)
<div class="row">
  <div class="col-12">
      <div class="card mb-4 shadow-lg rounded-lg border-0">
          <div class="card-body text-center py-5">
              <h1 class="display-4 text-primary font-weight-bold">Selamat Datang, Admin</h1>
              <p class="lead text-secondary mt-3">
                  Anda memiliki akses penuh untuk mengelola sistem. Pastikan semua data terorganisir dengan baik dan selalu diperbarui.
              </p>
              <hr class="my-4">
              <p class="text-muted">
                  "Manajemen yang baik adalah dasar keberhasilan organisasi."
              </p>
          </div>
      </div>
  </div>
</div>

<div class="row">
  <!-- Kartu Informasi 1 -->
  <div class="col-md-4">
      <div class="card shadow-lg rounded-lg bg-info text-white">
          <div class="card-body text-center">
              <h5 class="card-title font-weight-bold">Manajemen Surat</h5>
              <p>Kelola surat-surat dan perjalanan dinas untuk memastikan informasi tetap teratur</p>
          </div>
      </div>
  </div>

  <!-- Kartu Informasi 2 -->
  <div class="col-md-4">
      <div class="card shadow-lg rounded-lg bg-success text-white">
          <div class="card-body text-center">
              <h5 class="card-title font-weight-bold">Manajemen Pengguna</h5>
              <p>Atur akses pengguna untuk memastikan keamanan dan efisiensi sistem.</p>
          </div>
      </div>
  </div>

  <!-- Kartu Informasi 3 -->
  <div class="col-md-4">
      <div class="card shadow-lg rounded-lg bg-warning text-white">
          <div class="card-body text-center">
              <h5 class="card-title font-weight-bold">Manajemen Master Data</h5>
              <p>Pantau dan atur data master untuk mendukung kelancaran operasional organisasi</p>
          </div>
      </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-6">
      <div class="card shadow-lg rounded-lg">
          <div class="card-body">
              <h5 class="font-weight-bold text-dark">Tugas Utama Admin</h5>
              <ul class="list-group list-group-flush">
                  <li class="list-group-item">1. Memastikan surat masuk dan keluar terkelola dengan baik.</li>
                  <li class="list-group-item">2. Mengelola data pengguna dan hak akses.</li>
                  <li class="list-group-item">3. Menegelola master data untuk meningkatkan efisiensi.</li>
              </ul>
          </div>
      </div>
  </div>

  <div class="col-md-6">
      <div class="card shadow-lg rounded-lg">
          <div class="card-body">
              <h5 class="font-weight-bold text-dark">Note</h5>
              <p class="text-secondary">
                  Hubungi tim IT jika ada kendala teknis.
              </p>
              <hr>
              
          </div>
      </div>
  </div>
</div>
@endif

@endsection
