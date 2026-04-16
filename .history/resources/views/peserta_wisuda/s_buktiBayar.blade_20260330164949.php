<div class="row-fluid">
    <div class="span12">
        <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered tablesorter">
            <thead>
                <tr>
                    <th class="center" width="2%">No.</th>
                    <th width="25%">Nama Mahasiswa</th>
                    <th width="15%">NPM</th>
                    <th width="15%">Tanggal Upload</th>
                    <th width="15%">File Bukti</th>
                    <th width="15%">Bayar Wisuda?</th>
                </tr>
            </thead>
            <tbody>
            @php $no = $offset; @endphp
            @if($query && count($query) > 0)
                @foreach($query as $row)
                    <tr class="agama_{{ $row->ID }}">
                        <td class="center">{{ ++$no }}.</td>
                        <td>{{ $row->Nama }}</td>
                        <td>{{ $row->NPM }}</td>
                        <td>{{ $row->TanggalInput }}</td>
                        <td><a href="{{ asset('dev/mahasiswa/' . $row->NPM . '/document/keuangan/bukti_pembayaran/' . $row->File) }}" target="_blank" onclick="update('{{ $row->ID }}')">{{ $row->File }}</a></td>
                        <td>{{ ((string) $row->Wisuda === '1') ? 'Ya' : 'Tidak' }}</td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="6">Tidak ada data ditemukan...</td></tr>
            @endif
            </tbody>
        </table>
        </div>
    </div>
</div>