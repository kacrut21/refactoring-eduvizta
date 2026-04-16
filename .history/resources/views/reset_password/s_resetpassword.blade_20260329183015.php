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
    $("input:checkbox[name='checkID[]']").click(function () {
        if (this.checked) $(this).parents('tr').addClass('table-danger');
        else $(this).parents('tr').removeClass('table-danger');
    });
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
