@extends('layouts.template1')

@section('content')

@php
    $row = $row ?? null;
    $save = $save ?? 1;
    $type = $type ?? '';
    $currentMahasiswaId = $row->MhswID ?? null;
    $selectedMahasiswa = $currentMahasiswaId ? get_id($currentMahasiswaId, 'mahasiswa') : null;
    $selectedBobotMasterId = $currentMahasiswaId ? get_field($currentMahasiswaId, 'mahasiswa', 'BobotMasterID') : '';
@endphp

<div class="card">
    <div class="card-body">
        <div
            id="konversi-config"
            data-selected-bobot-master-id="{{ $selectedBobotMasterId }}"
            data-cek-npm-url="{{ url('c_konversi/cek_npm') }}"
            data-save-internal-url="{{ url('c_konversi/save_internal/' . $save) }}"
            data-json-mahasiswa-internal-url="{{ url('c_mahasiswa/json_mahasiswa/internal') }}"
            data-json-mahasiswa-eksternal-url="{{ url('c_mahasiswa/json_mahasiswa/eksternal') }}"
            data-json-mk-url="{{ url('c_detailkurikulum/json_mk') }}"
            data-get-param-url="{{ url('c_konversi/get_param_mahasiswa') }}"
            data-get-last-npm-url="{{ url('c_konversi/get_last_npm') }}"
            data-json-nilai-url="{{ url('c_konversi/json_nilai') }}"
            data-delete-detail-url="{{ url('c_konversi/delete_detail') }}"
            data-change-bobot-url="{{ url('c_konversi/change_bobot') }}"
            data-kurikulum-onchange-url="{{ url('c_kurikulum/onchange') }}"
            data-cetak-url="{{ url('c_konversi/cetakNilaiKonversi') }}"
            data-save-label="{{ __('Save') }}"
        ></div>
        <form id="f_konversi" onsubmit="savedata(this); return false;" action="{{ url('c_konversi/save_internal/' . $save) }}" enctype="multipart/form-data">
            <input class="form-control" type="hidden" name="ID" id="ID" value="{{ $row->ID ?? '' }}">
            <input class="form-control" type="hidden" name="type" value="{{ $type }}">

            <h4>
                @if ($type === 'prodi')
                    Form Pindah Prodi Mahasiswa
                @else
                    Form Pengajuan Konversi Nilai
                @endif
            </h4>

            <div class="form-row mt-3">
                <div class="col-md-6 col-sm-12">
                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="KodeKonversi">
                            Kode @if ($type !== 'prodi') Konversi @endif *
                        </label>
                        <div class="controls">
                            <input type="text" required id="KodeKonversi" name="KodeKonversi" class="form-control" value="{{ $row->KodeKonversi ?? '' }}" />
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="ProgramID_mahasiswa">Program</label>
                        <div class="controls">
                            <select class="ProgramID_mahasiswa form-control" id="ProgramID_mahasiswa" name="ProgramID_mahasiswa" style="width: 100%">
                                @if (session('cek_superadmin') == 1)
                                    <option value="">-- {{ __('View All') }} --</option>
                                @endif
                                @foreach ($programs as $program)
                                    <option value="{{ $program->ID }}">{{ $program->ProgramID }} || {{ $program->Nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="ProdiID_mahasiswa">Prodi</label>
                        <div class="controls">
                            <select class="ProdiID_mahasiswa form-control" id="ProdiID_mahasiswa" name="ProdiID_mahasiswa" style="width: 100%">
                                @if (session('cek_superadmin') == 1)
                                    <option value="">-- {{ __('View All') }} --</option>
                                @endif
                                @foreach ($prodis as $prodi)
                                    <option value="{{ $prodi->ID }}">{{ $prodi->ProdiID }} || {{ $prodi->JenjangNama ?? '' }} || {{ $prodi->Nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="key">Mahasiswa *</label>
                        <div class="controls">
                            <select class="key form-control" id="key" name="NPM" style="width: 100%" data-kwitansi="true">
                                @if ($selectedMahasiswa)
                                    <option value="{{ $selectedMahasiswa->NPM }}" selected="selected">{{ $selectedMahasiswa->NPM }} | {{ $selectedMahasiswa->Nama }}</option>
                                @else
                                    <option value="" selected="selected">Masukan NPM / Nama Mhs</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="form-group col-md-12">
                        <label class="col-form-label" for="Alasan">Alasan</label>
                        <div class="controls">
                            <textarea class="form-control" name="Alasan">{{ $row->Alasan ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="form-group col-md-12" @if ($type === 'prodi') style="display:none;" @endif>
                        <div class="controls">
                            <label>
                                <input type="radio" id="Opsi1" name="Opsi" checked value="1" required />
                                <span>Otomatis (Baru)</span>
                            </label>
                            <label>
                                <input type="radio" id="Opsi2" name="Opsi" value="2" />
                                <span>Pilih Dari Mahasiswa</span>
                            </label>
                        </div>
                        <label class="col-form-label" for="Opsi">&nbsp;</label>
                    </div>

                    <div id="div_otomatis">
                        <div class="form-group col-md-12">
                            <label class="col-form-label" for="ProgramID">Pilih Program yang dituju</label>
                            <div class="controls">
                                <select class="ProgramID form-control" id="ProgramID" name="ProgramID" onchange="detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());">
                                    @if (session('cek_superadmin') == 1)
                                        <option value="">-- {{ __('View All') }} --</option>
                                    @endif
                                    @foreach ($programs as $program)
                                        <option value="{{ $program->ID }}">{{ $program->ProgramID }} || {{ $program->Nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-12">
                            <label class="col-form-label" for="ProdiID">Pilih Prodi yang dituju</label>
                            <div class="controls">
                                <select class="ProdiID form-control" id="ProdiID" name="ProdiID" onchange="changekurikulum(); detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());">
                                    @if (session('cek_superadmin') == 1)
                                        <option value="">-- {{ __('View All') }} --</option>
                                    @endif
                                    @foreach ($prodis as $prodi)
                                        <option value="{{ $prodi->ID }}">{{ $prodi->ProdiID }} || {{ $prodi->JenjangNama ?? '' }} || {{ $prodi->Nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-12">
                            <label class="col-form-label" for="KurikulumID">Pilih Kurikulum</label>
                            <div class="controls">
                                <select id="KurikulumID" onchange="detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());" name="KurikulumID" class="form-control">
                                    <option value="" selected="selected">-- Pilih Kurikulum --</option>
                                    @foreach ($kurikulums as $kurikulum)
                                        <option value="{{ $kurikulum->ID }}" @selected(($row->KurikulumID ?? '') == $kurikulum->ID)>{{ $kurikulum->Nama }} ( {{ get_field($kurikulum->Prodi2, 'programstudi') }} )</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-12">
                            <label class="col-form-label" for="NPMBaru">NPM Baru</label>
                            <div class="controls">
                                <p id="last_npm" style="display: none;"></p>
                                <input type="text" class="form-control" required id="NPMBaru" name="NPMBaru" value="" />
                                <a href="javascript:void(0);" class="btn btn-warning waves-effect waves-light btn-sm mt-1" onclick="cek_npm()">Cek NPM</a>
                            </div>
                        </div>

                        <input type="hidden" id="BobotMasterPilihan" name="BobotMasterPilihan" value="">

                        <div class="form-group col-md-12" style="display:none;">
                            <label class="col-form-label" for="BobotMasterID">Jenis Penilaian</label>
                            <div class="controls">
                                <select id="BobotMasterID" onchange="bobot_nilai_konversi($(this).val());" name="BobotMasterID" class="form-control">
                                    <option value="" selected="selected">-- Pilih Bobot --</option>
                                    @foreach ($bobotMasters as $bobotMaster)
                                        <option value="{{ $bobotMaster->ID }}" @selected(($row->BobotMasterID ?? '') == $bobotMaster->ID)>{{ $bobotMaster->Nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div id="div_pilih_ada" style="display:none;">
                        <div class="form-group col-md-12">
                            <label class="col-form-label" for="keybaru">Pilih Mahasiswa yang dituju *</label>
                            <div class="controls">
                                <select class="keybaru form-control" id="keybaru" name="PilihMhswYangDituju" onchange="detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());" style="width: 100%" data-kwitansi="true">
                                    <option value="" selected="selected">Masukan NPM / Nama Mhs</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row d-none">
                <div class="col-md-12 text-right">
                    <button type="button" onclick="pdf()" class="btn btn-danger waves-effect waves-light"><icon class="mdi mdi-file-pdf"></icon> Cetak </button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="tab-pane active" id="tab-details">
                        <h4>Konversi Mata Kuliah</h4>

                        <div class="table-responsive">
                            <table width="100%" class="table table-hover table-bordered">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th rowspan="2">#</th>
                                        <th colspan="4" class="text-center">Nilai PT Asal</th>
                                        <th colspan="2" class="text-center">Konversi Nilai PT Baru (diakui)</th>
                                    </tr>
                                    <tr>
                                        <th width="12%" class="text-center">MKKode</th>
                                        <th width="27%" class="text-center">Nama MK Asal</th>
                                        <th width="10%" class="text-center">SKS</th>
                                        <th width="12%" class="text-center">Nilai Huruf</th>
                                        <th width="27%" class="text-center">Mata Kuliah</th>
                                        <th width="13%" class="text-center">Nilai</th>
                                    </tr>
                                </thead>
                                <tbody id="table_konversi"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <input type="hidden" id="save" value="{{ $save }}" />
            <button type="submit" class="btn btn-primary waves-effect waves-light btnSave">{{ __('Save') }} Data <icon class="mdi mdi-content-save"></icon></button>
            <button type="button" onClick="back()" class="btn btn-danger waves-effect waves-light">{{ __('Back') }} <icon class="mdi mdi-subdirectory-arrow-left"></icon></button>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script type="text/javascript">
    var konversiConfig = document.getElementById('konversi-config');
    var no_rows = 0;
    var BobotMasterID = konversiConfig.dataset.selectedBobotMasterId || '';
    bobot_nilai_konversi(BobotMasterID);

    function savedata(formz) {
        $.ajax({
            type: 'POST',
            url: konversiConfig.dataset.cekNpmUrl,
            data: { npm: $('#NPMBaru').val() },
            success: function (data) {
                if (data == 1 || $("input[name='Opsi']:checked").val() == 2) {
                    var formData = new FormData(formz);
                    $.ajax({
                        type: 'POST',
                        url: $(formz).attr('action'),
                        data: formData,
                        dataType: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        beforeSend: function () {
                            silahkantunggu();
                        },
                        success: function (data) {
                            alertsuccess();
                            if ($('#save').val() == 1) {
                                window.location.href = '#c_konversi';
                            } else {
                                load_content(data.url);
                            }
                        },
                        error: function () {
                            $('.btnSave').html(konversiConfig.dataset.saveLabel + ' Data <icon class="icon-check icon-white-t"></icon>');
                            $('.btnSave').removeAttr('disabled');
                            alertfail('Kesalahan jaringan, cobalah beberapa saat lagi.');
                        }
                    });
                } else {
                    swal('Gagal', 'NPM telah digunakan/ Sudah Ada', 'error');
                }
            }
        });
    }

    $('input[name="Opsi"]').click(function () {
        var opsi = $(this).attr('value');
        if (opsi == '1') {
            $('#div_otomatis').show();
            $('#div_pilih_ada').hide();
            $('#NPMBaru').prop('required', true);
            $('#keybaru').prop('required', false);
        } else {
            $('#div_otomatis').hide();
            $('#div_pilih_ada').show();
            $('#NPMBaru').prop('required', false);
            $('#keybaru').prop('required', true);
        }
    });

    $('#key').select2({
        ajax: {
            url: konversiConfig.dataset.jsonMahasiswaInternalUrl,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    page: params.page,
                    ProgramID: $('#ProgramID_mahasiswa').val(),
                    ProdiID: $('#ProdiID_mahasiswa').val()
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.items,
                    pagination: {
                        more: (params.page * 30) < data.total_count
                    }
                };
            },
            cache: true
        }
    });

    $('#keybaru').select2({
        ajax: {
            url: konversiConfig.dataset.jsonMahasiswaEksternalUrl,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term,
                    page: params.page,
                    Not_NPM: $('#key').val()
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                return {
                    results: data.items,
                    pagination: {
                        more: (params.page * 30) < data.total_count
                    }
                };
            },
            cache: true
        }
    });

    $('#key').on('change', function () {
        var selected = $(this).select2('data')[0] || {};
        $('#table_konversi').html('');
        $('.details').select2();
        loadList(selected.mhswid || '');
        detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());
    });

    function detailkurikulum(programID, prodiID, kurikulumID) {
        var npm = null;
        if ($("input[name='Opsi']:checked").val() == 2) {
            npm = $('#keybaru').val();
        }

        $('.details').select2({
            ajax: {
                url: konversiConfig.dataset.jsonMkUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page,
                        ProgramID: programID,
                        ProdiID: prodiID,
                        KurikulumID: kurikulumID,
                        NPM: npm
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: true
            }
        });

        if (npm) {
            set_param_mahasiswa(npm);
        } else {
            get_last_npm();
        }

        bobot_nilai_konversi(null);
    }

    function set_param_mahasiswa(npm) {
        $.ajax({
            url: konversiConfig.dataset.getParamUrl,
            type: 'post',
            data: { NPM: npm },
            dataType: 'json',
            success: function (data) {
                $('#ProdiID').val(data.ProdiID);
                $('#ProgramID').val(data.ProgramID);
                $('#KurikulumID').val(data.KurikulumID);
                bobot_nilai_konversi(null);
            }
        });
    }

    function get_last_npm() {
        $.ajax({
            url: konversiConfig.dataset.getLastNpmUrl,
            type: 'post',
            data: {
                ProdiID: $('#ProdiID').val(),
                ProgramID: $('#ProgramID').val(),
                KurikulumID: $('#KurikulumID').val()
            },
            success: function (data) {
                $('#last_npm').html(data);
                $('#NPMBaru').val(data);
            }
        });
    }

    function loadList(konversiID) {
        $.ajax({
            url: konversiConfig.dataset.jsonNilaiUrl,
            type: 'post',
            dataType: 'json',
            data: { MhswID: konversiID },
            success: function (response) {
                var number = 1;
                $.each(response, function (index, value) {
                    addRow(value, number);
                    number++;
                });
                detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());
                bobot_nilai_konversi($('#BobotMasterID').val());
            }
        });
    }

    function delRow() {
        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then(function () {
            $.ajax({
                url: konversiConfig.dataset.deleteDetailUrl,
                data: $('[data-delete="true"]:checked').serialize(),
                type: 'post',
                success: function () {
                    $('[data-delete="true"]:checked').each(function () {
                        var trId = $(this).data('id');
                        if (trId != null) {
                            swal('Pemberitahuan', 'Data berhasil dihapus !', 'success');
                            $('[data-tr-id="' + trId + '"]').remove();
                        } else {
                            swal('Pemberitahuan', 'Data gagal dihapus !', 'error');
                        }
                    });
                },
                error: function () {
                    swal('Pemberitahuan', 'Data gagal dihapus !', 'error');
                }
            });
        });
    }

    function addRow(defaultval, nomor) {
        no_rows += 1;

        var data = defaultval || {};
        var html = '';
        html += '<tr data-tr-id="' + no_rows + '">';
        html += '<td class="align-middle"><div class="checkbox checkbox-info"><input style="display:none;" id="checkID' + no_rows + '" data-delete="true" data-id="' + no_rows + '" type="checkbox" name="checkID[]" value="' + (data.IDDetail || '') + '"><label for="checkID' + no_rows + '" class="checkbox-label"></label></div></td>';
        html += '<td><input type="hidden" class="form-control" name="IDDetail[]" value="' + (data.IDDetail || '') + '">';
        html += '<input type="text" class="form-control" name="MKKodeAsal[]" value="' + (data.MKKodeAsal || '') + '"></td>';
        html += '<td><input type="text" class="form-control" name="NamaMKAsal[]" value="' + (data.NamaMKAsal || '') + '"></td>';
        html += '<td><input type="text" class="form-control" name="SKSAsal[]" value="' + (data.SKSAsal || '') + '"></td>';
        html += '<td><input type="text" class="form-control" name="NilaiAsal[]" value="' + (data.NilaiAsal || '') + '"></td>';
        html += '<td><select class="details form-control" name="DetailkurikulumID[]" style="width: 100%">';
        if (data.DetailkurikulumID) {
            html += '<option value="' + data.DetailkurikulumID + '" selected="selected">' + (data.MKKode || '') + ' | ' + (data.NamaMK || '') + '</option>';
        } else {
            html += '<option value="" selected="selected"></option>';
        }
        html += '</select></td>';
        html += '<td><select class="form-control bobot_nilai_konversi" data-id="' + no_rows + '" name="NilaiKonversi[]" style="width: 100%"></select></td>';
        html += '</tr>';

        $('#table_konversi').append(html);
        $('.bobot_nilai_konversi[data-id="' + no_rows + '"]').val(data.NilaiKonversi || '');
    }

    function bobot_nilai_konversi(bobotMasterID) {
        $.ajax({
            url: konversiConfig.dataset.changeBobotUrl,
            type: 'post',
            async: false,
            data: {
                BobotMasterID: bobotMasterID,
                ProdiID: $('#ProdiID').val(),
                mhswID: $('#keybaru').val()
            },
            dataType: 'json',
            success: function (response) {
                var htmlBobot = '';
                if (response.status == 1) {
                    htmlBobot += '<option value="">Nilai</option>';
                    $.each(response.data, function (index, value) {
                        htmlBobot += '<option value="' + value.Nilai + '">' + value.Nilai + ' (' + value.Bobot + ')</option>';
                        $('#BobotMasterPilihan').val(value.BobotMasterID);
                    });
                } else {
                    htmlBobot = response.data;
                }
                $('.bobot_nilai_konversi').html(htmlBobot);
            }
        });
    }

    function pdf() {
        window.open(konversiConfig.dataset.cetakUrl + '/' + $('#ID').val(), '_blank');
    }

    function changekurikulum() {
        $.ajax({
            url: konversiConfig.dataset.kurikulumOnchangeUrl,
            type: 'POST',
            data: {
                ProgramID: $('#ProgramID').val(),
                ProdiID: $('#ProdiID').val(),
                KurikulumID: ''
            },
            success: function (data) {
                $('#KurikulumID').html(data);
                detailkurikulum($('#ProgramID').val(), $('#ProdiID').val(), $('#KurikulumID').val());
            }
        });
    }

    function cek_npm() {
        $.ajax({
            type: 'POST',
            url: konversiConfig.dataset.cekNpmUrl,
            data: { npm: $('#NPMBaru').val() },
            success: function (data) {
                if (data == 1) {
                    swal('Berhasil', 'NPM bisa digunakan', 'success');
                } else {
                    swal('Gagal', 'NPM telah digunakan/ Sudah Ada', 'error');
                }
            }
        });
    }
</script>
@endpush
