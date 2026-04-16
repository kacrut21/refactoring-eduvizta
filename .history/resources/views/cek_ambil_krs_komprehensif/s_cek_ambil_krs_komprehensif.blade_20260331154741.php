<p>{!! $total_row !!}</p>
<form id="f_delete_cek_ambil_krs_komprehensif" action="{{ url(request()->segment(1) . '/delete') }}">
    @csrf
    <div class="table-responsive">
        <table class="table table-bordered mb-0 table-hover tablesorter">
            <thead class="bg-primary text-white">
                <tr>
                    @if ($Delete == 'YA')
                        <th>
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkAll" id="checkAll" onclick="checkall(this, document.getElementById('f_delete_cek_ambil_krs_komprehensif')); show_btnDelete();">
                                <label for="checkAll"></label>
                            </div>
                        </th>
                    @endif
                    <th class="text-center" width="2%">No.</th>
                    <th width="20%">Program Kuliah</th>
                    <th width="20%">Program Studi</th>
                    <th width="20%">Syarat Sudah Melalui Tahap?</th>
                    <th width="10%">Minimal SKS Lulus</th>
                    <th width="20%">Toleransi Nilai Huruf</th>
                    <th width="5%">Ada Biaya Khusus?</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; $i = 0; $default = []; @endphp
                @foreach ($query as $row)
                    <tr class="cek_ambil_krs_komprehensif_{{ $row->ID }}">
                        @if ($Delete == 'YA')
                            @if (!in_array($row->ID, $default, true))
                                <td>
                                    <div class="checkbox checkbox-info">
                                        <input type="checkbox" name="checkID[]" id="checkID{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                        <label for="checkID{{ $i }}"></label>
                                    </div>
                                </td>
                                @php $i++; @endphp
                            @else
                                <td>-</td>
                            @endif
                        @endif
                        <td class="text-center">{{ ++$no }}.</td>
                        <td>
                            @if ($Update == 'YA')
                                <a href="{{ url(request()->segment(1) . '/view/' . $row->ID) }}">{{ get_field($row->ProgramID, 'program') }}</a>
                            @else
                                {{ get_field($row->ProgramID, 'program') }}
                            @endif
                        </td>
                        <td style="text-align:left">{{ get_field($row->JenjangID, 'jenjang') }} {{ get_field($row->ProdiID, 'programstudi') }}</td>
                        <td>
                            @foreach (explode(',', (string) $row->SyaratMK) as $jenis)
                                @if ($jenis)
                                    - {{ get_field($jenis, 'jenismatakuliah') }}<br>
                                @endif
                            @endforeach
                        </td>
                        <td>{{ $row->MinimalSKS }} SKS</td>
                        <td>
                            @foreach (json_decode($row->Except, true) ?: [] as $ex)
                                - Nilai Huruf {{ $ex['Huruf'] ?? '' }} Maksimal {{ $ex['Maks'] ?? 0 }} Matakuliah<br>
                            @endforeach
                        </td>
                        <td>{{ $row->AdaBiayaKhusus }}</td>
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

    <div id="deleteMessageConfig" data-success="{{ __('header_lang.alert-success-delete') }}" data-error="{{ __('header_lang.alert-error-delete') }}" style="display:none;"></div>

    <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ __('header_lang.confirm_header') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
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
</form>

<script>
tablesorter();
var deleteMessageConfig = document.getElementById('deleteMessageConfig');
var deleteSuccessMessage = deleteMessageConfig ? deleteMessageConfig.dataset.success : '';
var deleteErrorMessage = deleteMessageConfig ? deleteMessageConfig.dataset.error : '';

$('#f_delete_cek_ambil_krs_komprehensif').submit(function () {
    $.ajax({
        type: 'POST',
        url: $('#f_delete_cek_ambil_krs_komprehensif').attr('action'),
        data: $('#f_delete_cek_ambil_krs_komprehensif').serialize(),
        success: function (data) {
            $('#isi_load').html(data);
            $('#hapus').modal('hide');

            $('.alert-success').animate({ backgroundColor: '#dff0d8' }, 1000);
            $('.alert-success').animate({ backgroundColor: '#b6ef9e' }, 1000);
            $('.alert-success').animate({ backgroundColor: '#dff0d8' }, 1000);
            $('.alert-success').animate({ backgroundColor: '#b6ef9e' }, 1000);

            $('.alert-success').show();
            $('.alert-success-content').html(deleteSuccessMessage);
            window.setTimeout(function () { $('.alert-success').slideUp(); }, 10000);
        },
        error: function () {
            $('.alert-error').animate({ backgroundColor: '#ec9b9b' }, 1000);
            $('.alert-error').animate({ backgroundColor: '#df3d3d' }, 1000);
            $('.alert-error').animate({ backgroundColor: '#ec9b9b' }, 1000);
            $('.alert-error').animate({ backgroundColor: '#df3d3d' }, 1000);

            $('.alert-error').show();
            $('.alert-error-content').html(deleteErrorMessage);
            window.setTimeout(function () { $('.alert-error').slideUp('slow'); }, 6000);
        }
    });

    return false;
});

function show_btnDelete() {
    var hasil = false;
    var checkboxes = document.getElementsByName('checkID[]');

    for (var i = 0; i < checkboxes.length; i++) {
        if (document.getElementById('checkID' + i) && document.getElementById('checkID' + i).checked === true) {
            hasil = true;
        }
    }

    if (hasil === true) {
        $('#btnDelete').removeAttr('disabled');
        $('#btnDelete').removeAttr('href');
        $('#btnDelete').removeAttr('title');
        $('#btnDelete').attr('href', '#hapus');
    } else {
        $('#btnDelete').attr('disabled', 'disabled');
        $('#btnDelete').attr('href', '#');
        $('#btnDelete').attr('title', 'Pilih dahulu data yang akan di hapus');
    }
}

show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function () {
    if (this.checked === true) {
        $(this).parents('tr').addClass('table-danger');
    } else {
        $(this).parents('tr').removeClass('table-danger');
    }
});

$('#btnDelete').click(function () {
    $.ajax({
        url: "{{ url('welcome/test') }}?table={{ request()->segment(1) }}&field=Nama",
        type: 'POST',
        data: $("input:checkbox[name='checkID[]']:checked").serialize(),
        success: function (data) {
            $('.data_name').html(data);
        }
    });
});
</script>

<script src="{{ url('assets/theme/scripts/responsive-table.js') }}"></script>
