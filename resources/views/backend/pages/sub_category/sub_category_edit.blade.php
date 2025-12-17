@extends('backend.master')
@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h3 class="page-title">Sub-category Management</h3>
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

    <!-- Add Sub_category Start-->

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <form class="form-horizontal" method="post" action="{{route('admin.sub.category.update', $sub_category->id)}}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h5 class="card-title">Edit Sub-category</h5>

                        <div class="border-bottom"></div>
                        <br />

                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Sub-category Name :</label>
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Sub-category Name" value="{{$sub_category->name}}">
                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('category_id') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Category Name :</label>
                            <div class="col-md-6">
                                <select name="category_id" id="" class="form-control">
                                    <option value="{{ optional($sub_category->category)->id }}">
                                        {{ optional($sub_category->category)->name ?? 'null' }}
                                    </option>
                                     @foreach($categories as $data)
                                    <option value="{{$data->id}}">{{$data->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Sub-category Description :</label>
                            <div class="col-md-6">
                                <input type="text" name="description" class="form-control" placeholder="Sub-category description" value="{{$sub_category->description}}">
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right">Image:</label>
                            <div class="col-md-9">
                                <div class="">
                                    <input type="file" id="image" name="image" value="{{$sub_category->image}}">
                                    ( <span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px; <strong>Resolution:</strong> 72</span> )
                                </div>
                                <br />
                                @if($sub_category->image!='')
                                <img width="100" height="100" src="{{$sub_category->image}}">
                                @endif
                                <span class="text-danger">{{ $errors->first('image') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('status') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Status :</label>
                            <div class="col-md-6">
                                <select name="status" id="" class="form-control">
                                    <option value="{{$sub_category->status}}">{{$sub_category->status}}</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('slug') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Slug :</label>
                            <div class="col-md-6">
                                <input type="text" name="slug" class="form-control" placeholder="Slug" value="{{$sub_category->slug}}">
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

    <!-- Add Product End-->

</div>

@stop