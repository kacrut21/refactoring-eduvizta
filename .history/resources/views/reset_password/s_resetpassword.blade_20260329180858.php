<p>{!! $total_row !!}</p>

<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="35%">{{ __('mahasiswa.Nama') }}</th>
                <th class="text-center" width="10%">{{ __('mahasiswa.NPM') }}</th>
                <th class="text-center" width="9%">{{ __('mahasiswa.TahunMasuk') }}</th>
                <th class="text-center" width="10%">{{ __('mahasiswa.ProgramID') }}</th>
                <th class="text-center" width="15%">{{ __('mahasiswa.ProdiID') }}</th>
                <th class="text-center" width="5%">{{ __('mahasiswa.JenjangID') }}</th>
                <th class="text-center" width="10%">Last Activity</th>
                <th class="text-center" width="20%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @forelse($query as $row)
                @php $lastLogin = $lastActivities->get($row->NPM); @endphp
                <tr class="mahasiswa_{{ $row->ID }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        <div class="media">
                            <div class="img">{!! get_photo($row->NPM, $row->Foto, $row->Kelamin, 'mahasiswa') !!}</div>
                            <div class="media-body align-self-center ml-2">{{ $row->Nama }}</div>
                        </div>
                    </td>
                    <td class="text-center">{{ $row->NPM }}</td>
                    <td class="text-center"><span class="label">{{ $row->TahunMasuk }}</span></td>
                    <td>{{ get_field($row->ProgramID, 'program') }}</td>
                    <td>{{ get_field($row->ProdiID, 'programstudi') }}</td>
                    <td class="text-center">{{ get_field($row->JenjangID, 'jenjang') }}</td>
                    <td class="text-center">{{ $lastLogin->CreatedAt ?? '' }}</td>
                    @if(!$button_moodle)
                        <td class="text-center">
                            <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','mahasiswa');">Reset Password</button>
                        </td>
                    @else
                        <td>
                            <div class="btn-group btn-block">
                                <button type="button" class="btn btn-danger dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Reset Password <i class="mdi mdi-chevron-down"></i></button>
                                <div class="dropdown-menu">
                                    <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password('{{ $row->UserID }}','mahasiswa');">Reset Password</a>
                                    <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password_moodle('{{ $row->UserID }}','mahasiswa');">Reset Password Moodle</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Data tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="row mt-3">
    <div class="col-md-12">{!! $link !!}</div>
</div>

<script>
tablesorter();
</script><p>{{ $total_row }}</p>

