@extends('layouts.app')
@section('title', 'Digital Product')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Digital Product</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item" aria-current="page">Digital Product</li>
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
                                <th>Image</th>
                                <th>Name</th>
                                <th>Summary</th>
                                <th>Format</th>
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
@endsection
@section('modal')
<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="createForm" enctype="multipart/form-data" autocomplete="off">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Description *</label>
            <textarea id="createDescription" class="form-control" name="description"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Summary *</label>
            <textarea class="form-control" name="summary" rows="5" placeholder="Short summary of this product"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Image *</label>
            <input type="file" class="form-control" name="image" id="createImage" accept="image/*">
            <div class="invalid-feedback"></div>
            <div id="createImagePreview" class="mt-2"></div>
          </div>

          <div class="form-group">
            <label>Format *</label>
            <select class="form-control" name="format_id">
                <option value="">Select Format</option>
                @foreach($formats as $format)
                    <option value="{{ $format->id }}">{{ $format->extension }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Download URL *</label>
            <input type="text" class="form-control" name="download_url" placeholder="https://example.com/download">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>URL *</label>
            <input type="text" class="form-control" name="url" placeholder="https://example.com">
            <div class="invalid-feedback"></div>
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
      <form id="editForm" data-bs-id="" enctype="multipart/form-data" autocomplete="off">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Description *</label>
            <textarea id="editDescription" class="form-control" name="description"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Summary *</label>
            <textarea class="form-control" name="summary" rows="5" placeholder="Short summary of this product"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Image</label>
            <input type="file" class="form-control" name="image" id="editImage" accept="image/*">
            <div class="invalid-feedback"></div>
            <div id="editImagePreview" class="mt-2"></div>
            <input type="hidden" name="delete_image" id="deleteImageFlag" value="0">
          </div>

          <div class="form-group">
            <label>Format *</label>
            <select class="form-control" name="format_id">
                <option value="">Select Format</option>
                @foreach($formats as $format)
                    <option value="{{ $format->id }}">{{ $format->extension }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Download URL *</label>
            <input type="text" class="form-control" name="download_url" placeholder="https://example.com/download">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>URL *</label>
            <input type="text" class="form-control" name="url" placeholder="https://example.com">
            <div class="invalid-feedback"></div>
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
@push('script')
<script>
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
            scrollX: true,
            responsive: false,
            ajax: "{{ route('admin.digital-product.index') }}",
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
                { data: 'thumbnail', name: 'thumbnail', className: 'align-middle', orderable: false, searchable: false },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'summary', name: 'summary', className: 'align-middle' },
                { data: 'format', name: 'format.extension', className: 'align-middle' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });

        $('#createImage').on('change', function(e) {
            const file = e.target.files[0];
            const preview = $('#createImagePreview');
            
            preview.empty();
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.html(`<img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; object-fit: cover;">`);
                }
                reader.readAsDataURL(file);
            }
        });

        $('#editImage').on('change', function(e) {
            const file = e.target.files[0];
            const preview = $('#editImagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.html(`<img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; object-fit: cover;">`);
                }
                reader.readAsDataURL(file);
                $('#deleteImageFlag').val('0');
            }
        });
    });

    $('#createForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('').hide();

        const imageFile = $('#createImage')[0].files[0];
        if (!imageFile) {
            $.LoadingOverlay("hide");
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: 'Please upload an image.',
            });
            return false;
        }

        TinyMCEConfig.save('createDescription');

        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('admin.digital-product.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Digital product created successfully!'
                    });

                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    $('#createForm')[0].reset();
                    TinyMCEConfig.reset('createDescription');
                    $('#createImagePreview').empty();
                }

                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function (key, value) {
                        var input = $('#createForm [name="' + key + '"]');
                        var feedback = input.siblings('.invalid-feedback');
                        if (feedback.length === 0) {
                            feedback = input.parent().find('.invalid-feedback');
                        }
                        if (feedback.length === 0) {
                            feedback = input.closest('.form-group').find('.invalid-feedback');
                        }
                        feedback.text(value[0]).show();
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error!',
                        text: 'Please check the form and try again.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.error || 'An error occurred. Please try again.',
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
        
        const id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.digital-product.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="summary"]').val(data.summary);
                $('#editForm [name="format_id"]').val(data.format_id);
                $('#editForm [name="download_url"]').val(data.download_url);
                $('#editForm [name="url"]').val(data.url);
                
                TinyMCEConfig.setContent('editDescription', data.description);

                $('#editImage').val('');
                $('#editImagePreview').empty();
                $('#deleteImageFlag').val('0');

                if (data.image_data) {
                    $('#editImagePreview').html(`<img src="${data.image_data.url}" alt="${data.image_data.name}" style="max-width: 200px; max-height: 200px; object-fit: cover;">`);
                }

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay("hide");
            },
            error: function() {
                $.LoadingOverlay("hide");
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load digital product data.',
                });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('').hide();

        TinyMCEConfig.save('editDescription');

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        $.ajax({
            url: "{{ route('admin.digital-product.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Digital product updated successfully!'
                    });

                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                }

                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function (key, value) {
                        var input = $('#editForm [name="' + key + '"]');
                        var feedback = input.siblings('.invalid-feedback');
                        if (feedback.length === 0) {
                            feedback = input.parent().find('.invalid-feedback');
                        }
                        if (feedback.length === 0) {
                            feedback = input.closest('.form-group').find('.invalid-feedback');
                        }
                        feedback.text(value[0]).show();
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error!',
                        text: 'Please check the form and try again.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.error || 'An error occurred. Please try again.',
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
        var deleteUrl = "{{ route('admin.digital-product.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to delete \"" + name + "\"? This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.LoadingOverlay("show");
                
                $.ajax({
                    url: deleteUrl,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        $.LoadingOverlay("hide");
                        
                        if (response.success) {
                            Swal.fire(
                                'Success!',
                                'Digital product deleted successfully.',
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
                        $.LoadingOverlay("hide");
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

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm')
        form.reset()
        form.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = ''
            el.style.display = 'none'
        })
        TinyMCEConfig.reset('createDescription');
        $('#createImagePreview').empty();
    })

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = ''
            el.style.display = 'none'
        })
        TinyMCEConfig.reset('editDescription');
        $('#editImagePreview').empty();
        $('#deleteImageFlag').val('0');
    })
</script>
@endpush