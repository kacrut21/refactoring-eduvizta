@php
    $moduleSegment = request()->segment(1) ?: 'edom_kriteria';
@endphp

<div class="table-responsive">
    <table class="table table-hover table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="15%">Kriteria</th>
                <th class="text-center" width="5%">Jumlah</th>
                <th class="text-center" width="5%">Prosentase</th>
                <th class="text-center" width="5%">Action</th>
            </tr>
        </thead>
        <tbody>
            @php
                $kriteriaList = [
                    ['id' => '5', 'label' => 'Sangat Baik', 'count' => $s_baik],
                    ['id' => '4', 'label' => 'Baik', 'count' => $baik],
                    ['id' => '3', 'label' => 'Cukup', 'count' => $cukup],
                    ['id' => '2', 'label' => 'Kurang', 'count' => $kurang],
                    ['id' => '1', 'label' => 'Sangat Kurang', 'count' => $s_kurang],
                ];
            @endphp
            @foreach ($kriteriaList as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item['label'] }}</td>
                    <td class="text-center">{{ $item['count'] }} Dosen</td>
                    <td class="text-center">
                        {{ ($jumtot > 0) ? number_format(($item['count'] / $jumtot) * 100, 1) : 0 }} %
                    </td>
                    <td class="text-center">
                        <a class="btn btn-info text-white" onclick="load_modalLarge('List Dosen dengan Kriteria {{ $item['label'] }}', '{{ url($moduleSegment . '/lists/' . $item['id'] . '/' . $tahunSemester . '/' . $prodiID) }}', '')">Lihat</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
