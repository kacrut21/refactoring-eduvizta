@if (($mahasiswa_pkl->Approve ?? 0) == 0)
    <h4 class="text-center">Tidak Dapat Set Pembimbing PKL karena belum disetujui</h4>
@else
<div class="row">
    <div class="col-md-12">
        <h4>Pilih Pembimbing PKL</h4>
        <select id="PembimbingPKL" nama="PembimbingPKL" class="PembimbingPKL form-control">
            <option value="">-- Pilih Pemb. PKL --</option>
            @foreach($listDosen as $LD)
                <option value="{{ $LD->ID }}" {{ ($mahasiswa_pkl->PembimbingPKL ?? '') == $LD->ID ? 'selected' : '' }}>{{ $LD->Title . ' ' . $LD->Nama . ', ' . $LD->Gelar }}</option>
            @endforeach
        </select>
        <br>
        <br>
        <button type="button" class="btn btn-sm btn-info" onclick="sPemb({{ $mahasiswa_pkl->user_id }},{{ $mahasiswa_pkl->PeriodePKLID }})"><i class="fa fa-save"></i> Simpan</button>
    </div>
</div>

<script>
autocomplete('PembimbingPKL','','-- Pilih Pemb. PKL --');
</script>
@endif