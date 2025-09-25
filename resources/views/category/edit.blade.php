@extends('layouts.main')
@section('content')
<div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Category</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Category</a></li>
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
                            <div class="card-header">Edit Category</div>
							 <form action=" {{ route('category.update' , $category->id)}}" method="POST">
							@csrf
							@method('PUT')
                            <div class="card-body card-block">
                                <div class="form-group"><label for="name" class=" form-control-label">Name</label>
								<input type="text" id="name" name="name" placeholder="" class="form-control"value="{{$category->name}}">
								@error('name') <span class="text-danger">{{$message}}</span>@enderror
								</div>
								 <div class="form-group"><label for="description" class=" form-control-label">Description</label>
								 <textarea name="description" rows="2"class="form-control">{{$category->description}}</textarea>
								@error('description') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                
                                <div class="row form-group">
                                        
                                        <div class="col col-md-3">
                                            <div class="form-check-inline form-check">
                                                <label for="status" class="form-check-label ">
                                                    <input type="checkbox" id="status" name="status" value="true" class="form-check-input"{{ $category->status == 1 ? 'checked':''}}>Status
                                                </label>
                                               
                                            </div>
                                        </div>
										@error('status') <span class="text-danger">{{$message}}</span>@enderror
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

