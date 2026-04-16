<div class="table-responsive">
    <table class="table table-bordered mb-0 table-hover tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="35%">{{ __('mahasiswa.Nama') }}</th>
                <th class="text-center" width="10%">{{ __('mahasiswa.NPM') }}</th>
                <th class="text-center" width="9%">{{ __('mahasiswa.TahunMasuk') }}</th>
                <th class="text-center" width="10%">{{ __('mahasiswa.ProgramID') }}</th>
                <th class="text-center" width="22%">{{ __('mahasiswa.ProdiID') }}</th>
                <th class="text-center" width="5%">{{ __('mahasiswa.JenjangID') }}</th>
                <th class="text-center" width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if($query->isEmpty())
                <tr><td colspan="8">Data Kosong...</td></tr>
            @else
                @php $no = 0; @endphp
                @foreach($query as $row)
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
                        <td class="text-center">
                            <button class="btn btn-danger waves-effect btn-sm" type="button" onclick="aaa('{{ $row->ID }}','mahasiswa');">Reset Password</button>
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>
