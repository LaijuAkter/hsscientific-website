@php
$title='Sub-Category Management';
@endphp

@extends('backend.master')
@section('content')
<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h3 class="page-title">{{ $title }}</h3>
            <div class="ml-auto text-right">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid">

    <!-- Add Product Start-->

    <div class="row">
        <div class="col-md-12">
            <div class="card">

                @if(session('SubCategoryAddSuccess'))
                <div class="alert alert-success">
                    {{ session('SubCategoryAddSuccess') }}
                </div>
                @endif

                @if(session('SubCategoryAddError'))
                <div class="alert alert-danger">
                    {{ session('SubCategoryAddError') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(Session::has('SubCategoryDeleteSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('SubCategoryDeleteSuccess') }}
                </div>
                @endif

                @if(Session::has('SubCategoryDeleteError'))
                <div class="alert alert-danger">
                    {{ Session::get('SubCategoryDeleteError') }}
                </div>
                @endif

                @if(Session::has('SubCategoryUpdateSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('SubCategoryUpdateSuccess') }}
                </div>
                @endif

                @if(Session::has('SubCategoryUpdateError'))
                <div class="alert alert-success">
                    {{ Session::get('SubCategoryUpdateError') }}
                </div>
                @endif

                <form class="form-horizontal" method="post" action="{{route('admin.sub.category.store')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h5 class="card-title">Add Sub-Category</h5>

                        <div class="border-bottom"></div>
                        <br />

                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Sub-Category Name :</label>
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Sub-Category Name" value="{{ old('name') }}">

                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Description :</label>
                            <div class="col-md-6">
                                <textarea class="form-control" name="description" cols="30" rows="2"></textarea>
                                <script type="text/javascript">
                                    //<![CDATA[

                                    CKEDITOR.replace('description', {
                                        fullPage: true
                                    });

                                    //]]>
                                </script>
                                <span class="text-danger">{{ $errors->first('description') }}</span>
                            </div> 
                        </div>

                        <div class="form-group {{ $errors->has('category_id') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Category Name :</label>
                            <div class="col-md-6">
                                <select name="category_id" id="" class="form-control">
                                    <option value="">--Select Category--</option>
                                    @foreach($category as $data)
                                    <option value="{{$data->id}}">{{$data->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right">Image:</label>
                            <div class="col-md-9">
                                <div class="">
                                    <input type="file" id="image" name="image">
                                    ( <span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px; <strong>Resolution:</strong> 72</span> )
                                </div>

                                <span class="text-danger">{{ $errors->first('image') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary">Add</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <!-- Add Product End-->

    <!-- View Product Start-->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View Sub-category</h5>
                    <div class="border-bottom"></div>
                    <br />
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl</th>
                                    <th class="text-center">Sub-category Name</th>
                                    <th class="text-center">Category Name</th>
                                    <th class="text-center">Description</th>
                                    <th class="text-center">Image</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sub_category as $data)
                                <tr>
                                    <td class="text-center">{{$data->id}}</td>
                                    <td>{{$data->name}}</td>
                                    <td>{{$data->category->name}}</td>
                                    <td>{{$data->description}}</td>
                                    <td class="text-center">
                                        @if($data->image!='')
                                        <img width="50" height="50" src="{{$data->image}}">
                                        @endif
                                    </td>
                                    <td>{{$data->status}}</td>
                                    <td class="text-center">
                                        <a href="{{route('admin.sub.category.edit', $data->id)}}" class="btn btn-success">Edit</a>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{route('admin.sub.category.destroy', $data->id)}}" method="post" onclick="return confirm('Are you sure, you want to delete this Product?')">
                                            @csrf
                                            <input name="_method" type="hidden" value="DELETE">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Product End-->

</div>

@stop

@php
session()->forget('ProductAddSuccess');
session()->forget('ProductAddError');
session()->forget('ProductDeleteSuccess');
session()->forget('ProductDeleteError');
session()->forget('ProductUpdateSuccess');
session()->forget('ProductUpdateError');
@endphp