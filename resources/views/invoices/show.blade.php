@extends('layouts.main')

@section('content')
<div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1>Invoices</h1>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Invoice</a></li>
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
                        <strong class="card-title">Invoice Show</strong>
                        <a href="{{route('invoices.index')}}" class="btn btn-info">Back</a>
                    </div>
                    <div class="card-body">
                         
					<div class="mb-3">
						<label >Invoice To :  {{$invoice->invoice_to }}</label>
					</div>
					<div class="mb-3">
						<label >Phone : {{$invoice->phone}}</label>					   
					</div>
                    <div class="mb-3">
						<label >Total: {{$invoice->total}}</label>					   
					</div>

                    <div class="mb-3">
						<label >Paid: {{$invoice->paid}}</label>					   
					</div>
                    <div class="mb-3">
						<label >Payment Mode: {{$invoice->payment_mode}}</label>					   
					</div>


					<div class="mb-3">
						<label >Balance : {{$invoice->balance }}</label>	
					</div>
            
					<div class="mb-3">
						<label >Due Date : {{$invoice->due_date }}</label>	
					</div>        

                    
					<div class="mb-3">
						<label >Status : {{$invoice->status }}</label>	
					</div>  
    

                    <div class="mb-3">
						<label >Discount Type : {{$invoice->discount_type}}</label>
                    </div>
						
					 <div class="mb-3">
						<label >Tax : {{$invoice->tax}}</label>
						
					</div>
                    </div>
                </div>
            </div>

          

        </div>
    </div><!-- .animated -->
</div><!-- .content -->
@endsection
