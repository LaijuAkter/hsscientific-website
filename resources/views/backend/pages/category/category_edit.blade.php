@extends('backend.master')
@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h3 class="page-title">Category Management</h3>
            <div class="ml-auto text-right">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Library</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">

    <!-- Add Category Start-->

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <form class="form-horizontal" method="post" action="{{route('admin.category.update', $category->id)}}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h5 class="card-title">Edit Category</h5>

                        <div class="border-bottom"></div>
                        <br />

                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Category Name :</label>
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Category Name" value="{{$category->name}}">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Category Description :</label>
                            <div class="col-md-6">
                                <input type="text" name="description" class="form-control" placeholder="Category description" value="{{$category->description}}">
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right">Image:</label>
                            <div class="col-md-9">
                                <div class="">
                                    <input type="file" id="image" name="image" value="{{$category->image}}">
                                    ( <span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px; <strong>Resolution:</strong> 72</span> )
                                </div>
                                <br />
                                @if($category->image!='')
                                <img width="100" height="100" src="{{$category->image}}">
                                @endif
                                <span class="text-danger">{{ $errors->first('image') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('status') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Status :</label>
                            <div class="col-md-6">
                                <select name="status" id="" class="form-control">
                                    <option value="{{$category->status}}">{{$category->status}}</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('slug') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Slug :</label>
                            <div class="col-md-6">
                                <input type="text" name="slug" class="form-control" placeholder="Slug" value="{{$category->slug}}">
                                <span class="text-danger">{{ $errors->first('slug') }}</span>
                            </div>
                        </div>

                    </div>
                    <div class="border-top text-right">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </div>
                </form>


                
            </div>

        </div>
    </div>

    <!-- Add Category End-->

</div>

@stop