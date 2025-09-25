@extends('layouts.main')

@section('content')
 <div class="content">
            <div class="animated fadeIn">
                <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"style="display: flex; justify-content: space-between; align-items: center;">
                        <strong class="card-title">Category List</strong>
                        <a href="{{route('category.create')}}" class="btn btn-info">Add New</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
								<tr>
								 <th scope="col">Name</th>
								 <th scope="col">Description</th>
								 <th scope="col">Status</th>
								 <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
								<tr>
									<td>{{$category->name}}</td>
									<td>{{$category->description}}</td>
									<td>{{$category->status==1 ? 'Visible':'Hidden'}}</td>
								  
								 <td>
								<a href="{{route('category.show',$category->id)}}" class="btn btn-info">Show</a>  
								<a href="{{route('category.edit',$category->id)}}" class="btn btn-success">Edit</a>  

								
								<button type ="submit"class="btn btn-danger delete" data-url="{{ route('category.destroy', $category->id) }}"
								data-id="{{$category->id}}">Delete</button> 
								</td>
								@endforeach
                                
                            </tbody>
                        </table>
						<div class="d-flex justify-content-center mt-4">
						{{ $categories->links('pagination::bootstrap-4') }}  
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