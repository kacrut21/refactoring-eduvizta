<div class="table-responsive">
<table class="table table-bordered mb-0 table-hover tablesorter">
    <thead class="bg-primary text-white">
        <tr>
            <td width="5%;">No</td>
            <td width="5%;">Judul</td>
            <td width="5%;">Lampiran File</td>
        </tr>
    </thead>
    <tbody>
        @if (count($judul_alt) > 0)
            @foreach ($judul_alt as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->Judul }}</td>
                <td><a target="_blank" href="{{ CLIENT_HOST . 'mahasiswa/' . $skripsi->NIM . '/document/skripsi/' . $row->File }}">{{ $row->File }}</a></td>
            </tr>
            @endforeach
        @else
        <tr>
            <td colspan="3" class="text-center">Tidak Ada Data Judul Alternatif</td>
        </tr>
        @endif
    </tbody>
</table>
</div>
