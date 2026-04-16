@php
    $moduleSegment = request()->segment(1) ?: 'monitoring_bimbingan_proposal';
@endphp

<div class="btn-group">
    <button type="button" class="btn btn-info dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">
        <i class="mdi mdi-printer mr-1"></i> Cetak <i class="mdi mdi-chevron-down"></i>
    </button>
    <div class="dropdown-menu">
        <a onclick="cetak_kartu({{ $skripsi->ID }})" href="javascript:void(0);" class="dropdown-item">
            <i class="mdi mdi-printer"></i> {{ __('header_lang.pdf') }}
        </a>
    </div>
</div>
<div class="table-responsive mt-3">
    <table class="table table-bordered" id="dataTable1">
        <thead class="bg-info text-white">
            <tr>
                <th width="1%" class="text-center">No.</th>
                <th width="10%" class="text-center">Tanggal</th>
                <th width="20%" class="text-center">Topik Bahasan</th>
                <th width="20%" class="text-center">Pertanyaan Mahasiswa</th>
                <th width="20%" class="text-center">File Pertanyaan Mahasiswa</th>
                <th width="20%" class="text-center">Saran Dosen</th>
                <th width="10%" class="text-center">File Saran Dosen</th>
                <th width="30%" class="text-center">Pembimbing</th>
                <th width="30%" class="text-center">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $no = 0;
            @endphp
            @if(count($getBimbinganProposal) > 0)
                @foreach($getBimbinganProposal as $row)
                    <tr>
                        <td class="text-center align-middle">{{ ++$no }}</td>
                        <td class="text-center align-middle">
                            {{ tgl($row->Tanggal, '02') }}
                        </td>
                        <td class="align-middle">{{ $row->TopikBahasan }}</td>
                        <td class="align-middle">{{ $row->PertanyaanMahasiswa }}</td>
                        <td class="text-center align-middle">
                            @if(!empty($row->File))
                                <a target="_blank" href="{{ CLIENT_HOST . '/mahasiswa/' . $skripsi->NIM . '/document/skripsi/bimbingan_proposal/' . $row->File }}">
                                    <label class="text-info" style="text-align:left">{{ $row->File }}</label>
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="align-middle">{{ $row->SaranDosen }}</td>
                        <td class="text-center align-middle">
                            @if(!empty($row->FileSaranDosen))
                                <a target="_blank" href="{{ CLIENT_HOST . '/mahasiswa/' . $skripsi->NIM . '/document/skripsi/bimbingan_proposal/' . $row->FileSaranDosen }}">
                                    <label class="text-info" style="text-align:left">{{ $row->FileSaranDosen }}</label>
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center align-middle">
                            @php
                                $pem = get_id($row->DosenID, "dosen");
                                $tpem = ($pem->Title) ? $pem->Title . ' ' : '';
                                $gpem = ($pem->Gelar) ? ' ' . $pem->Gelar : '';
                            @endphp
                            {{ $tpem }}{{ $pem->Nama }}{{ $gpem }}<br><b>({{ $row->TipeDosen }})</b>
                        </td>
                        <td class="text-center align-middle">
                            @if($row->Validasi == '1')
                                <label class='text-success'>Data Sudah<br>divalidasi</label>
                            @else
                                <label class='text-danger'>Data Belum<br>Divalidasi</label>
                            @endif
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="9"><center><b>Belum Ada Data</b></center></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<script type="text/javascript">
    function cetak_kartu(SkripsiID){
        var link = 'SkripsiID=' + SkripsiID;
        window.open("{{ url($moduleSegment . '/pdf_kartu_bimbingan') }}?" + link, "_Blank");
    }
</script>
