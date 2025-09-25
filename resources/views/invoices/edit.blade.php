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
                            <div class="card-header">Edit Invoice</div>
							<form action="{{route('invoices.update', $invoice->id)}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                                <div class="card-body card-block">
                                <div class="form-group"><label for="invoice_to" class=" form-control-label">Invoice To</label>
								<input type="text" id="invoice_to" name="invoice_to" placeholder="" class="form-control"value="{{$invoice->invoice_to}}">
								@error('invoice_to') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="phone" class=" form-control-label">Phone</label>
								<input type="text" id="phone" name="phone" placeholder="" class="form-control"value="{{$invoice->phone}}">
								@error('phone') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="total" class=" form-control-label">Total</label>
								<input type="text" id="total" name="total" placeholder="" class="form-control"value="{{$invoice->total}}">
								@error('total') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="payment_mode" class=" form-control-label">Payment Mode</label>
								<input type="text" id=" payment_mode" name=" payment_mode" placeholder="" class="form-control"value="{{$invoice->payment_mode}}">
								@error(' payment_mode') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="balance" class=" form-control-label">Payment Mode</label>
								<input type="text" id="balance" name="balance" placeholder="" class="form-control"value="{{$invoice->balance}}">
								@error('balance') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="due_date" class=" form-control-label">Due Date</label>
								<input type="text" id="due_date" name="due_date" placeholder="" class="form-control"value="{{$invoice->due_date}}">
								@error('due_date') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="status" class=" form-control-label">Status</label>
								<select name="status" id="status" class="form-control" value="{{$invoice->status}}">
									<option value="Select status">Select status </option>
                                    <option value="Unpaid">Unpaid</option>
                                    <option value="Paid">Paid</option>	
                                    <option value="Partially Paid">Partially Paid</option>	
                                    <option value="Overdue">Overdue</option>	
                                    <option value="Cancelled">Cancelled</option>	
								</select>
								@error('status') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="tax" class=" form-control-label">Tax</label>
								<select name="tax" id="tax" class="form-control"value="{{$invoice->tax}}">
									<option value="Select Tax">Select Tax</option>
                                    <option value="IVA-(21%)">IVA-(21%)</option>
                                    <option value="IRPF-(-15%)">IRPF-(-15%)</option>
                                    <option value="PDV-(20%)">PDV-(20%)</option>	
                                    <option value="No Tax">No Tax</option>
								</select>
								@error('tax') <span class="text-danger">{{$message}}</span>@enderror
								</div>
                                <div class="form-group"><label for="discount_type" class=" form-control-label">Discount Type</label>
                                <select name="discount_type" id="discount_type" class="form-control"value="{{$invoice->discount_type}}">
									<option value="Select discount type">Select discount type </option>
                                    <option value="Percentage">Percentage</option>
                                    <option value="Fixed">Fixed</option>	
								</select>
								@error('discount_type') <span class="text-danger">{{$message}}</span>@enderror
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


                                
                               