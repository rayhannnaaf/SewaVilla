@can('konfirmasi', $b)
<form class="rowf" method="post" action="{{ route('pemesanan.konfirmasi', $b) }}">@csrf @method('PATCH')<button class="mini" type="submit">Konfirmasi</button></form>
@endcan
@can('update', $b)
<a class="mini" href="{{ route('pemesanan.edit', $b) }}">Ubah</a>
@endcan
@can('batal', $b)
<form class="rowf" method="post" action="{{ route('pemesanan.batal', $b) }}" onsubmit="return confirm('Batalkan pemesanan ini?')">@csrf @method('PATCH')<button class="mini" type="submit">Batalkan</button></form>
@endcan
@can('delete', $b)
<form class="rowf" method="post" action="{{ route('pemesanan.destroy', $b) }}" onsubmit="return confirm('Hapus pemesanan ini secara permanen?')">@csrf @method('DELETE')<button class="mini" type="submit">Hapus</button></form>
@endcan