<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Laporan Pemanen</title>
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
    <h1>Laporan Performa Pemanen</h1>
    <p>Periode: {{ ucfirst($filter) }} - {{ $bulan }}/{{ $tahun }}</p>
    <p>Dicetak: {{ date('d M Y H:i') }}</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>No KTP</th>
        <th>Total Panen</th>
        <th>Total Jumlah</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($pemanens as $index => $pemanen)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $pemanen->nama }}</td>
        <td>{{ $pemanen->no_ktp ?? '-' }}</td>
        <td>{{ $pemanen->total_panen }}x</td>
        <td>{{ number_format($pemanen->total_jumlah, 0) }} Kg</td>
        <td>{{ $pemanen->status }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>

