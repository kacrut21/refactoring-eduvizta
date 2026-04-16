<form id="f_mahasiswa" method="post" action="{{ url(request()->segment(1) . '/edit') }}">
    @csrf
    <input type="hidden" name="ID" value="{{ $data_user->ID ?? '' }}">
    <div class="form-row">
        <h4>Data Akademik</h4>
        <div class="form-group col-md-12">
            <label class="col-form-label">NPM</label>
            <div class="controls">
                <input class="form-control" disabled name="NPM" id="NPM" type="text" value="{{ $data_user->NPM ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Nama</label>
            <div class="controls">
                <input class="form-control" disabled name="Nama" id="Nama" type="text" value="{{ $data_user->Nama ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Jurusan</label>
            <div class="controls">
                <input type="hidden" name="ProdiID" id="ProdiID" value="{{ $data_user->ProdiID ?? '' }}" />
                <select disabled class="form-control" name="CProdiID" id="CProdiID">
                    <option value="">-- Pilih Program Studi --</option>
                    @foreach(get_all('programstudi') as $row)
                        <option value="{{ $row->ID }}" {{ ($row->ID == ($data_user->ProdiID ?? null)) ? 'selected' : '' }}>{{ $row->ProdiID }} || {{ get_field($row->JenjangID, 'jenjang') }} || {{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Angkatan</label>
            <div class="controls">
                <input disabled class="form-control" type="text" value="{{ $data_user->TahunMasuk ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Tempat Lahir</label>
            <div class="controls">
                <input class="form-control" name="TempatLahir" id="TempatLahir" type="text" value="{{ $data_user->TempatLahir ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Tanggal Lahir</label>
            <div class="controls">
                <input type="text" required id="TanggalLahir" name="TanggalLahir" class="form-control datepicker" value="{{ gantitanggal($data_user->TanggalLahir ?? '', 'd/m/Y') }}" />
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Agama</label>
            <div class="controls">
                <select class="form-control" name="AgamaID" id="AgamaID">
                    <option value="">-- Pilih Agama --</option>
                    @foreach(get_all('agama') as $row)
                        <option value="{{ $row->ID }}" {{ ($row->ID == ($data_user->AgamaID ?? null)) ? 'selected' : '' }}>{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Pendidikan (Education)</label>
            <div class="controls">
                <select class="form-control" name="JenisSekolahID" id="JenisSekolahID">
                    <option value="">-- Pilih Pendidikan --</option>
                    @foreach(
                        \Illuminate\Support\Facades\DB::table('jenissekolah')->where('startSMA', '1')->get()
                        as $row
                    )
                        <option value="{{ $row->ID }}" {{ ($row->ID == ($data_user->JenisSekolahID ?? null)) ? 'selected' : '' }}>{{ $row->Nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Karya Tulis Ilmiah/ Judul Skripsi</label>
            <div class="controls">
                <textarea class="form-control" name="JudulSkripsi" id="JudulSkripsi">{{ $wisudawan->JudulSkripsi ?? '' }}</textarea>
            </div>
        </div>
        <div class="form-group col-md-12">
            <label class="col-form-label">Kesan</label>
            <div class="controls">
                <textarea class="form-control" name="Komentar" id="Komentar">{{ $wisudawan->Komentar ?? '' }}</textarea>
            </div>
        </div>

        <h4><i class="fa fa-star-o"></i><span>&nbsp;Pengalaman &amp; Keahlian</span></h4>
        <div class="form-group col-md-12">
            <label class="col-form-label">Pengalaman Berorganisasi(Organization Experience)</label>
            <div class="controls">
                <input class="form-control" name="PengalamanOrganisasi" id="PengalamanOrganisasi" type="text" value="{{ $wisudawan->PengalamanOrganisasi ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Keahlian (Skills)</label>
            <div class="controls">
                <input class="form-control" name="Keahlian" id="Keahlian" type="text" value="{{ $wisudawan->Keahlian ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Pengalaman Bekerja (Working Experience)</label>
            <div class="controls">
                <input class="form-control" name="PengalamanBekerja" id="PengalamanBekerja" type="text" value="{{ $wisudawan->PengalamanBekerja ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Prestasi (Achievement)</label>
            <div class="controls">
                <input class="form-control" name="Prestasi" id="Prestasi" type="text" value="{{ $wisudawan->Prestasi ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">Training &amp; Sertifikasi</label>
            <div class="controls">
                <input class="form-control" name="Training" id="Training" type="text" value="{{ $wisudawan->Training ?? '' }}">
            </div>
        </div>

        <br>
        <h4><i class="icon-phone"></i><span> Kontak</span></h4>

        <div class="form-group col-md-12">
            <label class="col-form-label">Email</label>
            <div class="controls">
                <input class="form-control" name="Email" id="Email" type="email" value="{{ $data_user->Email ?? '' }}">
            </div>
        </div>

        <div class="form-group col-md-12">
            <label class="col-form-label">HP</label>
            <div class="controls">
                <input class="form-control" name="HP" id="HP" onkeypress="return event.charCode > 47 && event.charCode < 58;" type="text" value="{{ $data_user->HP ?? '' }}">
            </div>
        </div>
        <div class="form-group col-md-12">
            <button type="button" data-id="{{ $data_user->ID ?? 0 }}" onclick="editwisuda(this.dataset.id)" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Simpan</button>
        </div>
    </div>
</form>

<script type="text/javascript">
$('.datepicker').datepicker({
    dateFormat: 'dd/mm/yy',
    yearRange: '1945:{{ date("Y") + 5 }}',
    changeMonth: true,
    changeYear: true
});
$('.datepicker').css('margin-right', '5px');
</script>