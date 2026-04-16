@php
    $moduleSegment = request()->segment(1) ?: 'edom_dosen';
@endphp

<p>{!! $total_row !!}</p>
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
                <th class="text-center" width="10%">Cetak</th>
            </tr>
        </thead>
        <tbody>
        @if (count($query) > 0)
            @php $no = $offset; @endphp
            @foreach ($query as $row)
                <tr class="kuisioner_{{ $row->ID ?? '' }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td class="text-center">{{ $row->NIDN ?? '' }}</td>
                    <td>
                        <a href="{{ url($moduleSegment . '/mk/' . ($row->ID ?? '') . '/' . ($TahunSemester ?? '')) }}">
                            {{ ($row->Title ?? '') ? $row->Title . ' ' : '' }}{{ $row->NamaDosen ?? '' }}{{ ($row->Gelar ?? '') ? ' ' . $row->Gelar : '' }}
                        </a>
                    </td>
                    <td class="text-center">{{ $row->NamaProdi ?? '' }}</td>
                    <td class="text-center">
                        {{ number_format($nilaiEdomData[$row->ID] ?? 0, 1) }}
                    </td>
                    <td class="text-center">
                        {{ getKriteriaKuisioner(number_format($nilaiEdomData[$row->ID] ?? 0, 1)) }}
                    </td>
                    <td class="text-center">
                        <div style="">
                            <a onclick="cetakKuisionerPDF('{{ $row->ID ?? '' }}');" class="btn btn-sm btn-danger text-white"><i class="icon-download-alt"></i> PDF</a>
                            <a onclick="cetakKuisioner('{{ $row->ID ?? '' }}');" class="btn btn-sm btn-success text-white"><i class="icon-download-alt"></i> Excel</a>
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="7" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
            </tr>
        @endif
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>
