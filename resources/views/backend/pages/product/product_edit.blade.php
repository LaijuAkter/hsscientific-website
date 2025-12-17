@extends('backend.master')
@section('content')
    <div class="page-breadcrumb">
        <div class="row">
            <div class="col-12 d-flex no-block align-items-center">
                <h3 class="page-title">Product Management</h3>
                <div class="ml-auto text-right">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Library</li>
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
                    <form class="form-horizontal" method="post" action="{{ route('admin.product.update', $product->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <h5 class="card-title">Edit Product</h5>

                            <div class="border-bottom"></div>
                            <br />

                            <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Product Name :</label>
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Product Name"
                                        value="{{ $product->name }}">
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('price') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Product Price :</label>
                                <div class="col-md-6">
                                    <input type="integer" name="price" class="form-control" placeholder="Product Price"
                                        value="{{ $product->price }}">
                                    <span class="text-danger">{{ $errors->first('price') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('offer_price') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Offer Price :</label>
                                <div class="col-md-6">
                                    <input type="integer" name="offer_price" class="form-control"
                                        placeholder="Product Price" value="{{ $product->offer_price }}">
                                    <span class="text-danger">{{ $errors->first('offer_price') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('model') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Model :</label>
                                <div class="col-md-6">
                                    <input type="text" name="model" class="form-control" placeholder="Product Model"
                                        value="{{ $product->model }}">
                                    <span class="text-danger">{{ $errors->first('model') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('brand') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Brand :</label>
                                <div class="col-md-6">
                                    <input type="text" name="brand" class="form-control" placeholder="Brand Name"
                                        value="{{ $product->brand }}">
                                    <span class="text-danger">{{ $errors->first('brand') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('warranty') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Warranty :</label>
                                <div class="col-md-6">
                                    <input type="text" name="warranty" class="form-control"
                                        placeholder="Warranty (e.g. 1 Year)" value="{{ $product->warranty }}">
                                    <span class="text-danger">{{ $errors->first('warranty') }}</span>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('category_id') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Category Name :</label>
                                <div class="col-md-6">
                                    <select name="category_id" id="" class="form-control">
                                        <option value="{{ optional($product->category)->id }}">
                                            {{ optional($product->category)->name ?? 'No Category Assigned' }}
                                        </option>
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
                                        <option value="{{ optional($product->subCategory)->id }}">
                                            {{ optional($product->subCategory)->name ?? 'No Sub-category Assigned' }}
                                        </option>
                                        @foreach ($sub_category as $data)
                                            <option value="{{ $data->id }}">{{ $data->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('description') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Product Description :</label>
                                <div class="col-md-6">
                                    <input type="text" name="description" class="form-control"
                                        placeholder="Product description" value="{{ $product->description }}">
                                    <span class="text-danger">{{ $errors->first('description') }}</span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 text-right">Image One:</label>
                                <div class="col-md-9">
                                    <input type="file" name="image">
                                    @if ($product->image)
                                        <img width="100" height="100" src="{{ asset($product->image) }}">
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 text-right">Image Two:</label>
                                <div class="col-md-9">
                                    <input type="file" name="img2">
                                    @if ($product->img2)
                                        <img width="100" height="100" src="{{ asset($product->img2) }}">
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 text-right">Image Three:</label>
                                <div class="col-md-9">
                                    <input type="file" name="img3">
                                    @if ($product->img3)
                                        <img width="100" height="100" src="{{ asset($product->img3) }}">
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 text-right">Image Four:</label>
                                <div class="col-md-9">
                                    <input type="file" name="img4">
                                    @if ($product->img4)
                                        <img width="100" height="100" src="{{ asset($product->img4) }}">
                                    @endif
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

                            <div class="form-group {{ $errors->has('status') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Status :</label>
                                <div class="col-md-6">
                                    <select name="status" id="" class="form-control">
                                        <option value="{{ $product->status }}">{{ $product->status }}</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group {{ $errors->has('slug') ? 'has-error' : '' }} row">
                                <label class="col-md-3 text-right" for="disabledTextInput">Slug :</label>
                                <div class="col-md-6">
                                    <input type="text" name="slug" class="form-control" placeholder="Slug"
                                        value="{{ $product->slug }}">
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
