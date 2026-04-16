<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th width="93%">{{ __('penghasilan.Nama') }}</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; @endphp
        @foreach($query as $row)
            <tr class="penghasilan_{{ $row->ID }}">
                <td class="text-center">{{ ++$no }}.</td>
                <td>{{ $row->Nama ?? '' }}</td>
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

<script>
tablesorter();
</script>
