@extends('admin.layouts.app')

@section('content')
    <div class="col">
        <div class="row">
            <div class="col-4">
                <form action="{{route("category#update", $updateData->id)}}" method="POST">
                    @csrf
                    <div class="div">
                        Title: <input type="text" name="title" value="{{old('tilte', $updateData->title)}}" class="form-control " id="" placeholder="Enter Title">

                        @error('title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        Description
                        <textarea name="description" value="" class="form-control" cols="30" rows="5" id="" placeholder="Enter Description">{{old('description', $updateData->description)}}</textarea>

                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary mt-2">Update</button>
                        <a href="{{route('admin#category')}}"><button type="button" class="btn btn-dark mt-2">Create</button></a>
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
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Category Table</h3>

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
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                    @foreach ($category as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>
                                            <a href="{{route('category#editPage', $item->id)}}" class="btn btn-sm bg-dark text-white"><i
                                                    class="fas fa-edit"></i></a>
                                            <a href="{{ route('category#delete', $item->id) }}"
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
