@extends('main')

@section('container')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>Edit Reservasi Aula</h6>
            </div>
            <div class="card-body px-3 pt-3 pb-3">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form action="{{ route('reservasis.update', $reservasi->id) }}" method="POST"> <!-- Rute diubah -->
                    @csrf
                    @method('PUT') <!-- Menambahkan metode PUT untuk update -->
                    <div class="mb-3">
                        <label for="bagian_id" class="form-label">Nama Bagian</label>
                        <select name="bagian_id" id="bagian_id" class="form-control @error('bagian_id') is-invalid @enderror" required>
                            <option value="">Pilih Bagian</option>
                            @foreach ($bagians as $bagian)
                                <option value="{{ $bagian->id }}" {{ $bagian->id == $reservasi->bagian_id ? 'selected' : '' }}>{{ $bagian->nama }}</option>
                            @endforeach
                        </select>
                        @error('bagian_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="perihal_rapat" class="form-label">Perihal Rapat</label>
                        <input type="text" name="perihal_rapat" class="form-control @error('perihal_rapat') is-invalid @enderror" value="{{ old('perihal_rapat', $reservasi->perihal_rapat) }}" required>
                        @error('perihal_rapat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <h2 class="h4 mb-4 text-gray-800">Kalender Reservasi</h2>
                    <div id='calendar' style="max-width: 1300px; max-height:525px; margin: auto;"></div> <!-- Tempat untuk kalender -->
                    <br>

                    <!-- Input untuk menampung tanggal yang dipilih -->
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal yang Dipilih</label>
                        <input type="text" id="tanggal" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $reservasi->tanggal) }}" readonly>
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Reservasi</button>
                    
                    <a href="{{ route('reservasis.index') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<hr>

<!-- Script untuk menginisialisasi FullCalendar -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');

        var reservedDates = @json($reservedDates).map(event => ({
            title: event.title,
            start: event.start,
            description: event.description // Menambahkan deskripsi untuk perihal
        })); // Ambil tanggal yang sudah dipesan

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            selectable: true,
            headerToolbar: {
                left: '', // Kosongkan bagian kiri
                center: 'title', // Menampilkan judul bulan di tengah
                right: 'prev,next' // Menampilkan tombol prev dan next di kanan
            },
            dateClick: function(info) {
                // Cek apakah tanggal sudah dipesan
                if (reservedDates.some(event => event.start === info.dateStr) && info.dateStr !== '{{ $reservasi->tanggal }}') {
                    alert('Tanggal ini sudah dipesan!');
                } else {
                    document.getElementById('tanggal').value = info.dateStr;
                }
            },
            events: reservedDates, // Tanggal yang sudah dipesan
            eventDidMount: function(info) {
                // Menampilkan nama bagian di event
                info.el.innerHTML = info.event.title + '<br>' + info.event.extendedProps.description; // Menambahkan perihal di bawah nama bagian
                info.el.style.backgroundColor = 'red'; // Mengubah warna latar belakang untuk event
                info.el.style.color = 'white'; // Mengubah warna teks
                info.el.style.padding = '5px'; // Menambahkan padding
                info.el.style.borderRadius = '5px'; // Membuat sudut lebih halus
            },
            // Menambahkan event untuk saat bulan berubah
            datesSet: function(dateInfo) {
                calendar.removeAllEvents(); // Menghapus semua event yang ada
                reservedDates.forEach(event => {
                    calendar.addEvent(event); // Menambahkan event baru
                });
            }
        });

        calendar.render();
    });
</script>

@endsection
