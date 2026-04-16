@php
    $moduleSegment = request()->segment(1) ?: 'edom_matakuliah';
    $arr_prodi = DB::table('programstudi')->select('ID', 'ProdiID', 'Nama', 'JenjangID')->get()->keyBy('ID');
    $arr_nama_jenjang = DB::table('jenjang')->pluck('Nama', 'ID');
@endphp

<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table width="100%" class="table table-hover table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th width="8%">MKKode</th>
                <th width="25%">Nama </th>
                <th width="10%">Program Studi</th>
                <th width="2%">Kelas</th>
                <th width="10%">Dosen</th>
                <th width="2%">Nilai</th>
                <th width="2%">Kriteria</th>
                <th width="10%">Cetak</th>
            </tr>
        </thead>
        <tbody>
        @if (count($query) > 0)
            @php $no = $offset; @endphp
            @foreach ($query as $row)
                <tr class="kuisioner_{{ $row->ID ?? '' }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td class="text-center">{{ $row->MKKode ?? '' }}</td>
                    <td>
                        <a href="{{ url($moduleSegment . '/dosen/' . ($row->ID ?? '') . '/' . ($TahunSemester ?? '')) }}">
                            {{ $row->Nama ?? '' }}
                        </a>
                        <br>
                        <label class="badge badge-secondary">Semester {{ $row->Semester ?? '' }}</label>
                    </td>
                    <td class="text-center">
                        @php
                            $programstudi = $arr_prodi[$row->ProdiID] ?? null;
                            if ($programstudi) {
                                echo ($arr_nama_jenjang[$programstudi->JenjangID] ?? '') . '-' . ($programstudi->Nama ?? '') . '-' . ($row->DosenIDN ?? '');
                            }
                        @endphp
                    </td>
                    <td class="text-center">{{ get_field($row->KelasID ?? '', 'kelas') }}</td>
                    <td>
                        @php
                            $dosenAnggota = $row->DosenAnggota ? explode(",", $row->DosenAnggota) : [];
                            array_unshift($dosenAnggota, $row->DosenID);
                        @endphp
                        @if (count($dosenAnggota) > 0)
                            <ol>
                                @foreach ($dosenAnggota as $value)
                                    <li>{{ get_field($value, 'dosen') }}</li>
                                @endforeach
                            </ol>
                        @endif
                    </td>
                    <td class="text-center">
                        {{ $nilaiEdom[$row->ID] ?? 0 }}
                    </td>
                    <td class="text-center">
                        {{ getKriteriaKuisioner($nilaiEdom[$row->ID] ?? 0) }}
                    </td>
                    <td class="text-center">
                        <div>
                            <a onclick="cetakKuisionerPDF('{{ $row->ID ?? '' }}');" class="btn btn-sm btn-danger text-white"><i class="icon-download-alt"></i> PDF</a><br><br>
                            <a onclick="cetakKuisioner('{{ $row->ID ?? '' }}');" class="btn btn-sm btn-success text-white"><i class="icon-download-alt"></i> Excel</a>
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="9" class="text-center"><b>Maaf Data Tidak Ditemukan !</b></td>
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
