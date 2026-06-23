@extends('admin.layout.layout')
@section('content')
    <section class="content-header">
        <h1>
            Edit Categories
        </h1>
        <ol class="breadcrumb">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="{{ route('admin.categories.index') }}"><i></i> All Categories</a></li>
            <li class="active">Edit Categories</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Edit Categories</h3>
                    </div>
                    <form role="form" action="{{ route('admin.categories.update', $category->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="box-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Name</label>
                                <input type="text" value="{{ $category->name }}" class="form-control"
                                    id="exampleInputEmail1" placeholder="Enter name" name="name">
                                @error('name')
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Description</label>
                                <textarea name="description" id="" class="form-control" cols="30" rows="10">{{ $category->description }}</textarea>
                                @error('description')
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="exampleInputFile">Image</label>
                                <img src="{{ asset('uploads/Categories/' . $category->image) }}" alt="" width="200" height="300">
                                <input type="file" id="exampleInputFile" name="image">
                                @error('image')
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection