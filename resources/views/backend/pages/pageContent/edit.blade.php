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

                <form class="form-horizontal" method="POST" action="{{ route('admin.page_content.update', $page->id) }}" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <h5 class="card-title">Edit Page_content</h5>
                    <div class="border-bottom"></div>
                    <br />

                    {{-- Page Dropdown --}}
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Page Name</label>
                        <div class="col-md-6">
                            <select name="page_id" class="form-control">
                                <option value="">--Select Parent--</option>
                                @foreach($pages as $p)
                                    <option value="{{ $p->id }}" {{ old('page_id', $page->page_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->page_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Para Title --}}
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Para_title :</label>
                        <div class="col-md-6">
                            <input type="text" name="para_title" class="form-control" placeholder="Para_title" value="{{ old('para_title', $page->para_title) }}">
                            <span class="text-danger">{{ $errors->first('para_title') }}</span>
                        </div>
                    </div>

                    {{-- Details --}}
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Details :</label>
                        <div class="col-md-6">
                            <textarea class="form-control" name="detail" cols="30" rows="2">{{ old('detail', $page->detail) }}</textarea>
                            <script type="text/javascript">
                                CKEDITOR.replace('detail', {
                                    fullPage: true
                                });
                            </script>
                            <span class="text-danger">{{ $errors->first('detail') }}</span>
                        </div>
                    </div>

                    {{-- Image Upload --}}
                    <div class="form-group row">
                        <label class="col-md-3 text-right">Image:</label>
                        <div class="col-md-9">
                            <input type="file" id="image" name="image">
                            ( <span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px; <strong>Resolution:</strong> 72</span> )
                            <span class="text-danger">{{ $errors->first('image') }}</span>
                        </div>
                    </div>

                    {{-- PDF/DOC Upload --}}
                    <div class="form-group row">
                        <label class="col-md-3 text-right">PDF/DOC:</label>
                        <div class="col-md-9">
                            <input type="file" id="pdf_link" name="pdf_link">
                            <span class="text-danger">{{ $errors->first('pdf_link') }}</span>
                        </div>
                    </div>

                    {{-- Image Only Checkbox --}}
                    <div class="form-group row">
                        <label class="col-md-3 text-right"></label>
                        <div class="col-md-6">
                            <input class="form-check-input" type="checkbox" name="image_only" id="optionA" value="A" {{ old('image_only', $page->image_only) == 'A' ? 'checked' : '' }}>
                            <label class="form-check-label" for="optionA">Image Only</label>
                            <span class="text-danger">{{ $errors->first('image_only') }}</span>
                        </div>
                    </div>

                </div>

                {{-- Submit Button --}}
                <div class="text-center">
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

@php
session()->forget('PageAddSuccess');
session()->forget('PageAddError');
session()->forget('PageDeleteSuccess');
session()->forget('PageDeleteError');
session()->forget('PageUpdateSuccess');
session()->forget('PageUpdateError');
@endphp