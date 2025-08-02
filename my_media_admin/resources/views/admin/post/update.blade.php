@extends('admin.layouts.app')

@section('content')
    <div class="col">
        <div class="row">
            <div class="col-lg-4 col-md-6 card mt-4">
                <form action="{{route('post#updatePost', $postDetail->id)}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="div">
                        <h5 class="mt-3">Title:</h5>
                        <input type="text" name="postTitle" value="{{old('postTitle', $postDetail->title)}}" class="form-control " placeholder="Enter Post Title">

                        @error('postTitle')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <h5 class="mt-3">Description:</h5>
                        <textarea name="postDescription" value="" class="form-control" cols="30" rows="5" placeholder="Enter Post Description">{{old('postDescription', $postDetail->description)}}</textarea>

                        @error('postDescription')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <h5 class="mt-3">Image:</h5>
                        {{-- <input type="file" name="postImage" value="" class="form-control " id=""> --}}
                        <img alt="" class="w-100" @if ($postDetail->image == null)
                            src="{{asset('/defaultImage/default.png')}}"
                        @else
                            src="{{asset('/postImage/'.$postDetail->image)}}"
                        @endif>

                        <input type="file" name="postImage" class="form-control mt-3">

                        <h5 class="mt-3">Category Name:</h5>
                        <select name="postCategory" class="form-control">
                            <option value="">Choose Category</option>
                            @foreach ($category as $item)
                                <option value="{{$item->id}}" @if ($item->id == $postDetail->category_id) selected @endif>{{ $item->title }}</option>
                            @endforeach
                        </select>

                        @error('postCategory')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <input type="submit" value="Update" class="btn btn-primary my-2">
                    </div>
                </form>
            </div>
            <div class="col-lg-8 col-md-6 mt-4">
                {{-- alert start --}}
                @if (Session::has('deleteSuccess'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ Session::get('deleteSuccess') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                {{-- alert end --}}
                {{-- {{$post->links()}} --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Post Table</h3>

                        <div class="card-tools">
                            <form action="{{route('category#listSearch')}}" method="POST">
                                @csrf
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="categorySearch" class="form-control float-right"
                                        placeholder="Search by Title">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap text-center">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($post as $item)
                                    <tr>
                                        <td>{{$item->title}}</td>
                                        <td>{{$item->description}}</td>
                                        <td>
                                            @if ($item->image == null)
                                                <img src="{{asset('/defaultImage/default.png')}}" alt="" class="w-25 rounded shadow-sm">
                                            @else
                                                <img src="{{asset('/postImage/'. $item->image)}}" alt="" class="w-25 rounded shadow-sm">
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{route('post/editPage', $item->id)}}" class="btn btn-sm bg-dark text-white"><i
                                                    class="fas fa-edit"></i></a>
                                            <a href="{{route('post#delete',$item->id)}}"
                                                class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection
