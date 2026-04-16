<p>{!! $total_row !!}</p>

<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="1%">No.</th>
                <th width="47%">{{ __('dosen.Nama') }}</th>
                <th width="12%">{{ __('dosen.NIDN') }}</th>
                <th width="16%">{{ __('dosen.Prodi') }}</th>
                <th width="6%">{{ __('dosen.Status') }}</th>
                <th width="13%">{{ __('dosen.Jabatan') }}</th>
                <th class="text-center" width="10%">Last Activity</th>
                <th width="5%">Option</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @forelse($query as $row)
                @php $lastLogin = $lastActivities->get($row->NIDN); @endphp
                <tr class="dosen_{{ $row->ID }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        <div class="media">
                            <div class="img">{!! get_photo($row->NIP, $row->Foto, $row->Kelamin, 'dosen') !!}</div>
                            <div class="media-body align-self-text-center ml-2">{{ trim($row->Title . ' ' . $row->Nama . ($row->Gelar ? ', ' . $row->Gelar : '')) }}</div>
                        </div>
                    </td>
                    <td>{{ $row->NIDN }}</td>
                    <td>{{ get_field($row->ProdiID, 'programstudi') }}</td>
                    <td>
                        @if($row->StatusPegawai == 'Tetap')
                            <span class="label label-info">{{ $row->StatusPegawai }}</span>
                        @else
                            <span class="label label-warning">{{ $row->StatusPegawai }}</span>
                        @endif
                    </td>
                    <td>{{ get_field($row->JabatanID, 'jabatan', 'singkatan') }}</td>
                    <td class="text-center">{{ $lastLogin->CreatedAt ?? '' }}</td>
                    @if(!$button_moodle)
                        <td class="text-center">
                            <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','dosen');">Reset Password</button>
                        </td>
                    @else
                        <td>
                            <div class="btn-group btn-block">
                                <button type="button" class="btn btn-danger dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Reset Password <i class="mdi mdi-chevron-down"></i></button>
                                <div class="dropdown-menu">
                                    <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password('{{ $row->UserID }}','dosen');">Reset Password</a>
                                    <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password_moodle('{{ $row->UserID }}','dosen');">Reset Password Moodle</a>
                                </div>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Data tidak ditemukan.</td>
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

<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="1%">No.</th>
                <th width="47%">{{ __('dosen.Nama') }}</th>
                <th width="12%">{{ __('dosen.NIDN') }}</th>
                <th width="16%">{{ __('dosen.Prodi') }}</th>
                <th width="6%">{{ __('dosen.Status') }}</th>
                <th width="13%">{{ __('dosen.Jabatan') }}</th>
                <th class="text-center" width="10%">Last Activity</th>
                <th width="5%">Option</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @foreach($query as $row)
                @php
                    $last_login = \Illuminate\Support\Facades\DB::table('log_login')
                        ->where('Username', $row->NIDN)
                        ->where('Status', 1)
                        ->orderBy('CreatedAt', 'DESC')
                        ->first();
                @endphp
                <tr class="dosen_{{ $row->ID }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        <div class="media">
                            <div class="img">{!! get_photo($row->NIP, $row->Foto, $row->Kelamin, 'dosen') !!}</div>
                            <div class="media-body align-self-text-center ml-2">
                                @if($Update == 'YA')
                                    <a href="#dosen/view/{{ $row->ID }}">{{ $row->Title.' '.$row->Nama.', '.$row->Gelar }}</a>
                                @else
                                    {{ $row->Title.' '.$row->Nama.', '.$row->Gelar }}
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $row->NIDN }}</td>
                    <td>{{ get_field($row->ProdiID, 'programstudi') }}</td>
                    <td>
                        @if($row->StatusPegawai == 'Tetap')
                            <span class="label label-info">{{ $row->StatusPegawai }}</span>
                        @else
                            <span class="label label-warning">{{ $row->StatusPegawai }}</span>
                        @endif
                    </td>
                    <td>{{ get_field($row->JabatanID, 'jabatan', 'singkatan') }}</td>
                    <td class="text-center">{{ $last_login->CreatedAt ?? '' }}</td>
                    @if(!$button_moodle)
                        <td class="text-center">
                            <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','dosen');">Reset Password</button>
                        </td>
                    @else
                        <td>
                            <div class="btn-group btn-block">
                                <button type="button" class="btn btn-danger dropdown-toggle waves-effect waves-light" data-toggle="dropdown" aria-expanded="false">Reset Password <i class="mdi mdi-chevron-down"></i></button>
                                <div class="dropdown-menu">
                                    <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password('{{ $row->UserID }}','dosen');">Reset Password</a>
                                    <a href="javascript:void(0);" class="dropdown-item" onclick="reset_password_moodle('{{ $row->UserID }}','dosen');">Reset Password Moodle</a>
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
    <div class="col-md-9">
        {!! $link !!}
    </div>
</div>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->
<script>
tablesorter();
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
