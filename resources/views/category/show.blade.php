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
                        <strong class="card-title">Category Show</strong>
                        <a href="{{route('category.index')}}" class="btn btn-info">Back</a>
                    </div>
                    <div class="card-body">
                         
					<div class="mb-3">
						<label >Name : {{$category->name}}</label>
					  
						
					</div>
					<div class="mb-3">
						<label >Description :{{$category->description }}</label>
					 

					   
					</div>
					<div class="mb-3">
						<label >Status : {{$category->status==1 ? 'Visible':'Hidden'}}</label>
						
					</div>
    
                    </div>
                </div>
            </div>

          

        </div>
    </div><!-- .animated -->
</div><!-- .content -->
@endsection
