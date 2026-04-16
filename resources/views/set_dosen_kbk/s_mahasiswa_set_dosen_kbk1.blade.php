@php
    $moduleSegment = request()->segment(1) ?: 'set_dosen_kbk';
@endphp
<p>{!! $total_row !!}</p>
<div class="table-responsive">
  <table class="table table-hover table-bordered tablesorter">
      <thead class="bg-primary text-white">
          <tr>
            <th width="2%">
              <div class="checkbox checkbox-info">
                <input type="checkbox" name="checkAll{{ $tipe }}" id="checkAll{{ $tipe }}" onclick="checkall{{ $tipe }}(this,document.forms.item('checkID{{ $tipe }}[]')); show_btnDelete();">
                <label for="checkAll{{ $tipe }}"></label>
              </div>
            </th>
            <th class="text-center" width="2%">No.</th>
            <th width="21%">NPM</th>
            <th width="55%">Nama</th>
            <th width="55%">Prodi</th>
            <th width="10%">TahunMasuk</th>
          </tr>
      </thead>
      <tbody>
        @php 
          $prodi = array();
          $jenjang = array();
          $no = $offset; 
          $i = 0; 
        @endphp
        @foreach($query as $row)
          @php
              if(!isset($prodi[$row->ProdiID ?? ''])){
                $prodi[$row->ProdiID ?? ''] = get_field($row->ProdiID ?? '', 'programstudi');
              }
              if(!isset($jenjang[$row->JenjangID ?? ''])){
                $jenjang[$row->JenjangID ?? ''] = get_field($row->JenjangID ?? '', 'jenjang');
              }

              $akses = 1;
              if (isset($row->ID) && !empty($row->ID)) {
                  // Additional logic to check bimbingan_proposal can be added here if uncommented in the future
              }
          @endphp
          <tr class="mahasiswa_{{ $row->ID ?? '' }}">
            <td>
              @if($akses == 1)
              <div class="checkbox checkbox-info">
                <input type="checkbox" name="checkID{{ $tipe }}[]" id="checkID{{ $tipe }}{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID_krs ?? '' }}_{{ empty($row->ID) ? '0' : $row->ID }}" >
                <label for="checkID{{ $tipe }}{{ $i }}"></label>
              </div>
              @php $i++; @endphp
              @endif
            </td>
            <td class="text-center">{{ ++$no }}.</td>
              <td>{{ $row->NPM ?? '' }}</td>
              <td>{{ $row->Nama ?? '' }}</td>
              <td>{{ $jenjang[$row->JenjangID ?? ''] ?? '' }} - {{ $prodi[$row->ProdiID ?? ''] ?? '' }}</td>
              <td>{{ $row->TahunMasuk ?? '' }}</td>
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