<form id="f_delete_mahasiswa" action="{{ url('reset_password/delete') }}">
    @csrf
    <div class="table-responsive">
        <table class="table table-bordered mb-0 table-hover tablesorter">
            <thead class="bg-primary text-white">
                <tr>
                    @if($Delete == 'YA')
                    <!-- <th>
                        <div class="checkbox checkbox-info">
                            <input type="checkbox" name="checkAll" id="checkAll" onClick="checkall(this,document.forms.namedItem('f_delete_mahasiswa')); show_btnDelete();">
                            <label for="checkAll"></label>
                        </div>
                    </th> -->
                    @endif
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="35%">{{ __('mahasiswa.Nama') }}</th>
                    <th class="text-center" width="10%">{{ __('mahasiswa.NPM') }}</th>
                    <th class="text-center" width="9%">{{ __('mahasiswa.TahunMasuk') }}</th>
                    <th class="text-center" width="10%">{{ __('mahasiswa.ProgramID') }}</th>
                    <th class="text-center" width="15%">{{ __('mahasiswa.ProdiID') }}</th>
                    <th class="text-center" width="5%">{{ __('mahasiswa.JenjangID') }}</th>
                    <th class="text-center" width="10%">Last Activity</th>
                    <th class="text-center" width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; @endphp
                @foreach($query as $row)
                    @php
                        $last_login = \Illuminate\Support\Facades\DB::table('log_login')
                            ->where('Username', $row->NPM)
                            ->where('Status', 1)
                            ->orderBy('CreatedAt', 'DESC')
                            ->first();
                    @endphp
                    <tr class="mahasiswa_{{ $row->ID }}">
                        @if($Delete == 'YA')
                        <!-- <td>
                            <div class="checkbox checkbox-info">
                                <input type="checkbox" name="checkID[]" id="checkID{{ $loop->index }}" onclick="show_btnDelete()" value="{{ $row->ID }}">
                                <label for="checkID{{ $loop->index }}"></label>
                            </div>
                        </td> -->
                        @endif
                        <td class="text-center">{{ ++$no }}.</td>
                        <td>
                            <div class="media">
                                <div class="img">{!! get_photo($row->NPM, $row->Foto, $row->Kelamin, 'mahasiswa') !!}</div>
                                <div class="media-body align-self-center ml-2">
                                    @if($Update == 'YA')
                                        <a href="#mahasiswa/view/{{ $row->ID }}">{{ $row->Nama }}</a>
                                    @else
                                        {{ $row->Nama }}
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center">{{ $row->NPM }}</td>
                        <td class="text-center"><span class="label">{{ $row->TahunMasuk }}</span></td>
                        <td>{{ get_field($row->ProgramID, 'program') }}</td>
                        <td>{{ get_field($row->ProdiID, 'programstudi') }}</td>
                        <td class="text-center">{{ get_field($row->JenjangID, 'jenjang') }}</td>
                        <td class="text-center">{{ $last_login->CreatedAt ?? '' }}</td>
                        @if(!$button_moodle)
                            <td class="text-center">
                                <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','mahasiswa');">Reset Password</button>
                            </td>
                        @else
                            <td>
                                <div class="btn-group btn-block">
                                    <button type="button" class="btn btn-danger dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Reset Password <i class="mdi mdi-chevron-down"></i></button>
                                    <div class="dropdown-menu">
                                        <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password('{{ $row->UserID }}','mahasiswa');">Reset Password</a>
                                        <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password_moodle('{{ $row->UserID }}','mahasiswa');">Reset Password Moodle</a>
                                    </div>
                                </div>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div id="hapus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="hapus">{{ __('header_lang.confirm_header') }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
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
        <div class="col-md-3">
            <button href="#hapus" class="btn btn-bordered-danger waves-effect width-md waves-light hidden mt-2" id="btnDelete" data-toggle="modal">
                <i class="mdi mdi-delete"></i> {{ __('header_lang.delete') }}
            </button>
        </div>
        <div class="col-md-9">
            {!! $link !!}
        </div>
    </div>
</form>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->
<script>
tablesorter();
$("#f_delete_mahasiswa").submit(function () {
    $.ajax({
        type: "POST",
        url: $("#f_delete_mahasiswa").attr('action'),
        data: $("#f_delete_mahasiswa").serialize(),
        success: function (data) {
            $("#isi_load").html(data);
            $("#hapus").modal("hide");
            $(".alert-success").animate({ backgroundColor: "#dff0d8" }, 1000);
            $(".alert-success").animate({ backgroundColor: "#b6ef9e" }, 1000);
            $(".alert-success").animate({ backgroundColor: "#dff0d8" }, 1000);
            $(".alert-success").animate({ backgroundColor: "#b6ef9e" }, 1000);
            $(".alert-success").show();
            $(".alert-success-content").html("{{ __('header_lang.alert-success-delete') }}");
            window.setTimeout(function () { $(".alert-success").slideUp(); }, 10000);
        },
        error: function (data) {
            $(".alert-error").show();
            $(".alert-error-content").html("{{ __('header_lang.alert-error-delete') }}");
            window.setTimeout(function () { $(".alert-error").slideUp("slow"); }, 6000);
        }
    });
    return false;
});

function show_btnDelete() {
    var hasil = false;
    $("input:checkbox[name='checkID[]']").each(function () {
        if ($(this).is(":checked")) hasil = true;
    });
    if (hasil) $('#btnDelete').removeClass('hidden');
    else $('#btnDelete').addClass('hidden');
}
show_btnDelete();

$("input:checkbox[name='checkID[]']").click(function () {
    if (this.checked) $(this).parents('tr').addClass('table-danger');
    else $(this).parents('tr').removeClass('table-danger');
});
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
