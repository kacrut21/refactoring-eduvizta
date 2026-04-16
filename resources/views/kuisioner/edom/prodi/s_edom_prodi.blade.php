@php
    $moduleSegment = request()->segment(1) ?: 'edom_prodi';
    $arr_nama_jenjang = DB::table('jenjang')->pluck('Nama', 'ID');
@endphp

<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
    <table class="table table-hover table-bordered">
        <thead>
            <tr class="bg-primary text-white">
                <th class="text-center" width="2%">No.</th>
                <th width="25%">Nama </th>
                <th width="2%">Nilai</th>
                <th width="2%">Kriteria</th>
                <th width="10%">Cetak</th>
            </tr>
        </thead>
        <tbody>
        @if (count($query) > 0)
            @php $no = $offset ?? 0; @endphp
            @foreach ($query as $row)
                <tr class="kuisioner_{{ $row->ID ?? '' }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        <a href="{{ url($moduleSegment . '/mk/' . ($row->ID ?? '') . '/' . ($TahunSemester ?? '')) }}">
                            {{ $arr_nama_jenjang[$row->JenjangID] ?? '' }}-{{ $row->Nama ?? '' }}
                        </a>
                    </td>
                    <td class="text-center">
                        @php 
                            $divisor = ($row->Skala ?? 1) * ($row->RecData ?? 1);
                            $nilaiEdom = number_format(($row->JumlahRate / ($divisor ?: 1)) * 100, 1);
                        @endphp
                        {{ $nilaiEdom }}
                    </td>
                    <td class="text-center">
                        {{ getKriteriaKuisioner($nilaiEdom) }}
                    </td>
                    <td class="text-center">
                        <div>
                            <a onclick="cetakKuisioner('{{ $row->ID ?? '' }}');" class="btn btn-sm btn-success text-white"><i class="icon-download-alt"></i> Excel</a>
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="5" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
            </tr>
        @endif
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-md-12">
        {!! $link ?? '' !!}
    </div>
</div>
