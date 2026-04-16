<html>
<head>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; }
        th { background: #f1f1f1; }
    </style>
</head>
<body>
    <h3>{{ __('programstudi.title') }}</h3>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>{{ __('programstudi.ProdiID') }}</th>
                <th>{{ __('programstudi.ProdiDiktiID') }}</th>
                <th>{{ __('programstudi.Nama') }}</th>
                <th>{{ __('programstudi.JenjangID') }}</th>
                <th>{{ __('programstudi.KaProdiID') }}</th>
                <th>{{ __('programstudi.Status') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($query as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->ProdiID }}</td>
                    <td>{{ $row->ProdiDiktiID }}</td>
                    <td>{{ $row->Nama }}</td>
                    <td>{{ $row->JenjangLabel ?? '' }}</td>
                    <td>{{ $row->KaProdiLabel ?? '' }}</td>
                    <td>{{ $row->StatusLabel ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
