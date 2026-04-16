<form action="{{ url((request()->segment(1) ?: 'c_list_mahasiswa_skripsi') . '/save_pembimbing') }}" onsubmit="save_pengajuan(this);return false;" method="post">
    @csrf
    <input type="hidden" name="ID" value="{{ $pengajuan->ID }}">
    <div id="modal-ubah-data" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="hapus" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ubah Pembimbing Proposal dan Pembimbing Tugas Akhir</h4>
                </div>
                <div class="modal-body">

                    <h4 for="">Pembimbing Proposal</h4>
                    <input type="hidden" id="selected_pembimbing" value="">
                    @if (empty($bimbingan_proposal) || $bimbingan_proposal->JumlahPembimbing <= 0)
                        <div class="alert alert-danger" role="alert">
                            Jumlah pembimbing proposal untuk program studi mahasiswa terkait belum ditentukan, silahkan setting <a href="{{ url('#c_setup_bimbingan_proposal/view/' . $pengajuan->ProdiID) }}" class="alert-link">di sini</a>.
                        </div>
                    @else
                        @for ($i = 1; $i <= $bimbingan_proposal->JumlahPembimbing; $i++)
                            <div class="form-group">
                                <label for="">Pembimbing {{ $i }}</label>
                                <select name="PembimbingProposal[]" id="PembimbingProposal{{ $i }}" onchange="get_selected();disabled_input({{ $i }})" class="PembimbingProposal form-control" {{ $i != 1 ? 'disabled' : '' }}>
                                    @if (!empty($data_pembimbing_proposal[$i]) && $data_pembimbing_proposal[$i] != '-')
                                        @php $pembimbing = get_id($data_pembimbing_proposal[$i], 'dosen'); @endphp
                                        <option value="{{ $data_pembimbing_proposal[$i] }}" selected>{{ $pembimbing->NIP . ' - ' . ($pembimbing->Title ? $pembimbing->Title . ' ' : '') . $pembimbing->Nama . ($pembimbing->Gelar ? ' ' . $pembimbing->Gelar : '') }}</option>
                                    @endif
                                </select>
                            </div>
                        @endfor
                    @endif
                    <hr style="border: 0.2px solid #e2e2e2;">
                    <h4 for="">Pembimbing Tugas Akhir</h4>
                    <input type="hidden" id="selected_pembimbing_ta" value="">
                    @if (empty($bimbingan_ta) || $bimbingan_ta->JumlahPembimbing <= 0)
                        <div class="alert alert-danger" role="alert">
                            Jumlah pembimbing tugas akhir untuk program studi mahasiswa terkait belum ditentukan, silahkan setting <a href="{{ url('#c_setup_bimbingan_skripsi/view/' . $pengajuan->ProdiID) }}" class="alert-link">di sini</a>.
                        </div>
                    @else
                        @for ($i = 1; $i <= $bimbingan_ta->JumlahPembimbing; $i++)
                            @php $readonly = ($hilangkan_dosen_kbk == '1' || $pengajuan->ApprovalDosenKBK == '1') ? '' : 'disabled'; @endphp
                            <div class="form-group">
                                <label for="">Pembimbing {{ $i }}</label>
                                <select name="PembimbingTugasAkhir[]" id="PembimbingTugasAkhir{{ $i }}" {{ $readonly }} onchange="get_selected_ta();disabled_input_ta({{ $i }})" class="PembimbingTugasAkhir form-control" {{ $i != 1 ? 'disabled' : '' }}>
                                    @if (!empty($data_pembimbing_ta[$i]) && $data_pembimbing_ta[$i] != '-')
                                        @php $pembimbing = get_id($data_pembimbing_ta[$i], 'dosen'); @endphp
                                        <option value="{{ $data_pembimbing_ta[$i] }}" selected>{{ $pembimbing->NIP . ' - ' . ($pembimbing->Title ? $pembimbing->Title . ' ' : '') . $pembimbing->Nama . ($pembimbing->Gelar ? ' ' . $pembimbing->Gelar : '') }}</option>
                                    @endif
                                </select>
                            </div>
                        @endfor
                    @endif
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
    $('#modal-ubah-data').modal({
        backdrop: 'static',
        keyboard: false
    });

    initializePempro();
    initializePemTA();
    get_selected_ta();
    get_selected();

    function initializePempro() {
        const allSelects = document.querySelectorAll('.PembimbingProposal');
        allSelects.forEach((select, index) => {
            const id = index + 1;
            if (select.value) {
                const nextSelect = document.querySelector('#PembimbingProposal' + (id + 1));
                nextSelect?.removeAttribute('disabled');
            } else {
                for (let i = id + 1; i <= allSelects.length; i++) {
                    const next = document.querySelector('#PembimbingProposal' + i);
                    next?.setAttribute('disabled', 'true');
                    if (next) next.value = '';
                }
            }
            select.addEventListener('change', function() {
                if (this.value) {
                    const nextSelect = document.querySelector('#PembimbingProposal' + (id + 1));
                    nextSelect?.removeAttribute('disabled');
                } else {
                    for (let i = id + 1; i <= allSelects.length; i++) {
                        const next = document.querySelector('#PembimbingProposal' + i);
                        next?.setAttribute('disabled', 'true');
                        if (next) next.value = '';
                    }
                }
            });
        });
    }

    function initializePemTA() {
        const allSelects = document.querySelectorAll('.PembimbingTugasAkhir');
        allSelects.forEach((select, index) => {
            const id = index + 1;
            if (select.value) {
                const nextSelect = document.querySelector('#PembimbingTugasAkhir' + (id + 1));
                nextSelect?.removeAttribute('disabled');
            } else {
                for (let i = id + 1; i <= allSelects.length; i++) {
                    const next = document.querySelector('#PembimbingTugasAkhir' + i);
                    next?.setAttribute('disabled', 'true');
                    if (next) next.value = '';
                }
            }
            select.addEventListener('change', function() {
                if (this.value) {
                    const nextSelect = document.querySelector('#PembimbingTugasAkhir' + (id + 1));
                    nextSelect?.removeAttribute('disabled');
                } else {
                    for (let i = id + 1; i <= allSelects.length; i++) {
                        const next = document.querySelector('#PembimbingTugasAkhir' + i);
                        next?.setAttribute('disabled', 'true');
                        if (next) next.value = '';
                    }
                }
            });
        });
    }

    function disabled_input_ta(id) {
        const currentSelect = document.querySelector('#PembimbingTugasAkhir' + id);
        const nextSelect = document.querySelector('#PembimbingTugasAkhir' + (id + 1));
        if (currentSelect && currentSelect.value) {
            nextSelect?.removeAttribute('disabled');
        }
    }

    function disabled_input(id) {
        const currentSelect = document.querySelector('#PembimbingProposal' + id);
        const nextSelect = document.querySelector('#PembimbingProposal' + (id + 1));
        if (currentSelect && currentSelect.value) {
            nextSelect?.removeAttribute('disabled');
        }
    }

    function get_selected() {
        let values = [];
        $('.PembimbingProposal').each(function() {
            let value = $(this).val();
            if (value) {
                values.push(value);
            }
        });
        $('#selected_pembimbing').val(values.join(','));
    }

    function get_selected_ta() {
        let values = [];
        $('.PembimbingTugasAkhir').each(function() {
            let value = $(this).val();
            if (value) {
                values.push(value);
            }
        });
        $('#selected_pembimbing_ta').val(values.join(','));
    }

    $('.PembimbingTugasAkhir').select2({
        ajax: {
            url: "{{ url((request()->segment(1) ?: 'c_list_mahasiswa_skripsi') . '/get_pembimbing') }}",
            dataType: 'JSON',
            delay: 250,
            data: function(params) {
                return {
                    q: params.term,
                    except: $('#selected_pembimbing_ta').val(),
                };
            },
            processResults: function(data) {
                return {
                    results: data.items
                };
            },
            cache: true
        },
        placeholder: 'Pilih Pembimbing',
        allowClear: true,
    });

    $('.PembimbingProposal').select2({
        ajax: {
            url: "{{ url((request()->segment(1) ?: 'c_list_mahasiswa_skripsi') . '/get_pembimbing') }}",
            dataType: 'JSON',
            delay: 250,
            data: function(params) {
                return {
                    q: params.term,
                    except: $('#selected_pembimbing').val(),
                };
            },
            processResults: function(data) {
                return {
                    results: data.items
                };
            },
            cache: true
        },
        placeholder: 'Pilih Pembimbing',
        allowClear: true,
    });

    function save_pengajuan(formz) {
        $(formz).find('button').prop('disabled', true);
        $(formz).find('button:submit').html("<i class='fa fa-spinner fa-spin mr-1'></i>Meyimpan Data ...");

        let formData = new FormData(formz);

        const selects = document.querySelectorAll('select[name="PembimbingProposal[]"]');
        selects.forEach((select, index) => {
            const value = select.value || '-';
            formData.append(`PembimbingProposal[${index}]`, value);
        });

        const selectTA = document.querySelectorAll('select[name="PembimbingTugasAkhir[]"]');
        selectTA.forEach((select, index) => {
            const value = select.value || '-';
            formData.append(`PembimbingTugasAkhir[${index}]`, value);
        });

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
                    $('#modal-ubah-data').modal('hide');
                    setTimeout(() => {
                        get_pengajuan('{{ $pengajuan->KRSID }}');
                        $('#modal-ubah-data').modal('handleUpdate');
                    }, 250);
                });
            },
            error: function() {
                swal('Error', 'Terjadi Kesalahan!', 'error');
            }
        });
    }
</script>
