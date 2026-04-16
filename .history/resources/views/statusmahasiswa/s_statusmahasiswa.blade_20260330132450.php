<p>{!! $total_row !!}</p>
<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th style="width:10%;text-align:text-center">Kode Dikti</th>
                <th>{{ __('statusmahasiswa.Nama') }}</th>
            </tr>
        </thead>
        <tbody>
        @php $no = $offset; @endphp
        @foreach($query as $row)
            <tr class="statusmahasiswa_{{ $row->ID }}">
                <td class="text-center">{{ ++$no }}.</td>
                <td style="width:10%;text-align:text-center">{{ $row->KodeDikti ?? '' }}</td>
                <td>{{ $row->Nama ?? '' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="hapus">{{ __('header_lang.confirm_header') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <p>{{ __('header_lang.confirm_message') }}</p>
                    <p class="data_name"></p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger waves-effect">{{ __('header_lang.delete') }}</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        {!! $link !!}
    </div>
</div>

<script>
tablesorter();
</script>
