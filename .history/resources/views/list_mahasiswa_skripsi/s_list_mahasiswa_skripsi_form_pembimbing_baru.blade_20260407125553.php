@php
    $moduleSegment = request()->segment(1) ?: 'c_list_mahasiswa_skripsi';
    $allDosen = collect(app(\App\Services\ListMahasiswaSkripsiService::class)->buildDosenMap());
@endphp

<p>{!! $total_row !!}</p>
<div class="row">
    <div class="table-responsive">
        <table width="100%" class="table table-hover table-bordered ">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="10%">Tahun Akademik</th>
                    <th class="text-center" width="15%">Nama Mahasiswa</th>
                    <th class="text-center" width="10%">Program</th>
                    <th class="text-center" width="10%">Prodi</th>
                    <th class="text-center" width="8%">IPK Terakhir</th>
                    <th class="text-center" width="8%">Jumlah SKS</th>
                    <th class="text-center" width="5%">Judul</th>
                    <th class="text-center" width="5%">Judul<br> Alternatif</th>
                    <th class="text-center" width="8%">Pembimbing<br> Akademik</th>
                    <th class="text-center" width="10%">Pembimbing Skripsi</th>
                    <th class="text-center" width="10%">Pembimbing Proposal</th>
                    @if ($hilangkan_dosen_kbk != '1')
                        <th class="text-center" width="10%">Dosen KBK</th>
                    @endif
                    <th class="text-center" width="25%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; @endphp
                @if (count($query) > 0)
                    @foreach ($query as $row)
                        @php
                            $ipk = view_ipk($row->MhswID);
                            if (!$ipk->JmlSKS) {
                                $ipk->JmlSKS = 0;
                            }
                            $pembimbingSkripsi = array_values(array_filter(explode(',', (string) $row->PembimbingSkripsi), fn ($value) => $value !== '' && $value !== '-'));
                            $pembimbingProposal = array_values(array_filter(explode(',', (string) $row->PembimbingProposal), fn ($value) => $value !== '' && $value !== '-'));
                        @endphp
                        <tr class="list_mahasiswa_skripsi_{{ $row->ID }}">
                            <td>{{ ++$no }}</td>
                            <td>{{ $row->NamaTahun }}</td>
                            <td><b>{{ $row->NPM }}</b><br>{{ $row->Nama }}</td>
                            <td>{{ $row->NamaProgram }}</td>
                            <td>{{ $row->NamaProdi }}</td>
                            <td align="center">{{ $ipk->IPK }}</td>
                            <td align="center">{{ $ipk->JmlSKS }} SKS</td>
                            <td>
                                @if (!empty($row->SkripsiID))
                                    <a class="btn btn-primary" href="javascript:void(0);" onclick="load_modal('Lihat Judul {{ $row->NPM }}','{{ url($moduleSegment . '/detail_judul/' . $row->SkripsiID) }}')">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if (!empty($row->SkripsiID))
                                    <a class="btn btn-secondary" href="javascript:void(0);" onclick="load_modal('Lihat Judul Alternatif {{ $row->NPM }}','{{ url($moduleSegment . '/detail_judul_alt/' . $row->SkripsiID) }}')">
                                        Lihat
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td style="text-align: center;">{{ $row->Pembimbing ?: '-' }}</td>
                            <td style="width:10%">
                                @if (!empty($pembimbingSkripsi) || ($hilangkan_dosen_kbk != '1' && $row->ApprovalDosenKBK == '1'))
                                    @foreach ($pembimbingSkripsi as $index => $value)
                                        @php $dos = $allDosen->get($value); @endphp
                                        @if ($dos)
                                            - {{ trim(($dos->Title ? $dos->Title . ' ' : '') . $dos->Nama . ($dos->Gelar ? ' ' . $dos->Gelar : '')) }} <br> <label class="badge badge-success">Pembimbing {{ $index + 1 }}</label> <br>
                                        @endif
                                    @endforeach
                                @else
                                    -- Harus Di Approval Dosen KBK Terlebih Dahulu --
                                @endif
                            </td>
                            <td style="width:10%">
                                @foreach ($pembimbingProposal as $index => $value)
                                    @php $dos = $allDosen->get($value); @endphp
                                    @if ($dos)
                                        - {{ trim(($dos->Title ? $dos->Title . ' ' : '') . $dos->Nama . ($dos->Gelar ? ' ' . $dos->Gelar : '')) }}<br> <label class="badge badge-success">Pembimbing {{ $index + 1 }}</label> <br>
                                    @endif
                                @endforeach
                            </td>
                            @if ($hilangkan_dosen_kbk != '1')
                            <td style="width: 15%;">
                                <select id="DosenKBK_{{ $row->ID }}" class="DosenKBK form-control" disabled>
                                    <option value="" {{ empty($row->DosenID) ? 'selected' : '' }}>-- Pilih Dos KBK --</option>
                                    @foreach ($ListDosenDosenKBK as $LD)
                                        <option value="{{ $LD->ID }}" {{ $row->DosenKBK == $LD->ID ? 'selected' : '' }}>{{ $LD->Title . ' ' . $LD->Nama . ', ' . $LD->Gelar }} ({{ $LD->JumlahBimbingan }} Mhsw Bimbingan)</option>
                                    @endforeach
                                </select><br>
                                <button type="button" class="btn btn-sm btn-success btn-b-kbk{{ $row->ID }}" style="margin-top:10px" onclick="eDosKBK({{ $row->ID }},'e')"><i class="fa fa-edit"></i></button>
                                <button type="button" class="btn btn-sm btn-info btn-a-kbk{{ $row->ID }}" onclick="sDosKBK({{ $row->ID }})" style="margin-top:10px;display:none"><i class="fa fa-save"></i></button>
                                <button type="button" class="btn btn-sm btn-danger btn-a-kbk{{ $row->ID }}" style="margin-top:10px;display:none" onclick="eDosKBK({{ $row->ID }},'c')"><i class="fa fa-times"></i></button>
                            </td>
                            @endif
                            <td>
                                @if ($row->SkripsiID)
                                    <div class="btn-group btn-block">
                                        <button type="button" class="btn btn-success dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Aksi <i class="mdi mdi-chevron-down"></i></button>
                                        <div class="dropdown-menu">
                                            @if ($row->MengajukanSidang != 1)
                                                <a class="dropdown-item" href="javascript:void(0)" onclick="ubah_data('{{ $row->ID }}')"><i class="fa fa-pencil-alt mr-1"></i>Ubah Data</a>
                                            @endif
                                            <a class="dropdown-item" href="javascript:void(0)" onclick="get_pengajuan('{{ $row->ID }}')"><i class="fa fa-user-plus mr-1"></i>Set Pembimbing</a>
                                        </div>
                                    </div>
                                @else
                                    <span style="text-align: center;">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="15" style="text-align: center;"><h5>======== Data Kosong ==========</h5></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<div class="row-fluid">
    <div class="span2"></div>
    <div class="span10">{!! $link !!}</div>
    <div class="clearfix"></div>
    <div class="separator bottom"></div>
