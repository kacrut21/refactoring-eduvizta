<h5><center>DAFTAR DATA MODUL GRUP</center></h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>Nama</th>
        <th>Ikon</th>
        <th>Urut</th>
    </tr>
    @php $no = 0; @endphp
    @foreach($query as $row)
        <tr class="modulgrup_{{ $row->ID }}">
            <td class="no">{{ ++$no }}.</td>
            <td>{{ $row->Nama ?? '' }}</td>
            <td>{{ $row->Ikon ?? '' }}</td>
            <td>{{ $row->Urut ?? '' }}</td>
        </tr>
    @endforeach
</table>
