<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Surat Perjalanan Dinas</title>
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
</head>
<body>
    <center>
        <img src="{{ $kop }}" alt="">
        <h1 style="font-size: 16px;">Laporan Surat Perjalanan Dinas</h1>
    </center>
    <p style="font-size: 12px;">Bulan {{ $bulan }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Nomor SPPD</th>
                <th>Nomor SPT</th> 
                <th>Perihal</th>
                <th>Asal-Tujuan</th>
                <th>Tanggal Pergi-Tanggal Pulang</th>
                <th>Staff</th>
                <th>Tanggal Surat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $perjalanan)
            <tr>
                <td>{{ $perjalanan->nomor_surat }}</td>
                <td class="text-wrap">{{ $perjalanan->suratPerintahTugas->nomor_surat }}</td>
                <td class="text-wrap">{{ $perjalanan->suratPerintahTugas->perihal }}</td>
                <td>{{ $perjalanan->kota->nama }}-{{ $perjalanan->suratPerintahTugas->tujuan->nama }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($perjalanan->tanggal_pergi)->format('d-m-Y') }} - 
                    {{ \Carbon\Carbon::parse($perjalanan->tanggal_pulang)->format('d-m-Y') }}
                </td>
                <td>
                    <ul>
                        @foreach ($perjalanan->suratPerintahTugas->staff as $s)
                            <li>{{ $s->nama }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ \Carbon\Carbon::parse($perjalanan->tanggal_surat)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <div style="position: relative; width: 100%; text-align: center; display: flex; justify-content: end; page-break-inside: avoid; min-height: 150px;">
        <div class="signature" style="position: absolute; right: 0; width: 30%; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center;">
            <p>Banjarbaru, {{ \Carbon\Carbon::now()->locale('id_ID')->isoFormat('D MMMM Y') }}</p>
            <p>Kepala Biro Pemerintahan dan Otonomi Daerah</p>
            <div class="signature-line" style="margin-top: 55px; text-align: center; font-weight: bold;">
                <p>Thaufik Hidayat, S.Sos., M.Si</p>
                <p style="margin-top: -10px;">NIP. 19720621 199101 1 001</p>
            </div>
        </div>
    </div>
</body>
</html>
