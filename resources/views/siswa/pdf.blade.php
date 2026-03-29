<!DOCTYPE html>
<html>
<head>
    <title>Biodata Siswa - {{ $student->nama_lengkap }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .foto { width: 120px; height: 150px; object-cover; border: 1px solid #ccc; float: right; }
        table { width: 100%; border-collapse: collapse; }
        table td { padding: 8px; vertical-align: top; }
        .label { font-weight: bold; width: 150px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KARTU BIODATA SISWA</h2>
        <p>SMK Assyafiiyah Jakarta - Jurusan RPL</p>
    </div>

    @if($student->foto)
        <img src="{{ public_path('storage/' . $student->foto) }}" class="foto">
    @endif

    <table>
        <tr>
            <td class="label">Nama Lengkap</td>
            <td>: {{ $student->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">NIS / NISN</td>
            <td>: {{ $student->nis }} / {{ $student->nisn }}</td>
        </tr>
        <tr>
            <td class="label">Tempat, Tgl Lahir</td>
            <td>: {{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">No. Telepon</td>
            <td>: {{ $student->no_telp }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td>: {{ $student->alamat }}</td>
        </tr>
    </table>

    <div style="margin-top: 50px; text-align: right;">
        <p>Jakarta, {{ date('d F Y') }}</p>
        <br><br><br>
        <p>( ____________________ )</p>
        <p>Admin Kesiswaan</p>
    </div>
</body>
</html>
