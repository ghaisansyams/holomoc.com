@extends('layouts.app')
@section('title', 'Product')
@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Product</h3>
                <p class="text-subtitle text-muted"></p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Product</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-content">
                <div class="card-header">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fas fa-plus"></i> Create</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTable" class="table table-lg">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Category</th>
                                    <th>Name</th>
                                    <th>Product Summary</th>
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

<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-lg">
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
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Description *</label>
            <textarea id="createDescription" class="form-control" name="description"></textarea>
          </div>
          <div class="form-group">
            <label>Product Summary *</label>
            <textarea class="form-control" name="product_summary" rows="5" placeholder="Short summary of this product"></textarea>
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

<div class="modal fade" id="editModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-lg">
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
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Description *</label>
            <textarea id="editDescription" class="form-control" name="description"></textarea>
          </div>
          <div class="form-group">
            <label>Product Summary *</label>
            <textarea class="form-control" name="product_summary" rows="5" placeholder="Short summary of this product"></textarea>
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
<script>
    Dropzone.autoDiscover = false;
    var createDropzone;
    var editDropzone;

    $(document).ready(function () {
        TinyMCEConfig.init('#createDescription', 'default');
        TinyMCEConfig.init('#editDescription', 'default');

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
                { data: 'product_summary', name: 'product_summary', className: 'align-middle', },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });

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
                    if (file.imageId) {
                        if (!window.deletedImageIds) {
                            window.deletedImageIds = [];
                        }
                        window.deletedImageIds.push(file.imageId);
                    }
                });
            }
        });
    });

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

        TinyMCEConfig.save('createDescription');

        $.LoadingOverlay("show");

        var formData = new FormData(this);
        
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
                    TinyMCEConfig.reset('createDescription');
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

    $(document).on('click', '.edit', function () {
        $.LoadingOverlay("show");
        
        window.deletedImageIds = [];
        
        const id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.product.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="category_id"]').val(data.category_id).trigger('change');
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="product_summary"]').val(data.product_summary);
                
                TinyMCEConfig.setContent('editDescription', data.description);

                editDropzone.removeAllFiles();

                if (data.images_data && data.images_data.length > 0) {
                    data.images_data.forEach(function(image) {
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

    $('#editForm').on('submit', function (e) {
        e.preventDefault();

        var allFiles = editDropzone.files;
        var deletedIds = window.deletedImageIds || [];
        
        var remainingExistingImages = allFiles.filter(file => {
            return file.imageId && !deletedIds.includes(file.imageId);
        });
        
        var newImages = allFiles.filter(file => !file.imageId);
        
        var totalImages = remainingExistingImages.length + newImages.length;
        
        if (totalImages < 1) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Product must have at least one image.',
            });
            return false;
        }

        TinyMCEConfig.save('editDescription');
        
        $.LoadingOverlay("show");

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        var files = editDropzone.getAcceptedFiles();
        for (var i = 0; i < files.length; i++) {
            if (!files[i].imageId) {
                formData.append('images[]', files[i]);
            }
        }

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

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var deleteUrl = "{{ route('admin.product.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to delete \"" + name + "\"? This action cannot be undone.",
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

    document.getElementById('createModal').addEventListener('hide.bs.modal', function () {
        TinyMCEConfig.closeAllPopups();
    })
    
    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
        TinyMCEConfig.reset('createDescription');
        createDropzone.removeAllFiles();
    })

    document.getElementById('editModal').addEventListener('hide.bs.modal', function () {
        TinyMCEConfig.closeAllPopups();
    })
    
    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
        TinyMCEConfig.reset('editDescription');
        editDropzone.removeAllFiles();
    })
</script>
@endpush