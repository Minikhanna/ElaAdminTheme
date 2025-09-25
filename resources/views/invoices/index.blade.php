@extends('layouts.main')

@section('content')

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <strong class="card-title">Invoice List</strong>
                        <a href="{{route('invoices.create')}}" class="btn btn-info" id="btn">Add New</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>

                                    <th scope="col">Created On</th>
                                    <th scope="col">Invoice To</th>
                                    <th scope="col">Invoice Number</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Invoice Date</th>
                                    <th scope="col">Due Date</th>
                                    <th scope="col">Reference number </th>
                                    <th scope="col">Product</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid</th>
                                    <th scope="col">Payment Mode</th>
                                    <th scope="col">Balance</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoices as $invoice)
                                <tr>
                                    <td>{{ $invoice->created_at->format('d M Y') }}</td>
                                    <td>{{ $invoice->invoice_to }}</td>
                                    <td>{{ $invoice->invoice_number }}</td>
                                    <td>{{ $invoice->customer}}</td>
                                    <td>{{ $invoice->invoice_date }}</td>
                                    <td>{{ $invoice->due_date  }} </td>
                                    <td>{{ $invoice->reference_number }}</td>
                                    <td>{{ $invoice->product }}</td>
                                    <td>{{ $invoice->phone }}</td>
                                    <td>${{number_format($invoice->total, 2) }}</td>
                                    <td>${{number_format($invoice->paid, 2) }}</td>
                                    <td>{{ $invoice->payment_mode }}</td>
                                    <td>${{number_format($invoice->balance, 2) }}</td>

                                    <td>
                                        <span class="badge badge-{{ strtolower(str_replace(' ', '-', $invoice->status)) }}">
                                            {{ $invoice->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{route('invoices.edit',$invoice->id) }}" class="fa fa-edit"></a>
                                        <a href="{{route('invoices.show',$invoice->id)}}" class="fa fa-eye"></a>
                                        <button type="submit" class="fa fa-trash-o" data-url="{{ route('invoices.destroy', $invoice->id) }}"
                                            data-id="{{$invoice->id}}"></button>
                                    </td>
                                </tr>

                                @endforeach

                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $invoices->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            </div>



        </div>
    </div><!-- .animated -->
</div><!-- .content -->
@endsection

@section('after-script')
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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