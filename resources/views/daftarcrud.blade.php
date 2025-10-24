@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card p-4">
        <div class="card-header bg-dark text-white text-center fw-bold">
            {{ __('Daftar CRUD yang sudah dibuat') }}
        </div>

        <div class="card-body text-center">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('post.index') }}" class="btn btn-outline-primary">Post</a>
                <a href="{{ route('biodata.index') }}" class="btn btn-outline-secondary">Biodata</a>
                <a href="{{ route('pengguna.index') }}" class="btn btn-outline-success">Pengguna</a>
                <a href="{{ route('telepon.index') }}" class="btn btn-outline-warning">Telepon</a>
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-info">Kelas</a>
                <a href="{{ route('murid.index') }}" class="btn btn-outline-dark">Murid</a>
                <a href="{{ route('barang.index') }}" class="btn btn-outline-danger">Barang</a>
                <a href="{{ route('pembeli.index') }}" class="btn btn-outline-secondary">Pembeli</a>
                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary">Transaksi</a>
            </div>
        </div>
    </div>
</div>
@endsection
