<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Surat</title>
    <style>
        body { font-family: sans-serif; }
        h2 { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Laporan Surat {{ ucfirst($laporan->tipeLaporan) }}</h2>
    <p><strong>Nomor Surat:</strong> {{ $surat->nomor_surat }}</p>
    <p><strong>Tanggal Dibuat:</strong> {{ $laporan->tanggalDibuat }}</p>
</body>
</html>
