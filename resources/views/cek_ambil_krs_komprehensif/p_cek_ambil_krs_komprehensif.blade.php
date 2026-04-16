<style>
body { font-family: Arial, sans-serif; font-size: 12px; }
table { width: 100%; border-collapse: collapse; }
th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
th { background: #f2f2f2; }
</style>

{!! cetak_header() !!}

<h5>Data Syarat KRS Komprehensif</h5>
<table>
    <thead>
        <tr>
            <th style="width: 3%;">No.</th>
            <th width="20%">Program Kuliah</th>
            <th width="20%">Program Studi</th>
            <th width="20%">Syarat Sudah Melalui Tahap?</th>
            <th width="10%">Minimal SKS Lulus</th>
            <th width="20%">Toleransi Nilai Huruf</th>
            <th width="5%">Ada Biaya Khusus</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 0; @endphp
        @foreach ($query as $row)
            <tr>
                <td>{{ ++$no }}.</td>
                <td>{{ get_field($row->ProgramID, 'program') }}</td>
                <td>{{ get_field($row->JenjangID, 'jenjang') }} {{ get_field($row->ProdiID, 'programstudi') }}</td>
                <td>
                    @foreach (explode(',', (string) $row->SyaratMK) as $jenis)
                        @if ($jenis)
                            - {{ get_field($jenis, 'jenismatakuliah') }}<br>
                        @endif
                    @endforeach
                </td>
                <td>{{ $row->MinimalSKS }} SKS</td>
                <td>
                    @foreach (json_decode($row->Except, true) ?: [] as $ex)
                        - Nilai Huruf {{ $ex['Huruf'] ?? '' }} Maksimal {{ $ex['Maks'] ?? 0 }} Matakuliah<br>
                    @endforeach
                </td>
                <td>{{ $row->AdaBiayaKhusus }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
