@extends('app.layout')

@section('title', $title)

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">{{ $title }}</a></li>
                        <li class="breadcrumb-item active">Detail</li>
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
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Detail Penjualan <strong># {{$data->trx_number}}</strong></h5>
                            <div class="card-tools">
                                <a href="{{ route('orders.index') }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Kembali</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th colspan="2">Tanggal Penjualan</th>
                                                <th colspan="1">{{ $data->created_at }}</th>
                                                <th colspan="1">Keterangan</th>
                                                <th colspan="1">{{ $data->description }}</th>
                                            </tr>
                                            <tr>
                                                <th colspan="5">Items</th>
                                            </tr>
                                            <tr>
                                                <th style="width: 60px;">No</th>
                                                <th>Produk</th>
                                                <th>Jumlah</th>
                                                <th>Harga</th>
                                                <th>Subtotal</th>
                                            </tr>
                                            @php $no = 1; @endphp
                                            @foreach ($data->details as $item)
                                            <tr>
                                                <td>{{$no}}</td>
                                                <td>{{ $item->product->name }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                                                <td>{{ number_format($item->sub_total, 0, ',', '.') }}</td>
                                            </tr>
                                            @php $no++; @endphp
                                            @endforeach
                                            <tr>
                                                <th colspan="4">Total</th>
                                                <th>{{ number_format($data->total, 0, ',', '.') }}</th>
                                            </tr>
                                        </tbody>
                                    </table>

                                    Pegawai: {{ $data->user->name }}
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection