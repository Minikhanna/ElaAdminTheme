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
                                    <li><a href="#">Show</a></li>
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
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"style="display: flex; justify-content: space-between; align-items: center;">
                        <strong class="card-title">Product Show</strong>
                        <a href="{{route('products.index')}}" class="btn btn-info">Back</a>
                    </div>
                    <div class="card-body">
    <div class="mb-3">
    <label >Item : {{$product->item_type}}</label>
    </div>
                         
    <div class="mb-3">
    <label >Name : {{$product->name}}</label>
     </div>
    
     <div class="mb-3">
    <label >Selling Price : {{$product->selling_price }}</label>
    </div>
         
    <div class="mb-3">
              <label >Purchase Price : {{$product->purchase_price }}</label>
       </div>    
    
          <div class="mb-3">
              <label >Description :{{$product->description }}</label>
          </div>
          <div class="mb-3">
              <label >Quantity :{{$product->quantity }}</label>
          </div>
          <div class="mb-3">
              <label >Units :  {{$product->unit->unit_name }}</label>
            </div>
            <div class="mb-3">
              <label >Discount Type :  {{$product->discount_type}}</label>
            </div>
            <div class="mb-3">
              <label >Tax :{{$product->tax }}</label>
          </div>
          <div class="mb-3">
              <label >Alert Quantity :{{$product->alert_quantity }}</label>
          </div>
          <div class="mb-3">
              <label >Product Image :{{$product->product_image }}</label>
          </div>
              <div class="mb-3">
              <label >Category :  {{ $product->category->name }}</label>
    
            </div>
                    </div>
                </div>
            </div>

          

        </div>
    </div><!-- .animated -->
</div><!-- .content -->
@endsection
