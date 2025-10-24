@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data Post</div>
                <div class="card-body">
                    <form action="{{ route('telepon.update', $datatelepon->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label>Nomor</label>
                            <input type="text" class="form-control" name="nomor" value="{{ $datatelepon->nomor }}">
                            @error('nomor')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label>Nama Pengguna</label>
                            <select name="id_pengguna" class="form-control">
                                <option value="">-- Pilih Pengguna --</option>
                                @foreach($datapengguna as $data)
                                <option value="{{ $data->id }}" {{ $datatelepon->id_pengguna == $data->id ? 'selected' : '' }}>{{ $data->nama }}</option>
                                @endforeach
                            </select>
                            @error('id_pengguna ')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        </div>
                        <button type="submit" class="btn btn-outline-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
