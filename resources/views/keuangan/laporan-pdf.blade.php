<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1a2e26; }
    .header { text-align: center; padding: 16px 0 12px; border-bottom: 2px solid #1e6f5c; margin-bottom: 16px; }
    .header h1 { font-size: 16px; font-weight: 700; color: #1e6f5c; }
    .header p  { font-size: 11px; color: #4d8070; margin-top: 3px; }
    .meta { display: flex; gap: 40px; margin-bottom: 16px; font-size: 11px; }
    .meta strong { display: block; color: #6b8f7e; }
    .section-title { font-size: 12px; font-weight: 700; color: #1e6f5c; margin: 14px 0 6px; border-bottom: 1px solid #dde8e3; padding-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; font-size: 10.5px; margin-bottom: 6px; }
    thead th { background: #e8f5f1; color: #1e6f5c; padding: 6px 8px; text-align: left; font-weight: 700; }
    tbody td { padding: 5px 8px; border-bottom: 1px solid #f0f5f2; }
    .total-row td { font-weight: 700; background: #f5faf7; border-top: 1.5px solid #c6ddd5; }
    .align-right { text-align: right; }
    .summary-box { border: 1.5px solid #1e6f5c; border-radius: 6px; padding: 12px 16px; margin-top: 16px; }
    .summary-row { display: flex; justify-content: space-between; margin-bottom: 6px; }
    .summary-row.saldo { font-size: 13px; font-weight: 700; margin-top: 8px; border-top: 1px solid #dde8e3; padding-top: 8px; }
    .footer { margin-top: 24px; text-align: right; font-size: 10px; color: #7aaa94; }
</style>
</head>
<body>

<div class="header">
    <h1>LAPORAN KEUANGAN SANTUNAN ANAK YATIM</h1>
    <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}</p>
</div>

<div class="meta">
    <div><strong>Total Pemasukan</strong>Rp {{ number_format($ringkasan->total_pemasukan, 0, ',', '.') }}</div>
    <div><strong>Total Pengeluaran</strong>Rp {{ number_format($ringkasan->total_pengeluaran, 0, ',', '.') }}</div>
    <div><strong>Saldo Akhir</strong>Rp {{ number_format($ringkasan->saldo, 0, ',', '.') }}</div>
</div>

{{-- Pemasukan --}}
<div class="section-title">RINCIAN PEMASUKAN</div>
<table>
    <thead>
        <tr>
            <th style="width:30px;">No</th>
            <th>Uraian</th>
            <th>Donatur</th>
            <th>Tanggal</th>
            <th class="align-right">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pemasukan as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->uraian }}</td>
            <td>{{ $p->donatur->nama ?? '—' }}</td>
            <td>{{ $p->tanggal->format('d/m/Y') }}</td>
            <td class="align-right">{{ number_format($p->jumlah, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="4">TOTAL PEMASUKAN</td>
            <td class="align-right">{{ number_format($ringkasan->total_pemasukan, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

{{-- Pengeluaran --}}
<div class="section-title">RINCIAN PENGELUARAN</div>
<table>
    <thead>
        <tr>
            <th style="width:30px;">No</th>
            <th>Uraian</th>
            <th>Tanggal</th>
            <th class="align-right">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pengeluaran as $i => $p)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->uraian }}</td>
            <td>{{ $p->tanggal->format('d/m/Y') }}</td>
            <td class="align-right">{{ number_format($p->jumlah, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="3">TOTAL PENGELUARAN</td>
            <td class="align-right">{{ number_format($ringkasan->total_pengeluaran, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

{{-- Summary --}}
<div class="summary-box">
    <div class="summary-row"><span>Total Pemasukan</span><span>Rp {{ number_format($ringkasan->total_pemasukan, 0, ',', '.') }}</span></div>
    <div class="summary-row"><span>Total Pengeluaran</span><span>Rp {{ number_format($ringkasan->total_pengeluaran, 0, ',', '.') }}</span></div>
    <div class="summary-row saldo">
        <span>SALDO AKHIR</span>
        <span style="color:{{ $ringkasan->saldo >= 0 ? '#065f46' : '#991b1b' }}">
            Rp {{ number_format($ringkasan->saldo, 0, ',', '.') }}
        </span>
    </div>
</div>

<div class="footer">
    Dokumen ini digenerate otomatis oleh Sistem Santunan Anak Yatim
</div>

</body>
</html>