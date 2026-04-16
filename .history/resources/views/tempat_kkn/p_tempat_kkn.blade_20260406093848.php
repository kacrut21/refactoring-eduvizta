<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}

<h5>{{ strtoupper('Data Tempat KKN') }}</h5>

<table class="table">
    <thead>
        <tr>
            <th class="center" width="2%">No.</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Dosen</th>
            <th>Tahun Akademik</th>
            <th>Kuota Mahasiswa</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @php $no = $offset ?? 0; @endphp
    @foreach($query as $row)
        <tr class="tempat_kkn_{{ $row->ID }}">
            <td class="center">{{ ++$no }}.</td>
            <td>{{ $row->Nama }}</td>
            <td>{{ $row->Alamat }}</td>
            <td><b>{{ $row->NIDN }}</b> <br> {{ $row->NamaDosen }}</td>
            <td>{{ get_field($row->TahunID, 'tahun') }}</td>
            <td>{{ $row->Kuota }} Org</td>
            <td class="text-center">
                @if ($row->StatusPublish == 0)
                    <label class="badge badge-danger">Belum Aktif</label>
                @elseif ($row->StatusPublish == 1)
                    <label class="badge badge-success">Aktif</label>
                @elseif ($row->StatusPublish == 2)
                    <label class="badge badge-info">Selesai</label>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
