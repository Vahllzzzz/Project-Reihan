@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Data Post</div>
                <div class="card-body">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" class="form-control" name="title" value="{{ $posts->title }}" disabled>
                            </div>
                            <div class="mb-3">
                            <label>Content</label>
                            <input type="text" class="form-control" name="content" value="{{ $posts->content }}" disabled>
                        </div>
                            <div class="mb-3">
                            <label>Cover</label>
                            <img src="{{ asset('images/post/' . $posts->cover) }}" alt="" style="width: 150px">
                        </div>
                        <a href="{{ route('post.index') }}" class="btn btn-outline-primary">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
