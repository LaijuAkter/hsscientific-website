@php
    $title = 'Product Management';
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
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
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

                    @if (session('ProductAddSuccess'))
                        <div class="alert alert-success">
                            {{ session('ProductAddSuccess') }}
                        </div>
                    @endif

                    @if (session('ProductAddError'))
                        <div class="alert alert-danger">
                            {{ session('ProductAddError') }}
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

                    @if (Session::has('ProductDeleteSuccess'))
                        <div class="alert alert-success">
                            {{ Session::get('ProductDeleteSuccess') }}
                        </div>
                    @endif

                    @if (Session::has('ProductDeleteError'))
                        <div class="alert alert-danger">
                            {{ Session::get('ProductDeleteError') }}
                        </div>
                    @endif

                    @if (Session::has('ProductUpdateSuccess'))
                        <div class="alert alert-success">
                            {{ Session::get('ProductUpdateSuccess') }}
                        </div>
                    @endif

                    @if (Session::has('ProductUpdateError'))
                        <div class="alert alert-success">
                            {{ Session::get('ProductUpdateError') }}
                        </div>
                    @endif

                    <form class="form-horizontal" method="post" action="{{ route('admin.product.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <h5 class="card-title">Add Product</h5>

                            <div class="border-bottom"></div>
                            <br />

                            <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Product Name :</label>
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Product Name"
                                        value="{{ old('name') }}">

                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('price') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Product Price :</label>
                                <div class="col-md-6">
                                    <input type="integer" name="price" class="form-control" placeholder="Product Price"
                                        value="{{ old('price') }}">

                                    <span class="text-danger">{{ $errors->first('price') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('price') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Offer Price :</label>
                                <div class="col-md-6">
                                    <input type="integer" name="offer_price" class="form-control" placeholder="Offer Price"
                                        value="{{ old('price') }}">

                                    <span class="text-danger">{{ $errors->first('offer_price') }}</span>
                                </div>
                            </div>

                            <!-- Model -->
                            <div class="form-group {{ $errors->has('model') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Model :</label>
                                <div class="col-md-6">
                                    <input type="text" name="model" class="form-control" placeholder="Product Model"
                                        value="{{ old('model') }}">
                                </div>
                            </div>

                            <!-- Brand -->
                            <div class="form-group {{ $errors->has('brand') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Brand :</label>
                                <div class="col-md-6">
                                    <input type="text" name="brand" class="form-control" placeholder="Brand Name"
                                        value="{{ old('brand') }}">
                                </div>
                            </div>

                            <!-- Warranty -->
                            <div class="form-group {{ $errors->has('warranty') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Warranty :</label>
                                <div class="col-md-6">
                                    <input type="text" name="warranty" class="form-control"
                                        placeholder="Warranty (optional)" value="{{ old('warranty') }}">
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
                                        @foreach ($category as $data)
                                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('sub_category_id') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Sub-category Name :</label>
                                <div class="col-md-6">
                                    <select name="sub_category_id" id="" class="form-control">
                                        <option value="">--Select Sub-category--</option>
                                        @foreach ($sub_category as $data)
                                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Image One --}}
                            <div class="form-group {{ $errors->has('image') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Image One:</label>
                                <div class="col-md-9">
                                    <input type="file" name="image" id="image">
                                    (<span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px;
                                        <strong>Resolution:</strong> 72</span>)
                                    <br><br>
                                    @if (!empty($product->image))
                                        <img width="100" height="100" src="{{ $product->image }}">
                                    @endif
                                    <span class="text-danger">{{ $errors->first('image') }}</span>
                                </div>
                            </div>

                            {{-- Image Two --}}
                            <div class="form-group {{ $errors->has('img2') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Image Two:</label>
                                <div class="col-md-9">
                                    <input type="file" name="img2" id="img2">
                                    (<span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px;
                                        <strong>Resolution:</strong> 72</span>)
                                    <br><br>
                                    @if (!empty($product->img2))
                                        <img width="100" height="100" src="{{ $product->img2 }}">
                                    @endif
                                    <span class="text-danger">{{ $errors->first('img2') }}</span>
                                </div>
                            </div>

                            {{-- Image Three --}}
                            <div class="form-group {{ $errors->has('img3') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Image Three:</label>
                                <div class="col-md-9">
                                    <input type="file" name="img3" id="img3">
                                    (<span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px;
                                        <strong>Resolution:</strong> 72</span>)
                                    <br><br>
                                    @if (!empty($product->img3))
                                        <img width="100" height="100" src="{{ $product->img3 }}">
                                    @endif
                                    <span class="text-danger">{{ $errors->first('img3') }}</span>
                                </div>
                            </div>

                            {{-- Image Four --}}
                            <div class="form-group {{ $errors->has('img4') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right">Image Four:</label>
                                <div class="col-md-9">
                                    <input type="file" name="img4" id="img4">
                                    (<span><strong>Width:</strong> 400px; <strong>Height:</strong> 400px;
                                        <strong>Resolution:</strong> 72</span>)
                                    <br><br>
                                    @if (!empty($product->img4))
                                        <img width="100" height="100" src="{{ $product->img4 }}">
                                    @endif
                                    <span class="text-danger">{{ $errors->first('img4') }}</span>
                                </div>
                            </div>



                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 text-right">Stock:</label>
                            <div class="col-md-6">
                                <input type="checkbox" name="stock" value="1"
                                    {{ old('stock') ? 'checked' : '' }}>
                                <span class="text-danger">{{ $errors->first('stock') }}</span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 text-right">Feature:</label>
                            <div class="col-md-6">
                                <input type="checkbox" name="feature" value="1"
                                    {{ old('feature') ? 'checked' : '' }}>
                                <span class="text-danger">{{ $errors->first('feature') }}</span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 text-right">Best Seller:</label>
                            <div class="col-md-6">
                                <input type="checkbox" name="best_seller" value="1"
                                    {{ old('best_seller') ? 'checked' : '' }}>
                                <span class="text-danger">{{ $errors->first('best_seller') }}</span>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 text-right">Trending:</label>
                            <div class="col-md-6">
                                <input type="checkbox" name="trending" value="1"
                                    {{ old('trending') ? 'checked' : '' }}>
                                <span class="text-danger">{{ $errors->first('trending') }}</span>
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
                        <h5 class="card-title">View Product</h5>
                        <div class="border-bottom"></div>
                        <br />
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">Sl</th>
                                        <th class="text-center">Product</th>
                                        <th class="text-center">Category</th>
                                        <th class="text-center">Model/Brand</th>
                                        <th class="text-center">Description</th>
                                        <th class="text-center">Image</th>
                                        <th class="text-center">Image</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($product as $data)
                                        <tr>
                                            <td class="text-center">{{ $data->id }}</td>
                                            <td>{{ $data->name }}
                                                <br>{{ $data->price }}
                                            </td>
                                            <td>{{ $data->category->name ?? '' }}
                                                <br>{{ $data->subCategory->name ?? '' }}
                                            </td>
                                            <td class="text-center">{{ $data->model ?? '' }}
                                                <br>{{ $data->brand ?? '' }}
                                                <br>{{ $data->warranty ?? '' }}
                                            </td>
                                            <td>
                                                {{ \Illuminate\Support\Str::words(strip_tags($data->description), 2, '...') }}
                                            </td>
                                            <td class="text-center">
                                                @if ($data->image != '')
                                                    <img width="50" height="50" src="{{ $data->image }}">
                                                @endif
                                                <br>
                                                @if ($data->img3 != '')
                                                    <img width="50" height="50" src="{{ $data->img3 }}">
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($data->img2 != '')
                                                    <img width="50" height="50" src="{{ $data->img2 }}">
                                                @endif
                                                <br>
                                                @if ($data->img4 != '')
                                                    <img width="50" height="50" src="{{ $data->img4 }}">
                                                @endif
                                            </td>

                                            <td>{{ $data->status }}
                                                <br>
                                                @if ($data->stock == 1)
                                                    InStock
                                                @else
                                                    StockOut
                                                @endif
                                                <br>
                                                @if ($data->feature)
                                                    <span class="badge bg-primary"
                                                        style="color: aliceblue">Featured</span>
                                                @endif

                                                @if ($data->best_seller)
                                                    <span class="badge bg-success" style="color: aliceblue">Best
                                                        Seller</span>
                                                @endif

                                                @if ($data->trending)
                                                    <span class="badge bg-danger" style="color: rgb(255, 255, 255)">Hot
                                                        Trend</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.product.edit', $data->id) }}"
                                                    class="btn btn-success">Edit</a>
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('admin.product.destroy', $data->id) }}"
                                                    method="post"
                                                    onsubmit="return confirm('Are you sure, you want to delete this Product?')">
                                                    @csrf
                                                    <input name="_method" type="hidden" value="DELETE">
                                                    <button class="btn btn-danger" type="submit">Del</button>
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