</div>

<div id="ubah-data"></div>
<div id="ubah-data-judul"></div>

<script type="text/javascript">
autocompletebyclass('PembimbingSkripsi');
autocompletebyclass('PembimbingProposal');
autocompletebyclass('DosenKBK');

function get_pengajuan(id) {
    $.ajax({
        type: 'POST',
        url: "{{ url($moduleSegment . '/get_pengajuan') }}",
        data: {
            _token: '{{ csrf_token() }}',
            ID: id
        },
        success: function(data) {
            $('#ubah-data').html(data);
        }
    });
}

function ubah_data(id) {
    $.ajax({
        type: 'POST',
        url: "{{ url($moduleSegment . '/ubah_data') }}",
        data: {
            _token: '{{ csrf_token() }}',
            ID: id
        },
        success: function(data) {
            $('#ubah-data-judul').html(data);
        }
    });
}

function eDosKBK(id, tipe) {
    $('.btn-a-kbk' + id).toggle();
    $('.btn-b-kbk' + id).toggle();
    if (tipe == 'c') {
        $('#DosenKBK_' + id).attr('disabled', true);
    }
    if (tipe == 'e') {
        $('#DosenKBK_' + id).removeAttr('disabled');
    }
}

function sDosKBK(id) {
    $.ajax({
        url: "{{ url($moduleSegment . '/edit_dosen_kbk') }}",
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            ID: id,
            PembimbingID: $('#DosenKBK_' + id).val(),
            TahunID: '{{ $TahunID }}'
        },
        success: function(data) {
            toastr.options = {
                'closeButton': false,
                'debug': false,
                'newestOnTop': false,
                'progressBar': false,
                'positionClass': 'toast-top-left',
                'preventDuplicates': false,
                'onclick': null,
                'showDuration': '300',
                'hideDuration': '1000',
                'timeOut': '5000',
                'extendedTimeOut': '1000',
                'showEasing': 'swing',
                'hideEasing': 'linear',
                'showMethod': 'fadeIn',
                'hideMethod': 'fadeOut'
            };
            if (data === 'success') {
                toastr['success']('', 'Dosen KBK Berhasil Diterapkan. !');
                eDosKBK(id, 'c');
                filter("{{ url($moduleSegment . '/search/' . $offset) }}");
            } else {
                toastr['error']('', 'Skripsi Tidak Ditemukan');
            }
        }
    });
}
</script>
