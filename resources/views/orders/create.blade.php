@extends('app.layout')

@section('title', $title)

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{ asset('assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css')}}">
@endpush

@section('content')
<div class="content-wrapper">
	<!-- Header content -->
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1 class="m-0">{{ $title }}</h1>
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="{{ route('orders.index') }}">{{ $title }}</a></li>
						<li class="breadcrumb-item active">Tambah</li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<!-- Main content -->
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<form action="{{ route('orders.store') }}" method="post" id="formStore" enctype="multipart/form-data" autocomplete="off">
						@csrf
						<div class="card">
							<div class="card-header">
								<h5 class="card-title">Form Tambah {{ $title }}</h5>
								<div class="card-tools">
									<a href="{{ route('orders.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
								</div>
							</div>
							<div class="card-body">
								<div class="row">
									<div class="col-md-12">
										<h5>Item Produk</h5>
										<div id="item-container">
											<div class="row item-row mb-2">
												<div class="col-md-4">
													<select name="items[0][product_id]" class="form-control" required>
														<option value="">-- Pilih Produk --</option>
														@foreach ($products as $product)
														<option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
														@endforeach
													</select>
												</div>
												<div class="col-md-2">
													<input type="number" name="items[0][price]" class="form-control price" step="0.01" required placeholder="Harga" readonly>
												</div>
												<div class="col-md-2">
													<input type="number" name="items[0][quantity]" class="form-control quantity" min="1" required placeholder="Qty">
												</div>
												<div class="col-md-2">
													<input type="text" class="form-control subtotal" readonly placeholder="Subtotal">
												</div>
												<div class="col-md-2">
													<button type="button" class="btn btn-danger remove-row">X</button>
												</div>
											</div>
										</div>

										<button type="button" id="add-row" class="btn btn-sm btn-success mb-3">+ Tambah Item</button>

										<div class="row mb-2">
											<div class="col-md-4">
												<label>Total</label>
												<input type="text" id="grand-total" class="form-control" readonly>
											</div>
										</div>

									</div>
								</div>
								<div class="row mt-4">
									<div class="col-md-4">
										<div class="mb-2">
											<label for="description" class="form-label">Keterangan (opsional)</label>
											<textarea name="description" id="description" class="form-control" rows="3" placeholder="Masukkan keterangan jika ada">{{ $data->description ?? '' }}</textarea>
										</div>
									</div>
								</div>
							</div>
							<div class="card-footer">
								<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <i class='fas fa-spinner fa-spin' style="display: none"></i> Simpan</button>
							</div>
						</div>
					</form>
				</div>
			</div>

		</div>
	</section>
</div>
@endsection

@push('js')
<script src="{{ asset('assets/plugins/select2/js/select2.full.min.js')}}"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
<script src="{{ asset('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>
<script>
	//Initialize Select2 Elements
	$('.select2bs4').select2({
		theme: 'bootstrap4'
	})
	$('#formStore').on('submit', function(e) {
		e.preventDefault();

		// Hapus pesan error sebelumnya
		$('#formStore .is-invalid').removeClass('is-invalid');
		$('#formStore .invalid-feedback').remove();

		$('#formStore .fa-spinner').show();
		$('#formStore .fa-save').hide();

		const route = $('#formStore').attr('action');
		const formData = $("#formStore").serialize();

		$.ajax({
			url: route,
			method: 'POST',
			headers: {
				'X-CSRF-TOKEN': '{{ csrf_token() }}'
			},
			data: formData,
			success: function(res) {
				Swal.fire({
					icon: 'success',
					title: 'Berhasil!',
					text: res.message,
				}).then(() => {
					window.location.href = res.redirect;
				});
			},
			error: function(xhr) {
				if (xhr.status === 422) {
					const errors = xhr.responseJSON.errors;
				} else {
					Swal.fire({
						icon: 'error',
						title: 'Gagal!',
						text: xhr.responseJSON.message,
					});
				}
				$('#formStore .fa-spinner').hide();
				$('#formStore .fa-save').show();
			}
		});
	});

	$(document).on('change', 'select[name^="items"]', function() {
		const selectedOption = $(this).find('option:selected');
		const price = selectedOption.data('price') || 0;

		const row = $(this).closest('.item-row');
		row.find('.price').val(price);

		updateSubtotals();
	});

	let index = 1;

	function updateSubtotals() {
		let total = 0;
		$('.item-row').each(function() {
			const qty = parseFloat($(this).find('.quantity').val()) || 0;
			const price = parseFloat($(this).find('.price').val()) || 0;
			const subtotal = qty * price;
			$(this).find('.subtotal').val(subtotal.toFixed(2));
			total += subtotal;
		});
		$('#grand-total').val(total.toFixed(2));
	}

	$(document).on('input', '.quantity, .price', function() {
		updateSubtotals();
	});

	$('#add-row').click(function() {
		let html = `
            <div class="row item-row mb-2">
                <div class="col-md-4">
                    <select name="items[${index}][product_id]" class="form-control" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
				 <div class="col-md-2">
                    <input type="number" name="items[${index}][price]" class="form-control price" step="0.01" required placeholder="Harga" readonly>
                </div>
                <div class="col-md-2">
                    <input type="number" name="items[${index}][quantity]" class="form-control quantity" min="1" required placeholder="Qty">
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control subtotal" readonly placeholder="Subtotal">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-row">X</button>
                </div>
            </div>`;
		$('#item-container').append(html);
		index++;
	});

	$(document).on('click', '.remove-row', function() {
		$(this).closest('.item-row').remove();
		updateSubtotals();
	});

	// Inisialisasi
	$(document).ready(function() {
		updateSubtotals();
	});
</script>
@endpush