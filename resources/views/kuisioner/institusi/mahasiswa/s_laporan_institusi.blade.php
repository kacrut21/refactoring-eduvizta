@php
    $moduleSegment = request()->segment(1) ?: 'laporan_evaluasi_institusi_mahasiswa';
@endphp

<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
    <table class="table table-hover table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="20%">Butir - Butir Yang Dinilai</th>
                <th class="text-center" width="10%">Nilai</th>
                <th class="text-center" width="10%">Kriteria</th>
            </tr>
        </thead>
        <tbody>
        @if (count($query) > 0)
            @php $no = $offset ?? 0; @endphp
            @foreach ($query as $index => $row)
                @if ($index)
                    <tr style="background: #F0F0F0;">
                        <td colspan="4" style="padding: 15px 10px 15px 10px;">
                            <b style="font-size: 10pt;">{{ get_field($index, 'kategori_kuisioner') }}</b>
                        </td>
                    </tr>
                @endif
                @foreach ($row as $data_evaluasi)
                    <tr class="kuisioner_{{ $data_evaluasi->ID ?? '' }}">
                        <td class="text-center">{{ ++$no }}.</td>
                        <td>{!! $data_evaluasi->Pernyataan ?? '' !!}</td>
                        <td class="text-center">
                            @php $nilai = $nilaiEdom[$data_evaluasi->ID] ?? 0; @endphp
                            {{ number_format($nilai, 1) }}
                        </td>
                        <td class="text-center">
                            {{ ($nilai != 'nan' && $nilai > 0) ? getKriteriaKuisioner(number_format($nilai, 1)) : '' }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
        @else
            <tr>
                <td colspan="4" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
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
