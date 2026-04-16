@php
    $moduleSegment = request()->segment(1) ?: 'edom_prodi';
    $prodi = get_id($prodiID, "programstudi");
    $sumKat = [];
@endphp

@extends('layouts.template1')
@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="card-title m-0">Detail EDOM</h5>
    </div>
    <div class="card-body">
        <div class="form-row">
            <div class="form-group col-md-12 mb-1">
                <label class="col-label-form font-size-14">Program Studi</label>
                <div class="controls font-size-16">
                    {{ get_field($prodi->JenjangID ?? '', "jenjang") }} | {{ $prodi->Nama ?? '' }}
                </div>
            </div>
            <div class="form-group col-md-12 mb-1">
                <label class="col-label-form font-size-14">Tahun Akademik</label>
                <div class="controls font-size-16">
                    {{ get_field($tahunID, 'tahun') }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="mb-2">
            <a class="btn btn-danger" href="{{ url($moduleSegment) }}"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="text-center" width="2%">No.</th>
                        <th class="text-center" width="8%">Kode MK</th>
                        <th class="text-center" width="25%">Nama</th>
                        <th class="text-center" width="25%">Dosen Pengampu</th>
                        <th class="text-center" width="5%">Kelas</th>
                        @foreach ($NamaKategori as $keyNama => $Nama)
                            <th class="text-center">{{ $Nama }}</th>
                        @endforeach
                        <th class="text-center" style="width: 8%;">Total</th>
                        <th class="text-center" style="width: 8%;">Nilai EDOM</th>
                        <th class="text-center" style="width: 8%;">Kriteria</th>
                    </tr>
                </thead>
                <tbody>
                @if (count($data) > 0)
                    @php $no = 0; $i = 0; @endphp
                    @foreach ($data as $key => $row)
                        <tr>
                            <td class="text-center">{{ ++$no }}.</td>
                            <td>{{ get_field(get_field($key, 'jadwal', 'DetailKurikulumID'), 'detailkurikulum', 'MKKode') }}</td>
                            <td>
                                <a href="{{ url($moduleSegment . '/dosen/' . $prodiID . '/' . $tahunID . '/' . $key) }}">
                                    {{ get_field(get_field($key, 'jadwal', 'DetailKurikulumID'), 'detailkurikulum') }}
                                </a>
                            </td>
                            <td>
                                @php
                                    $list_dosen = [];
                                    $dosen_id = get_field($key, 'jadwal', 'DosenID');
                                    if (!empty($dosen_id)) {
                                        $nama_koor = get_field($dosen_id, 'dosen', 'Nama');
                                        if (!empty($nama_koor)) {
                                            $list_dosen[] = $nama_koor . " <strong>(K)</strong>"; 
                                        }
                                    }
                                    $dosen_anggota_str = get_field($key, 'jadwal', 'DosenAnggota');
                                    if (!empty($dosen_anggota_str)) {
                                        $arr_anggota = explode(',', $dosen_anggota_str);
                                        foreach ($arr_anggota as $id_anggota) {
                                            $id_anggota = trim($id_anggota); 
                                            if (!empty($id_anggota) && $id_anggota !== '-') {
                                                $nama_anggota = get_field($id_anggota, 'dosen', 'Nama');
                                                if (!empty($nama_anggota)) {
                                                    $list_dosen[] = $nama_anggota;
                                                }
                                            }
                                        }
                                    }
                                    echo implode('<br>', $list_dosen);
                                @endphp
                            </td>
                            <td class="text-center">{{ get_field(get_field($key, 'jadwal', 'KelasID'), 'kelas') }}</td>
                            @foreach ($row as $key2 => $row2)
                                @php $sumKat[$key2] = ($sumKat[$key2] ?? 0) + $row2; @endphp
                                <td class="text-center">{{ $row2 }}</td>
                            @endforeach
                            <td class="text-center">{{ $sumEdom[$key] ?? 0 }}</td>
                            <td class="text-center">
                                @php
                                    $nilaiEdom = number_format((($sumEdom[$key] ?? 0) / ($sumTotal[$key] ?: 1)) * 100, 1);
                                    echo $nilaiEdom;
                                @endphp
                            </td>
                            <td class="text-center">{{ getKriteriaKuisioner($nilaiEdom) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <th colspan='5' style="text-align:right">Jumlah</th>
                        @foreach ($NamaKategori as $keyk => $rowk)
                            <th style="text-align:right">{{ $sumKat[$keyk] ?? 0 }}</th>
                        @endforeach
                        <th style="text-align:right">{{ array_sum($sumEdom) }}</th>
                        <th colspan="2" style="background-color:#ddd"></th>
                    </tr>
                    <tr>
                        <th style="text-align: center;" colspan="{{ intval($JmlNamaKategori + 6) }}"> RATA-RATA</th>
                        <th style="text-align: center;">
                            @php
                                $nilaiTotalEdom = number_format((array_sum($sumEdom) / (array_sum($sumTotal) ?: 1)) * 100, 1, '.', '.');
                                echo $nilaiTotalEdom;
                            @endphp
                        </th>
                        <th style="text-align: center;">{{ getKriteriaKuisioner($nilaiTotalEdom) }}</th>
                    </tr>
                @else
                    <tr>
                        <td colspan="{{ intval($JmlNamaKategori + 9) }}" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
                    </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
