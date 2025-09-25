@extends('layouts.main')
@section('content')
<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Product</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="#">Product</a></li>
                            <li><a href="#">Edit</a></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">Edit Product</div>
                    <form action="{{route('products.update', $product->id)}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body card-block">
                            <div class="form-group"><label for="item_type" class=" form-control-label">Item Type</label><br>
                                {{$product->item_type}}
                                <br>
                                <input type="radio" id="product" name="item_type" value="Product">
                                <label for="product">Product</label><br>
                                <input type="radio" id="service" name="item_type" value="Service">
                                <label for="service">Service</label>
                                @error('item_type') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group"><label for="name" class=" form-control-label">Name</label>
                                <input type="text" id="name" name="name" placeholder="" class="form-control" value="{{$product->name}}">
                                @error('name') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group"><label for="selling_price" class=" form-control-label">Selling Price</label>
                                <input type="text" id="selling_price" name="selling_price" placeholder="" class="form-control" value="{{$product->selling_price}}">
                                @error('selling_price') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group"><label for="purchase_price" class=" form-control-label">Purchase Price</label>
                                <input type="text" id="purchase_price" name="purchase_price" placeholder="" class="form-control" value="{{$product->purchase_price}}">
                                @error('purchase_price') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group"><label for="description" class=" form-control-label">Description</label>
                                <textarea name="description" rows="2" class="form-control" value="{{$product->description}}"></textarea>
                                @error('description') <span class="text-danger">{{$message}}</span>@enderror
                            </div>

                            <div class="form-group"><label for="quantity" class=" form-control-label"> Quantity</label>
                                <input type="text" id="quantity" name="quantity" placeholder="" class="form-control" value="{{$product->quantity}}">
                                @error('quantity') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group"><label for="street" class=" form-control-label">Unit</label>
                                <select name="units" id="units" class="form-control">
                                    <option value="">Select Unit</option>
                                    @foreach($unit as $val)
                                    <option value="{{$val->id}}" {{$product->units == $val->id ? 'selected' : ''}}>{{$val->unit_name}}</option>
                                    @endforeach
                                </select>
                                @error('units') <span class="text-danger">{{$message}}</span>@enderror
                            </div>


                            <div class="form-group"><label for="street" class=" form-control-label">Discount Type</label>
                                <select name="discount_type" id="discount_type" class="form-control" value="{{$product->discount_type}}">
                                    <option value="Select discount type">Select discount type</option>
                                    <option value="Percentage">Percentage</option>
                                    <option value="Fixed">Fixed</option>
                                </select>
                                @error('discount_type') <span class="text-danger">{{$message}}</span>@enderror
                            </div>

                            <div class="form-group"><label for="street" class=" form-control-label">Tax</label>
                                <select name="tax" id="tax" class="form-control" value="{{$product->tax}}">
                                    <option value="Select Tax">Select Tax</option>
                                    <option value="IVA-(21%)">IVA-(21%)</option>
                                    <option value="IRPF-(-15%)">IRPF-(-15%)</option>
                                    <option value="DV-(20%)">PDV-(20%)</option>
                                </select>
                                @error('tax') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group"><label for="alert_quantity" class=" form-control-label">Alert Quantity</label>
                                <input type="text" id="alert_quantity" name="alert_quantity" placeholder="" class="form-control" value="{{$product->alert_quantity}}">
                                @error('alert_quantity') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label for="product_image" class="form-control-label">Upload New Image (Optional)</label>
                                <input type="file" id="product_image" name="product_image" class="form-control">
                                @if($product->product_image)
                                <img src="{{ asset('images/'.$product->product_image) }}" alt="Product Image" width="100">
                                @endif
                                @error('product_image') <span class="text-danger">{{$message}}</span>@enderror
                            </div>

                            <div class="form-group"><label for="street" class=" form-control-label">Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach($category as $val)
                                    <option value="{{$val->id}}" {{$product->category_id == $val->id ? 'selected' : ''}}>{{$val->name}}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <span class="text-danger">{{$message}}</span>@enderror
                            </div>


                            <div class="form-group">
                                <button type="submit" class="btn btn-info btn-sm">
                                    <i class="fa fa-dot-circle-o"></i> Submit
                                </button>

                            </div>
                        </div>
                    </form>
                </div>
            </div>



        </div>


    </div><!-- .animated -->
</div><!-- .content -->

@endsection