@extends('layouts.template1')
@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="header-title">Urutkan Menu Utama</h4>
        <p class="text-muted font-13 mb-4">
            Geser menu untuk merubah urutan tampilan pada website.
        </p>

        <ul class="list-group" id="sortable-list">
            @foreach($query as $row)
                <li class="list-group-item d-flex justify-content-between align-items-center" data-id="{{ $row->id }}">
                    <div>
                        <i class="mdi mdi-cursor-move mr-2 text-muted"></i>
                        <strong>{{ $row->namamenu }}</strong>
                    </div>
                    <span class="badge badge-primary badge-pill">{{ $row->urutan }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-4">
            <button onclick="saveSort()" class="btn btn-primary waves-effect waves-light btnSave">Simpan Urutan</button>
            <a href="{{ url('alumni_menu') }}" class="btn btn-danger waves-effect waves-light">Kembali</a>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript">
    var el = document.getElementById('sortable-list');
    var sortable = Sortable.create(el, {
        animation: 150,
        ghostClass: 'bg-light'
    });

    function saveSort() {
        var data_urut = [0]; // Index 0 dikosongkan agar loop di service mulai dari 1 sesuai CI3
        $('#sortable-list li').each(function() {
            data_urut.push($(this).data('id'));
        });

        $.ajax({
            url: "{{ url('alumni_menu/save_sort') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                data_urut: data_urut
            },
            beforeSend: function() {
                silahkantunggu();
            },
            success: function(data) {
                berhasil();
                alertsuccess("Urutan menu berhasil diperbarui.");
                window.location.reload();
            },
            error: function() {
                berhasil();
                alertfail("Gagal menyimpan urutan menu.");
            }
        });
    }

    function silahkantunggu() {
        $(".btnSave").html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
        $(".btnSave").attr("disabled", "disabled");
    }

    function berhasil() {
        $(".btnSave").html("Simpan Urutan");
        $(".btnSave").removeAttr("disabled");
    }
</script>
@endpush

@endsection
