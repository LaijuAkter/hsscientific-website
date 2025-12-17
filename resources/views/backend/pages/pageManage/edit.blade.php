@extends('backend.master')

@section('content')



@php
$title='Page Content Management';
@endphp


<div class="page-breadcrumb">
    <div class="row">
        <div class="col-12 d-flex no-block align-items-center">
            <h3 class="page-title">{{ $title }}</h3>
            <div class="ml-auto text-right">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="">Home</a></li>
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
                <div class="alert alert-success">
                    {{ Session::get('PageDeleteError') }}
                </div>
                @endif

                @if(Session::has('PageUpdateSuccess'))
                <div class="alert alert-success">
                    {{ Session::get('PageUpdateSuccess') }}
                </div>
                @endif
                @if(Session::has('PageUpdateError'))
                <div class="alert alert-danger">
                    {{ Session::get('PageUpdateError') }}
                </div>
                @endif

                <form method="POST" action="{{ route('admin.page.update', $page->id) }}" enctype="multipart/form-data">
                 
                    @csrf
                  
                    <div class="card-body">
                        <h5 class="card-title">Edit Page Content</h5>
                        <div class="border-bottom mb-3"></div>

                        {{-- Page Id --}}
                        <div class="form-group row {{ $errors->has('page_name') ? 'has-error' : '' }}">
                            <label class="col-md-3 text-right" for="page_name">Page ID:</label>
                            <div class="col-md-6">
                                <input type="number" name="page_id" id="page_name" class="form-control"value="{{ old('page_id') }}"
>
                                <span class="text-danger">{{ $errors->first('page_name') }}</span>
                            </div>
                        </div>

                        {{-- Page Name --}}
<div class="form-group row {{ $errors->has('page_name') ? 'has-error' : '' }}">
    <label class="col-md-3 text-right" for="page_name">Page Name:</label>
    <div class="col-md-6">
        <input type="text" name="page_name" id="page_name" class="form-control" value="{{ old('page_name', $page->page_name) }}">
        <span class="text-danger">{{ $errors->first('page_name') }}</span>
    </div>
</div>

{{-- Slug --}}
<div class="form-group row {{ $errors->has('slug') ? 'has-error' : '' }}">
    <label class="col-md-3 text-right" for="slug">Slug:</label>
    <div class="col-md-6">
        <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $page->slug) }}">
        <span class="text-danger">{{ $errors->first('slug') }}</span>
    </div>
</div>


                        {{-- Add more fields as needed --}}

                        {{-- Submit Button --}}
                        <div class="form-group row">
                            <div class="col-md-9 text-right">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </form>
        </div>

    </div>
</div>

<!-- Add Category End-->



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