@extends('layouts.main')

@section('content')
<div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Vendor</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Vendors</a></li>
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
                        <strong class="card-title">Vendor Show</strong>
                        <a href="{{route('persons.index')}}" class="btn btn-info">Back</a>
                    </div>
                    <div class="card-body">
                    <div class="mb-3">
    <label>Image:{{$vendor->vendor_image}}</label>
      @if($vendor->vendor_image)
        <img src="{{ asset('vendors/'.$vendor->vendor_image) }}" alt="Vendor Image" width="100">
       @else
        <p>No image available</p>
      @endif
</div>
                         
    <div class="mb-3">
    <label >Name : {{$vendor->name}}</label>
     </div>
    
     <div class="mb-3">
    <label >Phone : {{$vendor->phone}}</label>
    </div>
         
    <div class="mb-3">
              <label >Email: {{$vendor->email }}</label>
       </div>    
    
          <div class="mb-3">
              <label >Balance :{{$vendor->balance }}</label>
          </div>
          
         
                    </div>
                </div>
            </div>

          

        </div>
    </div><!-- .animated -->
</div><!-- .content -->
@endsection
