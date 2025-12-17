@extends('backend.master')

@section('content')



    @php
        $title = 'Page Content Management';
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

                    @if (session('PageAddSuccess'))
                        <div class="alert alert-success">
                            {{ session('PageAddSuccess') }}
                        </div>
                    @endif

                    @if (session('PageAddError'))
                        <div class="alert alert-danger">
                            {{ session('PageAddError') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (Session::has('PageDeleteSuccess'))
                        <div class="alert alert-success">
                            {{ Session::get('PageDeleteSuccess') }}
                        </div>
                    @endif

                    @if (Session::has('PageDeleteError'))
                        <div class="alert alert-danger">
                            {{ Session::get('PageDeleteError') }}
                        </div>
                    @endif

                    @if (Session::has('PageUpdateSuccess'))
                        <div class="alert alert-success">
                            {{ Session::get('PageUpdateSuccess') }}
                        </div>
                    @endif
                    @if (Session::has('PageUpdateError'))
                        <div class="alert alert-success">
                            {{ Session::get('PageUpdateError') }}
                        </div>
                    @endif




                    <form method="POST" action="{{ route('admin.page_content.store') }}" enctype="multipart/form-data">

                        @csrf
                        <div class="card-body">
                            <h5 class="card-title">Add Page_content</h5>

                            <div class="border-bottom"></div>
                            <br />


                            <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Page Name</label>
                                <div class="col-md-6">
                                    <select name="page_id" id="" class="form-control">
                                        <option value="">--Select Parent--</option>
                                        @foreach ($pages as $p)
                                            <option value="{{ $p->id }}">{{ $p->page_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Para_title :</label>
                                <div class="col-md-6">
                                    <input type="text" name="para_title" class="form-control" placeholder="Para_title"
                                        value="{{ old('name') }}">

                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>


                            <div class="form-group {{ $errors->has('detail') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Details :</label>
                                <div class="col-md-6">
                                    <textarea class="form-control" name="detail" cols="30" rows="2"></textarea>
                                    <script type="text/javascript">
                                        //<![CDATA[

                                        CKEDITOR.replace('detail', {
                                            fullPage: true
                                        });

                                        //]]>
                                    </script>
                                    <span class="text-danger">{{ $errors->first('details') }}</span>
                                </div>
                            </div>



                            <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Images:</label>
                                <div class="col-md-9">
                                    <div class="">
                                        <input type="file" id="image" name="image" multiple="multiple">
                                        ( <span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px;
                                            <strong>Resolution:</strong> 72</span> )
                                    </div>

                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>
                            </div>


                            <div class="form-group {{ $errors->has('pdf_link') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">PDF/DOC:</label>
                                <div class="col-md-9">
                                    <input type="file" id="pdf_link" name="pdf_link" accept="application/pdf">
                                </div>
                            </div>


                            <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput"></label>
                                <div class="col-md-6">
                                    <input class="form-check-input" type="checkbox" name="image_only" id="optionA"
                                        value="A">
                                    <label class="form-check-label" for="optionA">Image Only</label>

                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>
                        </div>
                </div>



                <div class="text-center">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary mb-4">Add</button>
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
                    <h5 class="card-title">View Page Content</h5>
                    <div class="border-bottom"></div>
                    <br />
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Page</th>
                                    <th class="text-center">Para_title</th>
                                    <th class="text-center">Details</th>
                                    <th class="text-center">Image</th>
                                    <th class="text-center">PDF/DOC</th>
                                    <th class="text-center">Image Only</th>
                                    <th class="text-center">Update</th>
                                    <th class="text-center">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($page_content as $p_c)
                                    <tr>
                                        <td class="text-center">{{ $p_c->page->page_name ?? 'N/A' }}</td>

                                        <td class="text-center">{{ $p_c->para_title }}</td>
                                        <td class="text-center">{!! $p_c->detail !!}</td>

                                        <td class="text-center">
                                            <img src="{{ ( $p_c->image) }}" alt="Image" width="70px">

                                          
                                        </td>

                                        <td class="text-center">
                                            @if ($p_c->pdf_link)
                                                <a href="{{  $p_c->pdf_link}}"
                                                    target="_blank">View</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        
                                        <td class="text-center">
                                            {{ $p_c->image_only ? 'Yes' : 'No' }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.page_content.edit', $p_c->id) }}"
                                                class="btn btn-success">Edit</a>

                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('admin.page_content.destroy', $p_c->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure, you want to delete this Page?')">
                                                @csrf
                                                @method('DELETE')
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
