@extends('layouts.main')
@section('content')
<div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Vendors</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Vendor</a></li>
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
                            <div class="card-header">Edit Vendor</div>
							<form action=" {{ route('persons.update' , $vendor->id)}}" method="POST">
							@csrf
							@method('PUT')
                            <div class="card-body card-block">
                            <div class="form-group">
                            <label for="vendor_image" class="form-control-label">Upload New Image (Optional)</label>
                            <input type="file" id="vendor_image" name="vendor_image" class="form-control">
                             @if($vendor->vendor_image)
                              <img src="{{asset('vendors/'.$vendor->vendor_image) }}" alt="Vendor Image" width="100">
                             @endif
                              @error('vendor_image') <span class="text-danger">{{$message}}</span>@enderror
								</div>

                                <div class="form-group"><label for="name" class=" form-control-label">Name</label>
								<input type="text" id="name" name="name" placeholder="" class="form-control"value="{{$vendor->name}}">
								@error('name') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="phone" class=" form-control-label">Phone</label>
								<input type="phone" id="phone" name="phone" placeholder="" class="form-control"value="{{$vendor->phone}}">
								@error('phone') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="email" class=" form-control-label">Email</label>
								<input type="email" id="email" name="email" placeholder="" class="form-control"value="{{$vendor->email}}">
								@error('email') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="balance" class=" form-control-label">Balance</label>
								<input type="balance" id="balance" name="balance" placeholder="" class="form-control"value="{{$vendor->balance}}">
								@error('balance') <span class="text-danger">{{$message}}</span>@enderror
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

