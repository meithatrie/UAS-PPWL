@extends('app.layout')

@section('title', 'Master '.$title)

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css')}}">
@endpush

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Master {{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Master {{ $title }}</a></li>
                        <li class="breadcrumb-item active">Edit</li>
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
                    <form action="{{ route('products.update', $data->id) }}" method="post" id="formUpdate" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        @method('PUT')
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Edit {{ $data->name }}</h5>
                                <div class="card-tools">
                                    <a href="{{ route('products.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <label for="name" class="form-label">Nama</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="Contoh: Kemeja Biru" value="{{ $data->name ?? ''}}">
                                        </div>

                                        <div class="mb-2">
                                            <label for="category_id" class="form-label">Kategori</label>
                                            <select class="form-control" name="category_id" id="category_id">
                                                <option value="">-- Select kategori --</option>
                                                @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" {{ ($data->category_id ?? '') == $category->id ? "selected" : "" }}>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label for="price" class="form-label">Harga</label>
                                            <input type="number" name="price" id="price" class="form-control" placeholder="Contoh: 15000" value="{{ $data->price ?? ''}}">
                                        </div>

                                        <div class="mb-2">
                                            <label for="stock" class="form-label">Stok</label>
                                            <input type="number" name="stock" id="stock" class="form-control" placeholder="Contoh: 10" value="{{ $data->stock ?? ''}}">
                                        </div>

                                        <div class="mb-2">
                                            <label for="description" class="form-label">Keterangan (opsional)</label>
                                            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Masukkan keterangan jika ada">{{ $data->description ?? '' }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <label for="image" class="form-label">Gambar Produk</label>
                                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                            @if ($data->image)
                                            <img src="{{ asset('storage/' . $data->image) }}" width="120">
                                            @endif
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
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
<script>
    $('#formUpdate').on('submit', function(e) {
        e.preventDefault();

        // Hapus pesan error sebelumnya
        $('#formUpdate .is-invalid').removeClass('is-invalid');
        $('#formUpdate .invalid-feedback').remove();

        $('#formUpdate .fa-spinner').show();
        $('#formUpdate .fa-save').hide();

        const route = $('#formUpdate').attr('action');
        let formData = new FormData(this);

        $.ajax({
            url: route,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: formData,
            contentType: false,
            processData: false,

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

                    if (errors.name) {
                        $('#name').addClass('is-invalid').after(`<div class="invalid-feedback">${errors.name}</div>`);
                    }

                    if (errors.category_id) {
                        $('#category_id').addClass('is-invalid').after(`<div class="invalid-feedback">${errors.category_id}</div>`);
                    }

                    if (errors.price) {
                        $('#price').addClass('is-invalid').after(`<div class="invalid-feedback">${errors.price}</div>`);
                    }

                    if (errors.stock) {
                        $('#stock').addClass('is-invalid').after(`<div class="invalid-feedback">${errors.stock}</div>`);
                    }

                    if (errors.image) {
                        $('#image').addClass('is-invalid').after(`<div class="invalid-feedback">${errors.image}</div>`);
                    }

                    if (errors.description) {
                        $('#description').addClass('is-invalid').after(`<div class="invalid-feedback">${errors.description}</div>`);
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: xhr.responseJSON.message,
                    });
                }
                $('#formUpdate .fa-spinner').hide();
                $('#formUpdate .fa-save').show();
            }
        });
    });
</script>
@endpush