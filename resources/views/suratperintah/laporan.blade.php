<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Surat Perintah Tugas</title>
    <style>
       body {
            font-size: 12px; /* Ukuran font default lebih besar */
        }
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px; /* Ukuran font tabel lebih besar */
        } 
        thead th, tr td {
            border: black solid 1px;
            padding: 4px; /* Padding lebih besar */
            text-align: center;
            vertical-align: middle; /* Teks rata tengah secara vertikal */
        }
        ul {
            padding-left: 20px; /* Memberi sedikit jarak untuk daftar */
            margin: 0;
        }
        ul li {
            text-align: left;
        }
        img {
            max-height: 150px; /* Increased maximum height for the kop */
            width: auto; /* Maintain aspect ratio */
            margin-bottom: 10px
        }
        .signature {
            font-size: 12px; /* Ukuran font tanda tangan lebih besar */
        }
    </style>
    </style>
</head>
<body>
    <center>
        <img src="{{ $kop }}" alt="Kop Surat">
        <h4 style="font-size: 16px;">Laporan Surat Perintah Tugas</h4>
    </center>
    <p style="font-size: 12px;">Bulan {{ $bulan }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Nomor Surat</th>
                <th>Tanggal Surat</th>
                <th>Perihal</th>
                <th>Tujuan</th>
                <th>Staff</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $tugas)
            <tr>
                {{-- Tampilkan nomor surat --}}
                <td>{{ $tugas->nomor_surat }}</td>
                
                {{-- Tampilkan tanggal surat --}}
                <td>{{ \Carbon\Carbon::parse($tugas->tanggal_surat)->format('d-m-Y') }}</td>
                
                {{-- Tampilkan perihal --}}
                <td>{{ $tugas->perihal }}</td>

                {{-- Tampilkan tujuan --}}
                <td>{{ $tugas->kota->nama }}</td>

                {{-- Tampilkan daftar staff --}}
                <td>
                    <ul>
                        @foreach ($tugas->staff as $staff)
                            <li>{{ $staff->nama }} - {{ $staff->nip }} ({{ $staff->bagian->nama ?? 'Tidak Ada Bagian' }})</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br><br>
    <div style="position: relative;width:100%;text-align:center;display:flex;justify-content:end; page-break-inside:avoid; min-height:195px;">
        <div class="signature" style="position: absolute;right:0;width:30%;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;font-size:16px">
            <p>Banjarbaru, {{ \Carbon\Carbon::now()->locale('id_ID')->isoFormat('D MMMM Y') }}</p>
            <p>Kepala Biro Pemerintahan 
                dan Otonomi Daerah,
            </p>
            <div class="signature-line" style="margin-top:55px;text-align:center;font-weight:bold">
                <p>Thaufik Hidayat, S.Sos., M.Si</p>
                <p style="margin-top: -10px;">NIP. 19720621 199101 1 001</p>
            </div>
        </div>
    </div>
</body>
</html>
