<div class="table-responsive">
<table class="table table-bordered mb-0 table-hover tablesorter">
    <thead class="bg-primary text-white">
        <tr>
            <td width="5%;">Judul</td>
            <td width="5%;">Judul (English)</td>
            <td width="5%;">Lampiran File</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            @if (!empty(optional($skripsi)->Judul))
            <td>{{ $skripsi->Judul }}</td>
            <td>{{ $skripsi->Judul_eng }}</td>
            <td><a target="_blank" href="{{ CLIENT_HOST . 'mahasiswa/' . $skripsi->NIM . '/document/skripsi/' . $skripsi->LampiranFile }}">{{ $skripsi->LampiranFile }}</a></td>
            @else
            <td colspan="3">
                Belum Ada Judul yang diajukan
            </td>
            @endif
        </tr>
    </tbody>
</table>
</div>
