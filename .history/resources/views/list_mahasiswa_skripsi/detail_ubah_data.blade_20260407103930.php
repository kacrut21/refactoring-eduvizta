<form action="{{ url((request()->segment(1) ?: 'c_list_mahasiswa_skripsi') . '/save_ubah_jadwal') }}" onsubmit="save_pengajuan_judul(this);return false;" method="post">
    @csrf
    <input type="hidden" name="ID" value="{{ $pengajuan->ID }}">
    <div id="modal-ubah-data-judul" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ubah Pembimbing Proposal dan Pembimbing Tugas Akhir</h4>
                </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Topik</label>
                            <input type="text" class="form-control" name="Topik" id="Topik" value="{{ $pengajuan->Topik }}" placeholder="Topik">
                        </div>
                        <div class="form-group">
                            <label for="">Topik <small>(Inggris)</small></label>
                            <input type="text" class="form-control" name="TopikEng" id="TopikEng" value="{{ $pengajuan->Topik_eng }}" placeholder="Topik (Inggris)">
                        </div>
                        <div class="form-group">
                            <label for="">Judul</label>
                            <input type="text" class="form-control" name="Judul" id="Judul" value="{{ $pengajuan->Judul }}" placeholder="Judul">
                        </div>
                        <div class="form-group">
                            <label for="">Judul <small>(Inggris)</small></label>
                            <input type="text" class="form-control" name="JudulEng" id="JudulEng" value="{{ $pengajuan->Judul_eng }}" placeholder="Judul (Inggris)">
                        </div>
                    </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success waves-effect waves-light">Simpan</button>
                    <button type="button" class="btn btn-danger waves-effect waves-light" data-dismiss="modal">{{ __('header_lang.close') }}</button>
                </div>
            </div>
        </div>
    </div>
</form>
<script>
    $('#modal-ubah-data-judul').modal({
        backdrop: 'static',
        keyboard: false
    });

    function save_pengajuan_judul(formz) {
        $(formz).find('button').prop('disabled', true);
        $(formz).find('button:submit').html("<i class='fa fa-spinner fa-spin mr-1'></i>Meyimpan Data ...");

        let formData = new FormData(formz);

        $.ajax({
            method: 'POST',
            url: $(formz).attr('action'),
            data: formData,
            dataType: 'JSON',
            cache: false,
            contentType: false,
            processData: false,
            success: function(data) {
                swal('Pemberitahuan!', data.message, (data.status ? 'success' : 'error')).then(() => {
                    $('#modal-ubah-data-judul').modal('hide');
                    setTimeout(() => {
                        ubah_data('{{ $pengajuan->KRSID }}');
                        $('#modal-ubah-data-judul').modal('handleUpdate');
                    }, 250);
                });
            },
            error: function() {
                swal('Error', 'Terjadi Kesalahan!', 'error');
            }
        });
    }
</script>
