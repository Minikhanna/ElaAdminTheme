@extends('layouts.main')
@section('content')
<div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Unit</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Units</a></li>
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
                            <div class="card-header">Edit Unit</div>
							 <form action=" {{ route('units.update' , $unit->id)}}" method="POST">
							@csrf
							@method('PUT')
                            <div class="card-body card-block">
                                <div class="form-group"><label for="unit_name" class=" form-control-label">Unit Name</label>
								<input type="text" id="unit_name" name="unit_name" placeholder="Edit unit name" class="form-control"value="{{$unit->unit_name}}">
								@error('unit_name') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="short_name" class=" form-control-label">Short Name</label>
								<input type="text" id="short_name" name="short_name" placeholder="Edit unit name" class="form-control"value="{{$unit->short_name}}">
								@error('short_name') <span class="text-danger">{{$message}}</span>@enderror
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

