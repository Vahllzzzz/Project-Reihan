@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card p-4">
        <div class="card-header bg-dark text-white text-center fw-bold">
            {{ __('Dashboard') }}
        </div>

        <div class="card-body text-center">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <h5 class="mb-4">{{ __('You are logged in!') }}</h5>

        </div>
    </div>
</div>
@endsection
