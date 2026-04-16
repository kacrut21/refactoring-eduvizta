<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />
@php
    $thn = explode(' ', $tahun->Nama ?? '');
@endphp
<page backleft="19mm" backtop="52mm" backright="30mm" backbottom="10mm">
    <page_header>
        <table style="margin-top:33px;margin-left:70px">
            <tr>
                <th>
                    <img src="{{ CLIENT_PATH . '/images/' . ($identitas->Gambar ?? '') }}" style="width:85px;margin:25px" />
                </th>
                <th style="width:44%;text-align:center">
                    <p style="padding:0px;margin:0px;font-size:16px;">BERITA ACARA PEMBIMBING PROPOSAL</p>
                    <p style="padding:0px;margin:0px;font-size:16px;">PROPOSAL</p>
                    <p style="padding:0px;margin:0px;font-size:13px;"><i>Minutes of Meeting – Thesis Advisement</i></p>
                    <p style="padding:0px;margin:0px;font-size:13px;">&nbsp;</p>
                    <p style="padding:0px;margin:0px;font-size:16px;">Semester {{ $thn[1] ?? '' }}</p>
                    <p style="padding:0px;margin:0px;font-size:16px;">Tahun Akademik {{ $thn[0] ?? '' }}</p>
                </th>
                <th style="vertical-align:top;width:20%">
                    <table style="font-weight:unset;margin-top:10px;font-size:11px">
                        <tr>
                            <td style="border:none;padding:0px">No Dok</td>
                            <td style="border:none;padding:0px">: </td>
                        </tr>
                        <tr>
                            <td style="border:none;padding:0px">Rev </td>
                            <td style="border:none;padding:0px">: 0</td>
                        </tr>
                        <tr>
                            <td style="border:none;padding:0px">Hal </td>
                            <td style="border:none;padding:0px">: [[page_cu]]</td>
                        </tr>
                    </table>
                </th>
            </tr>
        </table>
    </page_header>
    <table>
        <tr>
            <td style="font-size:15px;border:none;vertical-align:top;width:25%;">NIM<br><small style="font-size:12px"><i>Student ID</i></small></td>
            <td style="font-size:15px;border:none;vertical-align:top;">:</td>
            <td style="font-size:15px;border:none;vertical-align:top;">{{ $mahasiswa->NPM ?? '' }}</td>
        </tr>
        <tr>
            <td style="font-size:15px;border:none;vertical-align:top;width:25%;">Nama<br><small style="font-size:12px"><i>Name</i></small></td>
            <td style="font-size:15px;border:none;vertical-align:top;">:</td>
            <td style="font-size:15px;border:none;vertical-align:top;">{{ $mahasiswa->Nama ?? '' }}</td>
        </tr>
        <tr>
            <td style="font-size:15px;border:none;vertical-align:top;width:25%;">Program Studi<br><small style="font-size:12px"><i>Program Study</i></small></td>
            <td style="font-size:15px;border:none;vertical-align:top;">:</td>
            <td style="font-size:15px;border:none;vertical-align:top;">{{ get_field($mahasiswa->ProdiID ?? '', "programstudi") }}</td>
        </tr>
        <tr>
            <td style="font-size:15px;border:none;vertical-align:top;width:25%;">Judul Proposal<br><small style="font-size:12px"><i>Title of Thesis/Final Project</i></small></td>
            <td style="font-size:15px;border:none;vertical-align:top;">:</td>
            <td style="font-size:15px;border:none;vertical-align:top;height:65px;width:83%">{{ $skripsi->Judul ?? '' }}</td>
        </tr>
        @php
            $all_dosen = \Illuminate\Support\Facades\DB::table('dosen')->get();
            $arr_dosen = [];
            foreach ($all_dosen as $row_dosen) {
                $arr_dosen[$row_dosen->ID] = $row_dosen;
            }

            $pembimbing_proposal = explode(',', $skripsi->PembimbingProposal ?? '');
            $key = 0;
            $tPemb1 = '';
            $gPemb1 = '';
        @endphp
        
        @foreach ($pembimbing_proposal as $value)
            @if ($value != '-')
                @php
                    $dosenPembimbingProposal = $arr_dosen[$value] ?? null;
                @endphp
                @if($dosenPembimbingProposal)
                <tr>
                    <td style="font-size:15px;border:none;vertical-align:top;width:25%;">Pembimbing Proposal {{ ++$key }}<br><small style="font-size:12px"><i>Advisor</i></small></td>
                    <td style="font-size:15px;border:none;vertical-align:top;">:</td>
                    <td style="font-size:15px;border:none;vertical-align:top;">
                        @php
                            $tPemb1 = ($dosenPembimbingProposal->Title) ? $dosenPembimbingProposal->Title . '. ' : "";
                            $gPemb1 = ($dosenPembimbingProposal->Gelar) ? ', ' . $dosenPembimbingProposal->Gelar : "";
                        @endphp
                        {{ $tPemb1 }}{{ $dosenPembimbingProposal->Nama }}{{ $gPemb1 }}
                    </td>
                </tr>
                @endif
            @endif
        @endforeach
    </table>
    <br><br>
    <p style="padding:0px;margin:0px;font-size:12px;font-weight:bold">PEMBIMBINGAN:</p>
    <p style="padding:0px;margin:0px;font-size:9.5px;font-weight:bold">*). <i>dalam mengisi kegiatan pembimbingan, mohon diisi hanya yang memiliki progress sesuai dengan target.</i></p>
    <table>
        <thead>
            <tr style="background-color:#dbcfa0">
                <th style="width:15%;font-size:12px;vertical-align:top;">Tanggal/ Pertemuan</th>
                <th colspan="2" style="font-size:12px;vertical-align:top;text-align:center;">Kegiatan Pembimbingan *)</th>
                <th style="width:17%;font-size:12px;vertical-align:top;">Paraf Pembimbing</th>
            </tr>
        </thead>
        <tbody>
            @php $bimb = 1; @endphp
            @foreach ($getBimbinganProposal as $bimbingan)
                <tr>
                    <td rowspan="3" style="width:15%;text-align:center;vertical-align:top;font-size:28px;font-weight:bold;font-family:dejavusansmono;padding-left:15px;padding-right:15px">{{ $bimb++ }}<br>
                        <hr style="margin-top:20px;width:50%;border:1px solid #000">
                    </td>
                    <td style="width:17%;font-size:13px;font-weight:bold;height:50px;vertical-align:top">Topik Bahasan</td>
                    <td style="width:62%">{{ $bimbingan->TopikBahasan }}</td>
                    <td rowspan="3" style="width:17%;">{{ ($bimbingan->TipeDosen == 'PembimbingProposal') ? "Telah diperiksa dosen pembimbing proposal" : "" }}</td>
                </tr>
                <tr>
                    <td style="font-size:13px;font-weight:bold;height:85px;vertical-align:top">Saran<br>Perbaikan<br>(KPI/Target)</td>
                    <td style="width:62%;text-align:justify;">{{ $bimbingan->SaranDosen }}</td>
                </tr>
                <tr>
                    <td style="font-size:13px;font-weight:bold;text-align:right">Catatan<br>Target (KPI):</td>
                    <td style="width:62%">Penyelesaian:<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;%</td>
                </tr>
            @endforeach
            @if(count($getBimbinganProposal) == 0)
                <tr>
                    <td colspan="4" style="text-align:center;height:50px;vertical-align:middle">Belum ada pembimbingan</td>
                </tr>
            @endif
        </tbody>
    </table>

    <p style="font-size:14px;margin-top:35px">
        @if (count($getBimbinganProposal) >= $total_minimal_bimbingan)
            <i>Saya menyatakan bahwa Proposal dengan judul {{ $skripsi->Judul }} atas nama Sdr. {{ $mahasiswa->Nama }} layak untuk diajukan.</i>
        @endif
    </p>
    <table>
        <tr>
            <td colspan="2" style="border:none;font-size:14px;"><i>{{ substr(get_wilayah($identitas->KotaPT ?? '')->Kota ?? '', 5) }}, {{ tgl(date('Y-m-d'),'02') }}</i><br><br></td>
        </tr>
        @php
            $maxColumns = 3;
            $count = 0;
            $chunks = array_chunk($pembimbing_proposal, $maxColumns);
        @endphp
        @foreach ($chunks as $arr_max)
            <tr>
                @foreach ($arr_max as $value)
                    @if ($value != '-')
                        @php
                            $dosenPembimbingProposal = $arr_dosen[$value] ?? null;
                        @endphp
                        @if($dosenPembimbingProposal)
                        <td style="border:none;font-size:14px;width:{{ floor(80 / count($pembimbing_proposal)) }}%;vertical-align:top">
                            Pembimbing Proposal {{ ++$count }}
                            <br><br><br><br><br><br>
                            <div style="border-bottom:none solid #000;width:180px;margin-bottom:0px"></div>
                            NIDN : {{ $dosenPembimbingProposal->NIDN }}<br>
                            {{ ($dosenPembimbingProposal->Title) ? $dosenPembimbingProposal->Title . '. ' : "" }}{{ $dosenPembimbingProposal->Nama }}{{ ($dosenPembimbingProposal->Gelar) ? ', ' . $dosenPembimbingProposal->Gelar : "" }}
                        </td>
                        <td style="border:none;font-size:14px;width:{{ floor(20 / count($pembimbing_proposal)) }}%;vertical-align:top">
                        </td>
                        @endif
                    @endif
                @endforeach
            </tr>
        @endforeach
    </table>
</page>
