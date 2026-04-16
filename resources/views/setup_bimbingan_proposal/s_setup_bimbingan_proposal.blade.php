@php
    $moduleSegment = request()->segment(1) ?: 'setup_bimbingan_proposal';
@endphp

<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="10%">Program Studi</th>
                <th class="text-center" width="10%">Fakultas</th>
                <th class="text-center" width="10%">Jumlah Pembimbing</th>
                <th class="text-center" width="10%">Minimal Bimbingan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = $offset;
                $arrJenjang = [];
                $arrFakultas = [];
            @endphp
            @foreach ($query as $row)
                @php
                    if (!isset($arrJenjang[$row->JenjangID])) {
                        $arrJenjang[$row->JenjangID] = get_field($row->JenjangID, 'jenjang');
                    }
                    if (!isset($arrFakultas[$row->FakultasID])) {
                        $arrFakultas[$row->FakultasID] = get_field($row->FakultasID, 'fakultas');
                    }
                @endphp
                <tr class="setup_{{ $row->ID }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        @if ($Update == 'YA')
                            <a href="{{ url($moduleSegment . '/view/' . $row->ID) }}">{{ $arrJenjang[$row->JenjangID] }} | {{ $row->Nama }}</a>
                        @else
                            {{ $arrJenjang[$row->JenjangID] }} | {{ $row->Nama }}
                        @endif
                    </td>
                    <td>{{ $arrFakultas[$row->FakultasID] ?? '' }}</td>
                    <td>{{ $row->JumlahPembimbing ?: 0 }} Orang</td>
                    <td>{{ $row->MinBimbingan ?: 0 }} Bimbingan Per Dosen</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

<script src="{{ url('assets/theme/scripts/responsive-table.js') }}"></script>
