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
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">Add Invoice</div>
                    <form action="{{route('invoices.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body card-block">

                            <div class="form-row">
                                <div class="form-group"><label for="invoice_to" class=" form-control-label">Invoice To</label>
                                    <input type="text" id="invoice_to" name="invoice_to" class="form-control" placeholder="Enter Invoice To">
                                    @error('invoice_to') <span class="text-danger">{{$message}}</span>@enderror
                                </div>

                                <div class="form-group"><label for="invoice_number" class=" form-control-label">Invoice Number</label>
                                    <input type="text" id="invoice_number" name="invoice_number" class="form-control" placeholder="Enter Invoice Number">
                                    @error('invoice_number') <span class="text-danger">{{$message}}</span>@enderror
                                </div>

                                <div class="form-group"><label for="street" class=" form-control-label">Customer</label>
                                    <select name="customer" id="customer" class="form-control">
                                        <option value="">Select Customer</option>
                                        @foreach($customer as $val)
                                        <option value="{{$val->id}}">{{$val->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('customer') <span class="text-danger">{{$message}}</span>@enderror
                                </div>

                                <div class="form-group">
                                    <label for="invoice_date" class=" form-control-label">Invoice Date</label>
                                    <input type="date" id="invoice_date" name="invoice_date" class="form-control" placeholder="">

                                    @error('invoice_date') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group"><label for="due_date" class=" form-control-label">Due Date</label>
                                    <input type="date" id="due_date" name="due_date" placeholder="" class="form-control">
                                    @error('due_date') <span class="text-danger">{{$message}}</span>@enderror
                                </div>

                                <div class="form-group"><label for="status" class="form-control-label"> Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="Select status">Select status </option>
                                        <option value="Paid">Paid</option>
                                        <option value="Overdue">Overdue</option>
                                        <option value="Cancelled">Cancelled</option>
                                        <option value="Partially Paid">Partially Paid</option>
                                        <option value="Draft">Draft</option>
                                    </select>
                                    @error('status') <span class="text-danger">{{$message}}</span>@enderror
                                </div>

                                <div class="form-group"><label for="reference_number" class=" form-control-label">Refrence Number</label>
                                    <input type="text" id="reference_number" name="reference_number" class="form-control" placeholder="Enter reference Number">
                                    @error('reference_number') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="switch form-control-label">Recurring</label>
                                    <div class="form-control"> <input type="checkbox"><span class="slider round">Yes</span>
                                        <input type="checkbox"><span class="slider round">No</span>
                                    </div>

                                </div>



                                <div class="form-group">
                                    <label for="recurring-cycle" class="form-control-label">Recurring Cycle</label>
                                    <input type="text" id="recurring-cycle" placeholder="Enter Month" class="form-control">
                                </div>

                                <div class="form-group"><label for="street" class="form-control-label">Products</label>
                                    <select name="product" id="product" class="form-control">
                                        <option value="">Choose Product</option>
                                        @foreach($product as $val)
                                        <option value="{{$val->id}}">{{$val->name}}</option>
                                        @endforeach
                                    </select>

                                </div>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Item </th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Units</th>
                                            <th scope="col">Discount</th>
                                            <th scope="col">Tax</th>
                                            <th scope="col">Actions</th>

                                        </tr>
                                    </thead>
                                    <tbody>


                                    </tbody>



                                </table>


                                <div class="form-group"><label for="phone" class=" form-control-label">Phone</label>
                                    <input type="text" id="phone" name="phone" placeholder="" class="form-control">
                                    @error('phone') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                                <div class="form-group"><label for="total" class=" form-control-label">Total</label>
                                    <input type="text" id="total" name="total" placeholder="" class="form-control">
                                    @error('total') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                                <div class="form-group"><label for="paid" class=" form-control-label">Paid</label>
                                    <input type="text" id="paid" name="paid" placeholder="" class="form-control">
                                    @error('paid') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                                <div class="form-group"><label for="payment_mode" class=" form-control-label">Payment Mode</label>
                                    <input type="text" id=" payment_mode" name=" payment_mode" placeholder="" class="form-control">
                                    @error('payment_mode') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                                <div class="form-group"><label for="balance" class=" form-control-label">Balance</label>
                                    <input type="text" id="balance" name="balance" placeholder="" class="form-control">
                                    @error('balance') <span class="text-danger">{{$message}}</span>@enderror
                                </div>


                                <div class="form-group"><label for="tax" class=" form-control-label">Tax</label>
                                    <select name="tax" id="tax" class="form-control">
                                        <option value="Select Tax">Select Tax</option>
                                        <option value="IVA-(21%)">IVA-(21%)</option>
                                        <option value="IRPF-(-15%)">IRPF-(-15%)</option>
                                        <option value="PDV-(20%)">PDV-(20%)</option>
                                        <option value="No Tax">No Tax</option>
                                    </select>
                                    @error('tax') <span class="text-danger">{{$message}}</span>@enderror
                                </div>
                                <div class="form-group"><label for="discount_type" class=" form-control-label">Discount Type</label>
                                    <select name="discount_type" id="discount_type" class="form-control">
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
    </div>


</div><!-- .animated -->

</div> <!-- .content -->

@endsection


@section('after-script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="jquery.js"></script>
<script>
    $(document).ready(function() {
    $('#product').on('change', function() {
        let productId = $(this).val();
        if (productId) {
            $.ajax({
                url: `/products/${productId}`,
                type: 'GET',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    console.log(data); // Check the structure of the response
                    if (data) {
                        let exists = false;
                        $('table tbody tr').each(function() {
                            if ($(this).find('td').eq(0).text() === data.item_type) {
                                exists = true;
                                return false;
                            }
                        });

                        if (!exists) {
                            let row = `
                            <tr>
                                <td>${data.item_type}</td>
                                <td>${data.quantity}</td>
                                <td>${data.units}</td>
                                <td>${data.discount_type}</td>
                                <td>${data.tax}</td>
                                <td>
                                    <a href="#" class="btn btn-success edit">Edit</a>
                                    <button type="button" class="btn btn-danger delete" data-id="${data.id}" data-url="/products/${data.id}">Delete</button>
                                </td>
                            </tr>
                            `;
                            $('table tbody').append(row);
                        } else {
                            Swal.fire('Info', 'This product is already added.', 'info');
                        }
                    }
                },
                error: function(error) {
                    console.error('Error fetching product data:', error);
                    Swal.fire('Error', 'Failed to fetch product data.', 'error');
                }
            });
        }
    });
    });
    
</script>

<script type="text/javascript">
    $('.delete').on('click', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        let url = $(this).data('url');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content') // Add CSRF token here
                    },
                    success: function(response) {
                        if (response.status == 'success') {
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        // alert('Error: ' + xhr.responseJSON.message);  // Show error message
                    }
                });
            }
        });



    });
</script>

@endsection