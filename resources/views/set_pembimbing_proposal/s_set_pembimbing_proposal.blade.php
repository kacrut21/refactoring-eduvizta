@php
    $moduleSegment = request()->segment(1) ?: 'set_pembimbing_proposal';
@endphp

<p>{!! $total_row !!}</p>
<form id="f_delete_pembimbing" action="{{ url($moduleSegment . '/delete') }}">
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="text-center" width="2%">No.</th>
                    <th width="39%">{{ __('pembimbing.Nama') }}</th>
                    <th width="20%" class="text-center">NIP / NIDN</th>
                    <th width="10%">Jumlah Mahasiswa</th>
                    <th width="7%">Set Pembimbing</th>
                    <th width="7%">Status Bimbingan</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; $ss = 0; @endphp
                @foreach($query as $row)
                    <tr class="pembimbing_{{ $row->ID }}">
                        <td class="text-center">{{ ++$no }}.</td>
                        <td>{{ $row->Nama }}</td>
                        <td class="text-center">{{ $row->NIP }} / {{ $row->NIDN }}</td>
                        <td class="text-center">{{ $row->jumlah }} @php $ss += $row->jumlah; @endphp</td>
                        <td><a class="btn btn-primary btn-block btn-xs" href="{{ url($moduleSegment . '/add_student/' . $row->ID . '/' . $TahunID) }}">Set</a></td>
                        <td><a class="btn btn-success btn-block btn-xs" href="{{ url($moduleSegment . '/statusbimbingan/' . $row->ID . '/' . $TahunID) }}">Lihat</a></td>
                    </tr>
                @endforeach
                <tr>
                    <td class="text-center" colspan="3"><b>Jumlah Mahasiswa</b></td>
                    <td class="text-center"><b>{{ $ss }}</b> Orang</td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-md-12">
            {!! $link !!}
        </div>
    </div>
</form>

<script>
tablesorter();
</script>
