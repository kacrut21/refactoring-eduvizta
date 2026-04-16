@if (($mahasiswa_pkl->Approve ?? 0) == 0)
    <h4 class="text-center">Tidak Dapat Upload Surat Pengantar PKL karena belum disetujui</h4>
@else
<div class="row">
    <div class="col-md-12">
        <form onsubmit="run_upload_file_surat(this);return false;" method="post" action="{{ url((request()->segment(1) ?: 'c_list_pendaftaran_pkl') . '/run_upload_file_surat') }}" enctype="multipart/form-data">
            @csrf
            <h4>Upload Surat Pengantar PKL </h4>
            <input type='file' class="form-control input-group" name='file' required accept=".doc, .docx, .pdf">
            <small style="color: blue;">Format File : .doc, .docx, .pdf</small>
            <br />
            <small>File Sebelumnya : <a target="_blank" href="{{ CLIENT_HOST }}/surat_pengantar_pkl/{{ $mahasiswa_pkl->FileSurat }}">{{ $mahasiswa_pkl->FileSurat }}</a></small>
            <br>
            <br>
            <input type="hidden" name="user_id" value="{{ $mahasiswa_pkl->user_id }}">
            <input type="hidden" name="PeriodePKLID" value="{{ $mahasiswa_pkl->PeriodePKLID }}">
            <button type="submit" class="btn btn-sm btn-info"><i class="fa fa-save"></i> Simpan</button>
        </form>
    </div>
</div>
@endif