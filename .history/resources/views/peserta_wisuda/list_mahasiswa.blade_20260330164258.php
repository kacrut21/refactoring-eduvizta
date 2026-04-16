<table width="100%" class="table table-hover table-bordered table-responsive block tablesorter">
    <thead>
        <tr>
            <th class="center" width="2%">
                <input type="checkbox" id="selectAll"/>
            </th>
            <th>NPM</th>
            <th>Nama</th>
            <th>Prodi</th>
        </tr>
    </thead>
    <tbody>
    @php $i = 0; @endphp
    @foreach($mahasiswa as $row)
        <tr class="wisudawan_{{ $row->ID }}">
            <td class="center hidden-phone">
                <input type="checkbox" value="{{ $row->ID }}" id="MhswID{{ $i++ }}" name="MhswID[]" onclick="jumlah_mhs()" />
            </td>
            <td>{{ $row->NPM }}</td>
            <td>{{ $row->Nama }}</td>
            <td>{{ $row->Prodi }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<script>
$('#selectAll').click(function(e){
    var table = $(e.target).closest('table');
    $('td input:checkbox', table).prop('checked', this.checked);
    jumlah_mhs();
});
</script>