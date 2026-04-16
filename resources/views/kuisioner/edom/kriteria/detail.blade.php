<div class="table-responsive">
    <table class="table table-hover table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="8%">NIDN</th>
                <th class="text-center" width="15%">Nama</th>
                <th class="text-center" width="10%">Program Studi</th>
                <th class="text-center" width="5%">Nilai</th>
                <th class="text-center" width="5%">Kriteria</th>
            </tr>
        </thead>
        <tbody>
        @if (count($dosen) > 0)
            @php $no = 0; @endphp
            @foreach ($dosen as $row)
                <tr class="kuisioner_{{ $row->ID ?? '' }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td class="text-center">{{ $row->NIDN ?? '' }}</td>
                    <td>{{ $row->Nama ?? ($row->NamaDosen ?? '') }}</td>
                    <td class="text-center">{{ $row->NamaProdi ?? '' }}</td>
                    @php
                        $nilai = $nilaiEdom[$row->ID] ?? 0;
                    @endphp
                    <td class="text-center">{{ number_format($nilai, 1) }}</td>
                    <td class="text-center">{{ getKriteriaKuisioner($nilai) }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="6" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
            </tr>
        @endif
        </tbody>
    </table>
</div>
