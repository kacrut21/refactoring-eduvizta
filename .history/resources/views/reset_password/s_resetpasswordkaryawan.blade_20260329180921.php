<p>{!! $total_row !!}</p>

<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="30%">Nama</th>
                <th class="text-center" width="8%">NIP</th>
                <th class="text-center" width="8%">Jenis Kelamin</th>
                <th class="text-center" width="15%">Jabatan Struktural</th>
                <th class="text-center" width="10%">Last Activity</th>
                <th width="5%">Option</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @forelse($query as $row)
                @php $lastLogin = $lastActivities->get($row->NIP); @endphp
                <tr class="karyawan_{{ $row->ID }}">
                    <td class="text-center align-middle">{{ ++$no }}.</td>
                    <td>{{ trim($row->Title . ' ' . $row->Nama . ($row->Gelar ? ', ' . $row->Gelar : '')) }}</td>
                    <td>{{ $row->NIP }}</td>
                    <td>{{ $row->Kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>{{ get_field($row->Jabatan1, 'jabatanstruktural') }}</td>
                    <td class="text-center">{{ $lastLogin->CreatedAt ?? '' }}</td>
                    <td class="text-center">
                        <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','karyawan');">Reset Password</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Data tidak ditemukan.</td>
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

<form id="f_delete_karyawan">
    @csrf
    <div class="table-responsive">
        <table class="table table-bordered mb-0 table-hover tablesorter">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="text-center" width="2%">No.</th>
                    <th class="text-center" width="30%">Nama</th>
                    <th class="text-center" width="8%">NIP</th>
                    <th class="text-center" width="1%">Jenis Kelamin</th>
                    <th class="text-center" width="15%">Jabatan Struktural</th>
                    <th class="text-center" width="10%">Last Activity</th>
                    <th width="5%">Option</th>
                </tr>
            </thead>
            <tbody>
                @php $no = $offset; @endphp
                @foreach($query as $row)
                    @php
                        $last_login = \Illuminate\Support\Facades\DB::table('log_login')
                            ->where('Username', $row->NIP)
                            ->where('Status', 1)
                            ->orderBy('CreatedAt', 'DESC')
                            ->first();
                    @endphp
                    <tr class="karyawan_{{ $row->ID }}">
                        <td class="text-center align-middle">{{ ++$no }}.</td>
                        <td>
                            <div class="media">
                                <div class="media-body align-self-center ml-2">
                                    {{ $row->Title }} {{ $row->Nama }}{{ $row->Gelar ? ', '.$row->Gelar : '' }}
                                </div>
                            </div>
                        </td>
                        <td>{{ $row->NIP }}</td>
                        <td>{{ ($row->Kelamin == 'L') ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td>{{ get_field($row->Jabatan1, 'jabatanstruktural') }}</td>
                        <td class="text-center">{{ $last_login->CreatedAt ?? '' }}</td>
                        <td class="text-center">
                            <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="reset_password('{{ $row->UserID }}','karyawan');">Reset Password</button>
                        </td>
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
        <div class="col-md-12">
            {!! $link !!}
        </div>
    </div>
</form>

<!-------------------------------------------------------------------- Javascript Area -------------------------------------------------------------------->
<script>
tablesorter();
</script>
<!------------------------------------------------------------------ End Javascript Area ------------------------------------------------------------------>
