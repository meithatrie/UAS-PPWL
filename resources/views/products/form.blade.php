<div class="row">
	<div class="col-md-6">
		<div class="mb-2">
			<label for="name" class="form-label">Nama</label>
			<input type="text" name="name" id="name" class="form-control" placeholder="Contoh: Kemeja" value="{{ $data->name ?? ''}}">
		</div>
		<div class="mb-2">
			<label for="description" class="form-label">Username</label>
			<textarea name="description" id="description" class="form-control" rows="3" placeholder="Contoh : kemeja panjang">{{ $data->description ?? '' }}</textarea>
		</div>
	</div>
</div>