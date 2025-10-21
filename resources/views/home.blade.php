@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    {{ __('You are logged in!') }}<br>
                    <a href="{{ route('post.index') }}" class="btn btn-outline-primary">Post</a>
                    <a href="{{ route('biodata.index') }}" class="btn btn-outline-secondary">Biodata</a>
                    <a href="{{ route('pengguna.index') }}" class="btn btn-outline-success">Pengguna</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
