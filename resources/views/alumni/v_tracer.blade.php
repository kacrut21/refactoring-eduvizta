<div class="card">
	<div class="card-body">
		<h3 class="mb-3">{{ $judul ?? '' }}</h3>
		@foreach($formulir as $row_formulir)
		<div class="form-row">
			<div class="form-group col-md-12">
				<label class="col-form-label" for="Kode">{{ $row_formulir['judulfield'] ?? '' }}</label>
				<div class="controls">
					{!! $jawaban[$row_formulir['i']]['isidata'] ?? '' !!}
				</div>
			</div>
		</div>
		@endforeach
	</div>
</div>
