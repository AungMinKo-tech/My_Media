@extends('admin.layouts.app')

@section('content')
    <div class="col-12 mt-2">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Trend Post List</h3>

                <div class="card-tools">
                    <form action="" method="GET">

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
                            <th>Post Title</th>
                            <th>Image</th>
                            <th>View Count</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($post as $item)
                            <tr>
                                <td>{{ $item->post_id }}</td>
                                <td>{{ $item->title }}</td>
                                <td>
                                    @if ($item->image == null)
                                        <img src="{{asset('/defaultImage/default.png')}}" style="width: 100px"  class=" rounded shadow-sm">
                                    @else
                                        <img src="{{asset('/postImage/' . $item->image)}}" style="width: 100px" class="rounded shadow-sm">
                                    @endif
                                </td>
                                <td>{{ $item->post_count }}</td>
                                <td>
                                    <a href="{{route('trendPost#details', $item->post_id)}}" class="btn btn-sm bg-primary text-white"><i class="fa-solid fa-eye"></i></a>
                                    {{-- <a href="" class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a> --}}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <div class="d-flex justify-content-center my-3">
                    {{-- {{ $post->links() }} --}}
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
