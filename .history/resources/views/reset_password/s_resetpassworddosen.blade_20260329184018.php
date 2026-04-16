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
                @php
                    $lastLogin = $lastActivities->get($row->NIDN);
                    $statusPegawai = $row->StatusPegawai ?? '';
                @endphp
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
                        @if($statusPegawai === 'Tetap')
                            <span class="label label-info">{{ $statusPegawai }}</span>
                        @elseif($statusPegawai !== '')
                            <span class="label label-warning">{{ $statusPegawai }}</span>
                        @else
                            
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
</script>
