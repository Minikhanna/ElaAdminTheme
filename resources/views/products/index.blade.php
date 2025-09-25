@extends('layouts.main')

@section('content')
 <div class="content">
            <div class="animated fadeIn">
                <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"style="display: flex; justify-content: space-between; align-items: center;">
                        <strong class="card-title">Product List</strong>
                        <a href="{{route('products.create')}}" class="btn btn-info">Add New</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
								<tr>
								<th scope="col">Item Type</th>
								<th scope="col">Name</th>
								<th scope="col">Description</th>
								<th scope="col">Selling Price</th>
                                <th scope="col">Purchase Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Units </th>
                                <th scope="col">Discount type</th>
                                <th scope="col">Tax</th>
                                <th scope="col">Alert Quantity</th>
                                <th scope="col">Product Image</th>
								<th scope="col">Category</th>
								<th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $key=>$product)
								<tr>
                                    <td>{{ $product->item_type }}</td>
									<td>{{ $product->name }}</td>
									<td>{{ $product->description }}</td>
									<td>{{ $product->selling_price }}</td>
                                    <td>{{ $product->purchase_price }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->unit->unit_name}}</td>
                                    <td>{{ $product->discount_type }}</td>
                                    <td>{{ $product->tax }}</td>
                                   <td>{{ $product->alert_quantity }}</td>
                                    <td>
                                        <img src="{{asset('images/'.$product->product_image)}}"alt="product"width="">
                                     </td> 
									<td>{{ $product->category->name }}</td>
									<td>
									

										<a href="{{ route('products.edit',$product->id ) }}" class="btn btn-success">Edit</a>
										<a href="{{route('products.show',$product->id )}}" class="btn btn-info">Show</a>
										
										<button type ="submit"class="btn btn-danger delete" data-url="{{ route('products.destroy', $product->id) }}"
										data-id="{{$product->id}}">Delete</button> 
								
									</td>

								</tr>
								@endforeach
                                
                            </tbody>
                        </table>
						<div class="d-flex justify-content-center mt-4">
						{{ $products->links('pagination::bootstrap-4') }}  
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
						if(response.status == 'success'){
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