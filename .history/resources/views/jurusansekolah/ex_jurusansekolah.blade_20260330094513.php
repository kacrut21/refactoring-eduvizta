<h5><center>DAFTAR DATA JURUSAN SEKOLAH</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Program Studi</th>
    </tr>
    @php $no = 0; $arrNamaProdi = []; @endphp
    @foreach($query as $row)
        <tr class="jurusansekolah_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td>{{ $row->Kode ?? '' }}</td>
            <td>{{ $row->Nama ?? '' }}</td>
            <td>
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
