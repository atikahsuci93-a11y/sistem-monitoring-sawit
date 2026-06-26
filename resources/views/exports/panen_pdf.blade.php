<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Laporan Panen</title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #059669; color: white; }
    .header { text-align: center; margin-bottom: 20px; }
    .header h1 { margin: 0; color: #059669; }
    .header p { margin: 5px 0; color: #666; }
  </style>
</head>
<body>
  <div class="header">
    <h1>Laporan Panen Kebun</h1>
    <p>Periode: {{ ucfirst($filter) }} - {{ $bulan }}/{{ $tahun }}</p>
    <p>Dicetak: {{ date('d M Y H:i') }}</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Kebun</th>
        <th>Pemanen</th>
        <th>Jumlah</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($panens as $index => $panen)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $panen->tanggal_panen->format('d/m/Y') }}</td>
        <td>{{ $panen->lokasiKebun->nama_kebun ?? '-' }}</td>
        <td>{{ $panen->tenagaPemanen->nama ?? '-' }}</td>
        <td>{{ number_format($panen->jumlah, 2) }} {{ $panen->satuan }}</td>
        <td>{{ $panen->status }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>

