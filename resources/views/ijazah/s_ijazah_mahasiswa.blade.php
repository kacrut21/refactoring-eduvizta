<p>{!! $total_row !!}</p>

<div class="table-responsive">
    <table class="table table-hover table-bordered tablesorter">
        <thead class="bg-primary text-white">
            <tr>
                <th class="text-center" width="2%">No.</th>
                <th class="text-center" width="35%">Nama</th>
                <th class="text-center" width="10%">NPM</th>
                <th class="text-center" width="10%">{{ __('mahasiswa.StatusMhswID') }}</th>
                <th class="text-center" width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = $offset; @endphp
            @foreach ($query as $row)
                <tr class="mahasiswa_{{ $row->ID }}">
                    <td class="text-center">{{ ++$no }}.</td>
                    <td>
                        <div class="media thumbnail">
                            {!! get_photo($row->NPM, $row->Foto, $row->Kelamin, 'mahasiswa') !!}
                            <div class="media-body">{{ $row->Nama }}</div>
                        </div>
                    </td>
                    <td class="text-center">{{ $row->NPM }}</td>
                    <td class="text-center">{{ get_field($row->StatusMhswID, 'statusmahasiswa') }}</td>
                    <td class="text-center" width="10%">
                        <a onclick="loadModal('{{ $row->ID }}', '{{ $row->TanggalLulus }}', '{{ $row->NoIjazahNasional }}', '{{ $row->NoSK }}', '{{ $row->NoSeriIjazah }}')" class="btn btn-danger btn-phone-block text-white">
                            <icon class="icon-download-alt"></icon> Cetak Ijazah
                        </a>
                    </td>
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

<div id="mdl" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <input type="hidden" id="idMahasiswa" name="idMahasiswa">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Masukan Data Berikut</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NoIjazah">Nomor Ijazah Nasional (PIN) *</label>
                        <input type="text" id="NoIjazah" name="NoIjazah" class="form-control" value="">
                    </div>
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NoSeriIjazah">No Seri Ijazah *</label>
                        <input type="text" id="NoSeriIjazah" name="NoSeriIjazah" class="form-control" value="">
                    </div>
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="NoSK">No SK *</label>
                        <input type="text" id="NoSK" name="NoSK" class="form-control" value="">
                    </div>
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="TanggalYudisium">Tanggal Yudisium *</label>
                        <input type="text" id="TanggalYudisium" name="TanggalYudisium" class="form-control" value="">
                    </div>
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="TanggalCetak">Tanggal Cetak *</label>
                        <input type="text" id="TanggalCetak" name="TanggalCetak" class="form-control" value="">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="cetakIjazah()" class="btn btn-primary waves-effect waves-light">Cetak</button>
                <button type="button" class="btn btn-danger waves-effect waves-light" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
kalender('TanggalCetak', null, 'Y-m-d');
kalender('TanggalYudisium', null, 'Y-m-d');
tablesorter();

function loadModal(mhs, tglyudis, noijazah, nosk, noSeriIjazah) {
    $('#mdl').modal('show');
    $('#idMahasiswa').val(mhs);
    $('#TanggalYudisium').val(tglyudis || '');
    $('#NoIjazah').val(noijazah || '');
    $('#NoSeriIjazah').val(noSeriIjazah || '');
    $('#NoSK').val(nosk || '');
}

function cetakIjazah() {
    var link = "{{ url(request()->segment(1) . '/cetakIjazah') }}"
        + '?ProdiID=' + encodeURIComponent($('.ProdiID').val())
        + '&ProgramID=' + encodeURIComponent($('.ProgramID').val())
        + '&MhswID=' + encodeURIComponent($('#idMahasiswa').val())
        + '&Tahun=' + encodeURIComponent($('#TanggalCetak').val().split('/').join('-'))
        + '&TanggalCetak=' + encodeURIComponent($('#TanggalCetak').val())
        + '&TanggalYudisium=' + encodeURIComponent($('#TanggalYudisium').val())
        + '&NoIjazah=' + encodeURIComponent($('#NoIjazah').val())
        + '&NoSeriIjazah=' + encodeURIComponent($('#NoSeriIjazah').val())
        + '&NoSK=' + encodeURIComponent($('#NoSK').val());

    window.open(link, '_blank');
}
</script>
