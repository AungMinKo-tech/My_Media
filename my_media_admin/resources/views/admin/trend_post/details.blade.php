@extends('admin.layouts.app')

@section('content')
    <div class="col-6 offset-3 mt-5">

        <i class="fa-solid fa-arrow-left text-dark" onclick="history.back()"></i>

        <div class="card-header text-center">
            @if ($post->image == null)
                <img src="{{asset('/defaultImage/default.png')}}" alt="" class="w-50 rounded shadow-sm">
            @else
                <img src="{{asset('/postImage/' . $post->image)}}" alt="" class="w-50 rounded shadow-sm">
            @endif
        </div>
        <div class="card-body">
            <h3 class="text-center">{{ $post->title }}</h3>
            <p class="text-start">{{ $post->description }}</p>
        </div>
    </div>
@endsection
