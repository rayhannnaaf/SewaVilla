<!doctype html>
<html lang="id"><head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<style>
@page { margin: 28px 32px; }
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #0f172a; }
h1 { font-size: 18px; color: #2563eb; margin: 0 0 2px; }
h2 { font-size: 13px; margin: 0 0 4px; }
.meta { color: #64748b; margin-bottom: 12px; }
table { width: 100%; border-collapse: collapse; }
th { background: #2563eb; color: #fff; text-align: left; padding: 6px 7px; font-size: 9px; }
td { padding: 6px 7px; border-bottom: 1px solid #e2e8f0; }
.r { text-align: right; } .c { text-align: center; }
.total td { font-weight: bold; border-bottom: 0; }
</style></head><body>
<h1>Singgah</h1>
<h2>Laporan Properti</h2>
<div class="meta">Pemilik: {{ $pemilik }} &nbsp;|&nbsp; {{ $status ? 'Status: ' . ucfirst($status) : 'Semua status' }} &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
<table>
<thead><tr><th class="c" style="width:4%">No</th><th>Properti</th><th>Kota</th><th>Tipe</th><th class="r">Harga / malam</th><th class="c">Kap.</th><th class="c">Status</th><th class="c">Pesanan</th><th class="r">Pendapatan</th></tr></thead>
<tbody>
@forelse ($rows as $r)
<tr>
<td class="c">{{ $loop->iteration }}</td><td>{{ $r->nama }}</td><td>{{ $r->kota }}</td><td>{{ ucfirst($r->tipe) }}</td>
<td class="r">{{ rupiah($r->harga_malam) }}</td><td class="c">{{ $r->kapasitas }}</td><td class="c">{{ ucfirst($r->status) }}</td>
<td class="c">{{ (int) $r->jml_pesanan }}</td><td class="r">{{ rupiah($r->pendapatan) }}</td>
</tr>
@empty
<tr><td colspan="9" class="c" style="color:#64748b;padding:14px">Belum ada data properti.</td></tr>
@endforelse
</tbody>
@if ($rows->count())
<tfoot><tr class="total"><td colspan="7" class="r">Total {{ $rows->count() }} properti</td><td class="c">{{ (int) $rows->sum('jml_pesanan') }}</td><td class="r">{{ rupiah($rows->sum('pendapatan')) }}</td></tr></tfoot>
@endif
</table>
</body></html>