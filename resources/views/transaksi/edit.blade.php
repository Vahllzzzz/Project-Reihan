@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data Post</div>
                <div class="card-body">
                    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label>Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="tanggal_transaksi" value="{{ $transaksi->tanggal_transaksi }}">
                            @error('tanggal_transaksi')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" value="{{ $transaksi->jumlah }}">
                            @error('jumlah')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Harga Total</label>
                            <input type="number" class="form-control" name="total_harga" value="{{ $transaksi->total_harga }}">
                            @error('total_harga')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Id Barang</label>
                            <select class="form-control" name="id_barang">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barang as $item)
                                    <option value="{{ $item->id }}" {{ $transaksi->id_barang == $item->id ? 'selected' : '' }}>{{ $item->nama_barang }}</option>
                                @endforeach
                            </select>
                            @error('nama_barang')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Id Pembeli</label>
                            <select class="form-control" name="id_pembeli">
                                <option value="">-- Pilih Pembeli --</option>
                                @foreach($pembeli as $item)
                                    <option value="{{ $item->id }}" {{ $transaksi->id_pembeli == $item->id ? 'selected' : '' }}>{{ $item->nama_pembeli }}</option>
                                @endforeach
                            </select>
                            @error('nama_pembeli')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                        <button type="submit" class="btn btn-outline-primary">Save</button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
