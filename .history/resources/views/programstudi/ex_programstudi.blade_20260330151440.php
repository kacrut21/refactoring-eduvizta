<table border="1">
    <thead>
        <tr>
            <th>No.</th>
            <th>{{ __('programstudi.ProdiID') }}</th>
            <th>{{ __('programstudi.ProdiDiktiID') }}</th>
            <th>{{ __('programstudi.Nama') }}</th>
            <th>{{ __('programstudi.NamaInggris') }}</th>
            <th>{{ __('programstudi.JenjangID') }}</th>
            <th>{{ __('programstudi.KaProdiID') }}</th>
            <th>{{ __('programstudi.Status') }}</th>
            <th>{{ __('programstudi.Email') }}</th>
            <th>{{ __('programstudi.Akreditasi') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($query as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->ProdiID }}</td>
                <td>{{ $row->ProdiDiktiID }}</td>
                <td>{{ $row->Nama }}</td>
                <td>{{ $row->NamaInggris }}</td>
                <td>{{ $row->JenjangLabel ?? '' }}</td>
                <td>{{ $row->KaProdiLabel ?? '' }}</td>
                <td>{{ $row->StatusLabel ?? '' }}</td>
                <td>{{ $row->Email }}</td>
                <td>{{ $row->Akreditasi }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
