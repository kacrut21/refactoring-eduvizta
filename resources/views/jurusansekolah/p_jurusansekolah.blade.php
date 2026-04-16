<link rel="stylesheet" type="text/css" href="assets/theme/css/pdf.css" />
{!! cetak_header() !!}
<table>
    <tr>
        <th class="no">No.</th>
        <th class="text-center" width="8%">Kode</th>
        <th class="text-center" width="43%">Nama</th>
        <th class="text-center" width="40%">Program Studi</th>
    </tr>

    @php $no = 0; $arrNamaProdi = []; @endphp
    @foreach($query as $row)
        <tr class="jurusansekolah_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td style="width:8%;text-align:center">{{ $row->Kode ?? '' }}</td>
            <td style="width:43%;">{{ $row->Nama ?? '' }}</td>
            <td style="width:40%;">
                @if(!empty($row->ProdiID))
                    @foreach(explode(',', $row->ProdiID) as $value)
                        @php
                            if (!isset($arrNamaProdi[$value])) {
                                $prodi = get_id($value, 'programstudi');
                                $arrNamaProdi[$value] = get_field($prodi->JenjangID, 'jenjang') . ' | ' . $prodi->Nama;
                            }
                        @endphp
                        {{ '• ' . $arrNamaProdi[$value] }}<br>
                    @endforeach
                @endif
            </td>
        </tr>
    @endforeach
</table>
