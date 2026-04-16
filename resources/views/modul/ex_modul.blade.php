<h5>DAFTAR DATA MODUL</h5>
<table border="1">
    <tr>
        <th class="no">No.</th>
        <th>Icon</th>
        <th>Grup Modul</th>
        <th>Nama</th>
        <th>Script</th>
        <th>Urut</th>
        <th>Author</th>
        <th>Keyword</th>
    </tr>
@php $no = 0; @endphp
@foreach($query as $row)
    <tr class="modul_{{ $row->ID }}">
        <td class="no">{{ ++$no }}.</td>
        <td>{{ $row->Icon ?? '' }}</td>
        <td>{{ trim(($row->NamaMaster ?? '') . ' - ' . ($row->NamaGroup ?? ''), ' -') }}</td>
        <td>{{ $row->Nama ?? '' }}</td>
        <td>{{ $row->Script ?? '' }}</td>
        <td>{{ $row->Urut ?? '' }}</td>
        <td>{{ $row->Author ?? '' }}</td>
        <td>{{ $row->Keyword ?? '' }}</td>
    </tr>
@endforeach
</table>
