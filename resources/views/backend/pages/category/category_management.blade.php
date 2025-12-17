@php
$title='Category Management';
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

    <!-- Add Category Start-->

    <div class="row">
        <div class="col-md-12">
            <div class="card">

                @if(session('CategoryAddSuccess'))
                <div class="alert alert-success">
                    {{ session('CategoryAddSuccess') }}
                </div>
                @endif

                @if(session('CategoryAddError'))
                <div class="alert alert-danger">
                    {{ session('CategoryAddError') }}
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

                @if(Session::has('CategoryDeleteSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('CategoryDeleteSuccess') }}
                </div>
                @endif

                @if(Session::has('CategoryDeleteError'))
                <div class="alert alert-danger">
                    {{ Session::get('CategoryDeleteError') }}
                </div>
                @endif

                @if(Session::has('CategoryUpdateSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('CategoryUpdateSuccess') }}
                </div>
                @endif

                @if(Session::has('CategoryUpdateError'))
                <div class="alert alert-success">
                    {{ Session::get('CategoryUpdateError') }}
                </div>
                @endif

                <form class="form-horizontal" method="post" action="{{route('admin.category.store')}}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <h5 class="card-title">Add Category</h5>

                        <div class="border-bottom"></div>
                        <br />

                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Category Name :</label>
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Category Name" value="{{ old('name') }}">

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

    <!-- Add Category End-->

    <!-- View Category Start-->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View Category</h5>
                    <div class="border-bottom"></div>
                    <br />
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Sl</th>
                                    <th class="text-center">Category Name</th>
                                    <th class="text-center">Description</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Image</th>
                                    <th class="text-center">Action</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($category as $data)
                                <tr>
                                    <td class="text-center">{{$data->id}}</td>

                                    <td>{{$data->name}}</td>
                                    <td>{{$data->description}}</td>
                                    <td>{{$data->status}}</td>
                                    <td class="text-center">
                                        @if($data->image!='')
                                        <img width="50" height="50" src="{{$data->image}}">
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{route('admin.category.edit', $data->id)}}" class="btn btn-success">Edit</a>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{route('admin.category.destroy', $data->id)}}" method="post" onclick="return confirm('Are you sure, you want to delete this Category?')">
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

    <!-- View Category End-->

</div>

@stop

@php
session()->forget('CategoryAddSuccess');
session()->forget('CategoryAddError');
session()->forget('CategoryDeleteSuccess');
session()->forget('CategoryDeleteError');
session()->forget('CategoryUpdateSuccess');
session()->forget('CategoryUpdateError');
@endphp