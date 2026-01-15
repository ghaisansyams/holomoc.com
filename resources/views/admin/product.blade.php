@extends('layouts.app')
@section('title', 'Product')
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
<style>
	.dropzone .dz-image {
			width: 100%;
			height: 100%;
			border-radius: 8px;
			overflow: hidden;
	}

	.dropzone .dz-image img {
			width: 100%;
			height: 100%;
			object-fit: cover !important;
	}
	</style>
@endpush

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Product</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Product</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fas fa-plus"></i> Create</button>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTable" class="table table-lg">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Category</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="createForm">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label>Category *</label>
            <select class="form-control" name="category_id">
              <option value="" selected disabled>Select</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name" placeholder="Name">
          </div>
          <div class="form-group">
            <label>Description *</label>
            <textarea class="form-control" name="description"></textarea>
          </div>
          <div class="form-group">
            <label>Image *</label>
            <div id="createDropzone" class="dropzone"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="editForm" data-bs-id="">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="form-group">
            <label>Category *</label>
            <select class="form-control" name="category_id">
              <option value="" selected disabled>Select</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name" placeholder="Name">
          </div>
          <div class="form-group">
            <label>Description *</label>
            <textarea class="form-control" name="description"></textarea>
          </div>
          <div class="form-group">
            <label>Image</label>
            <div id="editDropzone" class="dropzone"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<script>
    // Disable Dropzone auto discover
    Dropzone.autoDiscover = false;

    var createDropzone;
    var editDropzone;

    $(document).ready(function () {
        // Initialize DataTable
        $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            paging: true,
            searching: true,
            lengthChange: true,
            ordering: true,
            info: true,
            autoWidth: true,
            ajax: "{{ route('admin.product.index') }}",
            columns: [
                {
                  data: null,
                  orderable: false,
                  searchable: false,
                  className: 'align-middle text-center',
                  render: function (data, type, row, meta) {
                    return meta.row + 1;
                  }
                },
                { data: 'category', name: 'category', className: 'align-middle', },
                { data: 'name', name: 'name', className: 'align-middle', },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });

        // Initialize Create Dropzone
        createDropzone = new Dropzone("#createDropzone", {
            url: "#",
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            maxFiles: 10,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            dictDefaultMessage: "Drop files here or click to upload",
        });

        // Initialize Edit Dropzone
        editDropzone = new Dropzone("#editDropzone", {
            url: "#",
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            maxFiles: 10,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            dictDefaultMessage: "Drop files here or click to upload",
            init: function() {
                this.on("removedfile", function(file) {
                    // If file has imageId, it's an existing image that needs to be deleted
                    if (file.imageId) {
                        // Store deleted image IDs to send to server
                        if (!window.deletedImageIds) {
                            window.deletedImageIds = [];
                        }
                        window.deletedImageIds.push(file.imageId);
                    }
                });
            }
        });
    });

    // Create Form Submit
    $('#createForm').on('submit', function (e) {
        e.preventDefault();

				var files = createDropzone.getAcceptedFiles();
				if (files.length === 0) {
						Swal.fire({
								icon: 'error',
								title: 'Error!',
								text: 'Please upload at least one image.',
						});
						return false;
				}

        $.LoadingOverlay("show");

        var formData = new FormData(this);
        
        // Add Dropzone files to formData
        var files = createDropzone.getAcceptedFiles();
        for (var i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }

        $.ajax({
            url: "{{ route('admin.product.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                    });

                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    $('#createForm')[0].reset();
                    createDropzone.removeAllFiles();
                }

                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '';
                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMessage,
                    });
                }
            }
        });

        setTimeout(function () {
            $.LoadingOverlay("hide");
        }, 10000);
    });

    // Edit Button Click
    $(document).on('click', '.edit', function () {
        $.LoadingOverlay("show");
        
        // Reset deleted images array
        window.deletedImageIds = [];
        
        const id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.product.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="category_id"]').val(data.category_id).trigger('change');
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="description"]').val(data.description);

                // Clear existing files in edit dropzone
                editDropzone.removeAllFiles();

                // Add existing images to dropzone
                if (data.images_data && data.images_data.length > 0) {
                    data.images_data.forEach(function(image) {
                        // Fetch image as blob to show full preview
                        fetch(image.url)
                            .then(res => res.blob())
                            .then(blob => {
                                var file = new File([blob], image.name, { type: blob.type });
                                file.imageId = image.id;
                                file.accepted = true;
                                
                                editDropzone.emit("addedfile", file);
                                editDropzone.emit("thumbnail", file, image.url);
                                editDropzone.emit("complete", file);
                                
                                editDropzone.files.push(file);
                            })
                            .catch(err => {
                                console.error('Error loading image:', err);
                                // Fallback to mock file if fetch fails
                                var mockFile = { 
                                    name: image.name, 
                                    size: image.size,
                                    accepted: true,
                                    imageId: image.id
                                };
                                
                                editDropzone.emit("addedfile", mockFile);
                                editDropzone.emit("thumbnail", mockFile, image.url);
                                editDropzone.emit("complete", mockFile);
                                editDropzone.files.push(mockFile);
                            });
                    });
                }

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay("hide");
            }
        });
    });

    // Edit Form Submit
    $('#editForm').on('submit', function (e) {
        e.preventDefault();

				// Hitung total gambar dengan benar
				var allFiles = editDropzone.files;
				var deletedIds = window.deletedImageIds || [];
				
				// Gambar existing yang TIDAK dihapus
				var remainingExistingImages = allFiles.filter(file => {
						return file.imageId && !deletedIds.includes(file.imageId);
				});
				
				// Gambar baru yang di-upload
				var newImages = allFiles.filter(file => !file.imageId);
				
				var totalImages = remainingExistingImages.length + newImages.length;
				
				// Validasi minimal 1 gambar
				if (totalImages < 1) {
						Swal.fire({
								icon: 'error',
								title: 'Error!',
								text: 'Product must have at least one image.',
						});
						return false;
				}
				
        $.LoadingOverlay("show");

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        // Add only NEW Dropzone files to formData (exclude existing images)
        var files = editDropzone.getAcceptedFiles();
        for (var i = 0; i < files.length; i++) {
            // Only add files that don't have imageId (meaning they're new uploads)
            if (!files[i].imageId) {
                formData.append('images[]', files[i]);
            }
        }

        // Add deleted image IDs to formData
        if (window.deletedImageIds && window.deletedImageIds.length > 0) {
            window.deletedImageIds.forEach(function(imageId) {
                formData.append('deleted_images[]', imageId);
            });
        }

        $.ajax({
            url: "{{ route('admin.product.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                    });

                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    
                    // Reset deleted images array
                    window.deletedImageIds = [];
                }

                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '';
                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMessage,
                    });
                }
            }
        });

        setTimeout(function () {
            $.LoadingOverlay("hide");
        }, 10000);
    });

    // Delete Button Click
    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var deleteUrl = "{{ route('admin.product.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to delete the data with id " + id + "? This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire(
                                'Success!',
                                'Data deleted successfully.',
                                'success'
                            );
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire(
                                'Error!',
                                'An error occurred. Please try again.',
                                'error'
                            );
                        }
                    },
                    error: function (error) {
                        console.log(error)
                        Swal.fire(
                            'Error!',
                            'An error occurred. Please try again.',
                            'error'
                        );
                    }
                });
            }
        });
    });

    // Reset Create Modal
    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
        createDropzone.removeAllFiles();
    })

    // Reset Edit Modal
    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
        editDropzone.removeAllFiles();
    })
</script>
@endpush