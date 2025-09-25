
@extends('layouts.main')
@section('content')
<div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Customer</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Customer</a></li>
                                    <li><a href="#">Add</a></li>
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
                            <div class="card-header">Edit Customer</div>
							 <form action="{{route('customers.update', $customer->id)}}" method="POST">
								@method('PUT')
								@csrf
                            <div class="card-body card-block">
                                <div class="form-group"><label for="name" class=" form-control-label">Name</label>
								<input type="text" id="name" name="name" placeholder="" class="form-control" value="{{$customer->name}}">
								@error('name') <span class="text-danger">{{$message}}</span>@enderror
								</div>
								 <div class="form-group"><label for="phone" class=" form-control-label">Phone</label>
								 <input type="text" id="phone" name="phone" placeholder="" class="form-control" value="{{$customer->phone}}">
								@error('phone') <span class="text-danger">{{$message}}</span>@enderror
								</div>
								 <div class="form-group"><label for="balance" class=" form-control-label">Balance</label>
								 <input type="text" id="balance" name="balance" placeholder="" class="form-control" value="{{$customer->balance}}">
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
