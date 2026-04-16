<link rel="stylesheet" type="text/css" href="{{ asset('assets/theme/css/pdf.css') }}" />

<page backtop="33mm" backbottom="0mm" backleft="0mm" backright="0mm">
	<page_header>
		{!! cetak_header() !!}
	</page_header>

	<h4 style="text-align:center;">{!! strtoupper(__('pembimbing.slog')) !!}</h4>
	<table class="table" style="width:100%;" align="center">
		<tr>
			<th class="no">No.</th>
			<th style="width:20%;">{{ __('pembimbing.NIP') }}</th>
			<th style="width:65%;">{{ __('pembimbing.Nama') }}</th>
			<th style="width:10%;">{{ __('pembimbing.Jml') }}</th>
		</tr>
		@if(count($query) == 0)
		<tr>
			<th colspan="4" style="text-align:center">Belum ada data</th>
		</tr>
		@endif
	</table>
	@php $no = 0; $a = 0; $ss = 0; @endphp
	@foreach(($query ?? []) as $row)
		@php
			$row = (object) ([
				'ID' => '',
				'PembimbingID' => '',
				'Nama' => '',
			] + (array) $row);
		@endphp
		@php
			++$a;
		@endphp
		@if($a >= 37)
			{!! cetak_header() !!}
			<table>
				<tr>
					<th class="no">No.</th>
					<th style="width:20%;">{{ __('pembimbing.NIP') }}</th>
					<th style="width:65%;">{{ __('pembimbing.Nama') }}</th>
					<th style="width:10%;">{{ __('pembimbing.Jml') }}</th>
				</tr>
			</table>
			@php $a = 0; @endphp
		@endif
		<table>
			<tr class="pembimbing_{{ $row->ID ?? '' }}" >
				<td class="no">{{ ++$no }}.</td>
				<td style="width:20%;">
				@php
					$dosen = \Illuminate\Support\Facades\DB::table('dosen')->where('ID', $row->PembimbingID ?? '')->first();
					if($dosen && $dosen->ID == ($row->PembimbingID ?? '')){
						echo $dosen->NIP ?? '';
					}
				@endphp
				</td>
				<td style="width:65%;">{{ $row->Nama ?? '' }}</td>
				<td style="width:10%;" align="center">
				@php
					$sa = count(\Illuminate\Support\Facades\DB::select("SELECT a.ID FROM setpembimbing a, mahasiswa b WHERE a.MhswID=b.ID AND b.StatusMhswID NOT IN ('1','2','4','6','7') AND a.DosenID=? group by a.MhswID order by a.NPM", [$row->PembimbingID ?? '']));
					echo $sa;
					$ss = $sa + $ss;
				@endphp
				</td>
			</tr>
		</table>
	@endforeach
</page>
