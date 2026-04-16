<p>{!! $total_row ?? '' !!}</p>
<div class="table-responsive">
  <table class="table table-hover table-bordered tablesorter">
      <thead class="bg-primary text-white">
          <tr>
            <th width="2%">
              <div class="checkbox checkbox-info">
                <input type="checkbox" name="checkAll{{ $tipe ?? '' }}" id="checkAll{{ $tipe ?? '' }}" onclick="checkall{{ $tipe ?? '' }}(this,document.forms.item('checkID{{ $tipe ?? '' }}[]')); show_btnDelete();">
                <label for="checkAll{{ $tipe ?? '' }}"></label>
              </div>
            </th>
            <th class="text-center" width="2%">No.</th>
            <th width="21%">NIM</th>
            <th width="75%">{{ __('mahasiswa.Nama') }}</th>

          </tr>
      </thead>
      <tbody>
        @php $no = $offset ?? 0; $i = 0; @endphp
        @foreach(($query ?? []) as $row)
          @php
            $row = (object) ((array) $row + [
              'ID' => '',
              'NPM' => '',
              'Nama' => '',
            ]);
          @endphp
          <tr class="mahasiswa_{{ $row->ID ?? '' }}">
            <td>
              <div class="checkbox checkbox-info">
                <input type="checkbox" name="checkID{{ $tipe ?? '' }}[]" id="checkID{{ $tipe ?? '' }}{{ $i }}" onclick="show_btnDelete()" value="{{ $row->ID ?? '' }}" >
                <label for="checkID{{ $tipe ?? '' }}{{ $i }}"></label>
              </div>
            </td>
            <td class="text-center">{{ ++$no }}.</td>
              <td>{{ $row->NPM ?? '' }}</td>
              <td>{{ $row->Nama ?? '' }}</td>
          </tr>
        @php $i++; @endphp
        @endforeach
      </tbody>
  </table>
</div>
<div class="row">
  <div class="col-md-12">
      {!! $link ?? '' !!}
    </div>
</div>
