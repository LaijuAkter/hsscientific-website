@php
$title='PageManagement';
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

                @if(session('PageAddSuccess'))
                <div class="alert alert-success">
                    {{ session('PageAddSuccess') }}
                </div>
                @endif

                @if(session('PageAddError'))
                <div class="alert alert-danger">
                    {{ session('PageAddError') }}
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

                @if(Session::has('PageDeleteSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('PageDeleteSuccess') }}
                </div>
                @endif

                @if(Session::has('PageDeleteError'))
                <div class="alert alert-danger">
                    {{ Session::get('PageDeleteError') }}
                </div>
                @endif

                @if(Session::has('PageUpdateSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('PageUpdateSuccess') }}
                </div>
                @endif

                @if(Session::has('PageUpdateError'))
                <div class="alert alert-success">
                    {{ Session::get('PageUpdateError') }}
                </div>
                @endif

                <form class="form-horizontal" method="post" action="{{route('admin.page.store')}}" enctype="multipart/form-data">
                     @csrf
                    <div class="card-body">
                        <h5 class="card-title">Add Page</h5>

                        <div class="border-bottom"></div>
                        <br/>

                          {{-- <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Page id :</label>
                            <div class="col-md-6">
                                <input type="number" name="page_id" class="form-control" placeholder="Page ID" value="{{ old('name') }}">

                                <span class="text-danger">{{ $errors->first('id') }}</span>
                            </div>
                        </div> --}}

                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Page Name :</label>
                            <div class="col-md-6">
                                <input type="text" name="page_name" class="form-control" placeholder="Page Name" value="{{ old('name') }}">

                                <span class="text-danger">{{ $errors->first('name') }}</span>
                            </div>
                        </div>

                      
                        <div class="form-group {{ $errors->has('slug') ? 'has-error' : '' }} row">
                            <label class="col-md-3 text-right" for="disabledTextInput">Slug :</label>
                            <div class="col-md-6">
                                <input type="text" name="slug" class="form-control" placeholder="Slug" value="{{ old('name') }}">

                                <span class="text-danger">{{ $errors->first('slug') }}</span>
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
                    <h5 class="card-title">View Page List</h5>
                    <div class="border-bottom"></div>
                    <br/>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr> 
                                    <th class="text-center">Sl</th>
                                    {{-- <th class="text-center">Page ID</th> --}}
                                    <th class="text-center">Page Name</th>
                                    <th class="text-center">Slug</th>
                                    <th class="text-center">Action</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($page as $p)
                                <tr>
                                    <td class="text-center">{{$p->id}}</td>

                                    {{-- <td>{{$p->page_id}}</td> --}}
                                    <td>{{$p->page_name}}</td>
                                    <td>{{$p->slug}}</td>
                                    
                                    <td class="text-center">
                                        <a href="{{route('admin.page.edit', $p->id)}}" class="btn btn-success">Edit</a>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{route('admin.page.destroy', $p->id)}}" method="post" onclick="return confirm('Are you sure, you want to delete this Category?')">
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
session()->forget('PageAddSuccess');
session()->forget('PageAddError');
session()->forget('PageDeleteSuccess');
session()->forget('PageDeleteError');
session()->forget('PageUpdateSuccess');
session()->forget('PageUpdateError');
@endphp