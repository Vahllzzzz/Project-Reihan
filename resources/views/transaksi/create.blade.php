@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add Data Transaksi</div>
                <div class="card-body">
                    <form action="{{ route('transaksi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label>Tanggal Transaksi</label>
                            <input type="date" class="form-control" name="tanggal_transaksi" placeholder="Tanggal Transaksi...">
                            @error('tanggal_transaksi')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" placeholder="Jumlah Barang...">
                            @error('jumlah')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Harga Total</label>
                            <input type="number" class="form-control" name="total_harga" placeholder="Harga Total...">
                            @error('total_harga')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Id Barang</label>
                            <select class="form-control" name="id_barang">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barang as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_barang }}</option>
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
                                    <option value="{{ $item->id }}">{{ $item->nama_pembeli }}</option>
                                @endforeach
                            </select>
                            @error('nama_pembeli')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                        <button type="submit" class="btn btn-outline-primary">Simpan</button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
