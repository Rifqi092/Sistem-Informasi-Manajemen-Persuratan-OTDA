<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Surat Laporan Perjalanan Dinas</title>
    <style>
        body {
            font-size: 12px; /* Default font size for better readability */
        }
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px; /* Table font size */
        }
        thead th, tr td {
            border: black solid 1px;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }
        ul li {
            text-align: left;
        }
        img {
            max-height: 150px; /* Increased maximum height for the kop */
            width: auto; /* Maintain aspect ratio */
            margin-bottom: 10px; /* Add spacing below the kop */
        }
        .signature {
            font-size: 12px; /* Signature font size */
        }
    </style>
</head>
<body>
    <center>
        <img src="{{ $kop }}" alt="Kop Surat">
        <h4 style="font-size: 16px;">Laporan Surat Laporan Perjalanan Dinas</h4>
    </center>
    <p style="font-size: 12px;">Bulan {{ $bulan }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Nomor SPT</th>
                <th>Nomor SPD</th>
                <th>Tanggal Surat</th>
                <th>Manfaat (Outcome)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $laporan)
                <tr>
                    <td>{{ $laporan->suratPerjalananDinas->suratPerintahTugas->nomor_surat }}</td>
                    <td>{{ $laporan->suratPerjalananDinas->nomor_surat }}</td>
                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal_surat)->format('d-m-Y') }}</td>
                    <td style="text-align: left;">{{ $laporan->outcome }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <div style="position: relative; width: 100%; text-align: center; display: flex; justify-content: end; page-break-inside: avoid; min-height: 150px;">
        <div class="signature" style="position: absolute; right: 0; width: 30%; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; font-size: 15px;">
            <p>Banjarbaru, {{ \Carbon\Carbon::now()->locale('id_ID')->isoFormat('D MMMM Y') }}</p>
            <p>Kepala Biro Pemerintahan dan Otonomi Daerah,</p>
            <div class="signature-line" style="margin-top: 55px; text-align: center; font-weight: bold;">
                <p>Thaufik Hidayat, S.Sos., M.Si</p>
                <p style="margin-top: -10px;">NIP. 19720621 199101 1 001</p>
            </div>
        </div>
    </div>
</body>
</html>
