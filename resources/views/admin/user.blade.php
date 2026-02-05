@extends('layouts.admin')
@section('title', 'User')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>User</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">user</li>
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
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Status Verification</th>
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
            <label>Profile Image</label>
            <input type="file" 
                   class="form-control" 
                   name="profile_image" 
                   id="createProfileImage"
                   accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP. Max: 2MB. Optional.</small>
            <div class="invalid-feedback"></div>
            
            <div id="createImagePreviewContainer" class="mt-2" style="display: none;">
                <img id="createImagePreview" src="" alt="Preview" style="max-width: 200px; max-height: 200px;">
                <div class="mt-1">
                    <a href="#" id="removeCreateImagePreview" class="text-decoration-underline">Delete</a>
                </div>
            </div>
          </div>

          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name" placeholder="John Doe">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Phone Number *</label>
            <input type="text" class="form-control number" name="phone_number" placeholder="08xxxxxxxxxx">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Email *</label>
            <input type="email" class="form-control" name="email" placeholder="johndoe@example.com">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Password *</label>
            <div class="password-wrapper" style="position: relative;">
              <input type="password" class="form-control password-input" name="password" placeholder="Include uppercase, number, and symbol.">
              <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Password Confirmation *</label>
            <div class="password-wrapper" style="position: relative;">
              <input type="password" class="form-control password-input" name="password_confirmation" placeholder="Please enter the same password again">
              <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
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
            <label>Profile Image</label>
            <input type="file" 
                   class="form-control" 
                   name="profile_image" 
                   id="editProfileImage"
                   accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
            <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP. Max: 2MB. Leave empty to keep current profile image.</small>
            <div class="invalid-feedback"></div>
            
            <div id="editCurrentImageContainer" class="mt-2" style="display: none;">
                <div class="text-muted">Current Image:</div>
                <img id="editCurrentImage" src="" alt="Current Profile" style="max-width: 100px; max-height: 100px;">
            </div>
            
            <div id="editImagePreviewContainer" class="mt-2" style="display: none;">
                <div class="text-muted">New Image Preview:</div>
                <img id="editImagePreview" src="" alt="Preview" style="max-width: 200px; max-height: 200px;">
                <div class="mt-1">
                    <a href="#" id="removeEditImagePreview" class="text-decoration-underline">Delete</a>
                </div>
            </div>
          </div>

          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name" placeholder="John Doe">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Phone Number *</label>
            <input type="text" class="form-control number" name="phone_number" placeholder="08xxxxxxxxxx">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Email *</label>
            <input type="email" class="form-control" name="email" placeholder="johndoe@example.com">
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Password</label>
            <div class="password-wrapper" style="position: relative;">
              <input type="password" class="form-control password-input" name="password" placeholder="Include uppercase, number, and symbol.">
              <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
            <div class="small">Leave blank to keep current password</div>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Password Confirmation</label>
            <div class="password-wrapper" style="position: relative;">
              <input type="password" class="form-control password-input" name="password_confirmation" placeholder="Please enter the same password again">
              <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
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
            ajax: "{{ route('admin.user.index') }}",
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
                { data: 'profile', name: 'profile', className: 'align-middle text-center', orderable: false, searchable: false },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'email', name: 'email', className: 'align-middle' },
                { data: 'phone_number', name: 'phone_number', className: 'align-middle' },
                { data: 'status_verification', name: 'status_verification', className: 'align-middle', orderable: false, searchable: false },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    document.querySelectorAll('.toggle-password').forEach(button => {
      button.addEventListener('click', function () {
        const input = this.closest('.password-wrapper').querySelector('.password-input');
        const icon = this.querySelector('i');

        const type = input.type === 'password' ? 'text' : 'password';
        input.type = type;

        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
      });
    });

    $('#createProfileImage').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#createImagePreview').attr('src', e.target.result);
                $('#createImagePreviewContainer').show();
            }
            reader.readAsDataURL(file);
        }
    });

    $('#removeCreateImagePreview').on('click', function(e) {
        e.preventDefault();
        $('#createProfileImage').val('');
        $('#createImagePreviewContainer').hide();
        $('#createImagePreview').attr('src', '');
    });

    $('#editProfileImage').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#editImagePreview').attr('src', e.target.result);
                $('#editImagePreviewContainer').show();
            }
            reader.readAsDataURL(file);
        }
    });

    $('#removeEditImagePreview').on('click', function(e) {
        e.preventDefault();
        $('#editProfileImage').val('');
        $('#editImagePreviewContainer').hide();
        $('#editImagePreview').attr('src', '');
    });

    $('#createForm').on('submit', function (e) {
      e.preventDefault();
      $.LoadingOverlay("show");

      $(this).find('.invalid-feedback').text('');

      var formData = new FormData(this);

      $.ajax({
          url: "{{ route('admin.user.store') }}",
          method: "POST",
          data: formData,
          contentType: false,
          processData: false,
          success: function (response) {
              if (response.success) {
                  Swal.fire({
                      icon: 'success',
                      title: 'Success!',
                      text: response.message || 'User created successfully!'
                  });

                  $('#createModal').modal('hide');
                  $('#dataTable').DataTable().ajax.reload();
                  $('#createForm')[0].reset();
                  $('#createImagePreviewContainer').hide();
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
                        feedback = input.parent().siblings('.invalid-feedback');
                    }
                    feedback.text(value[0]).css('display', 'block');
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
                    text: 'An error occurred. Please try again.',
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
        url: "{{ route('admin.user.show', ':id') }}".replace(':id', id),
        method: 'GET',
        success: function (data) {
          $('#editForm [name="name"]').val(data.name);
          $('#editForm [name="phone_number"]').val(data.phone_number);
          $('#editForm [name="email"]').val(data.email);
          
          $('#editForm [name="password"]').val('');
          $('#editForm [name="password_confirmation"]').val('');

          if (data.profile_image) {
            $('#editCurrentImage').attr('src', '{{ asset("storage") }}/' + data.profile_image);
            $('#editCurrentImageContainer').show();
          } else {
            $('#editCurrentImageContainer').hide();
          }

          $('#editImagePreviewContainer').hide();
          $('#editProfileImage').val('');

          $('#editForm').attr('data-bs-id', id);
          $('#editModal').modal('show');
          $.LoadingOverlay("hide");
        },
        error: function() {
          $.LoadingOverlay("hide");
          Swal.fire({
              icon: 'error',
              title: 'Error!',
              text: 'Failed to load user data.',
          });
        }
      });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('');

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        $.ajax({
            url: "{{ route('admin.user.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'User updated successfully!'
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
                            feedback = input.parent().siblings('.invalid-feedback');
                        }
                        feedback.text(value[0]).css('display', 'block');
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
                        text: 'An error occurred. Please try again.',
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
        var deleteUrl = "{{ route('admin.user.destroy', ':id') }}".replace(':id', id);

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
                                response.message || 'User deleted successfully.',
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

    $(document).on('click', '.verify', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var verifyUrl = "{{ route('admin.user.verify', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Verify?',
            text: "Are you sure you want to verify \"" + name + "\"?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Verify!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#28a745'
        }).then((result) => {
            if (result.isConfirmed) {
                $.LoadingOverlay("show");
                
                $.ajax({
                    url: verifyUrl,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        $.LoadingOverlay("hide");
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Verified successfully.'
                            });
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'An error occurred. Please try again.'
                            });
                        }
                    },
                    error: function (xhr) {
                        $.LoadingOverlay("hide");
                        
                        var message = 'An error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: message
                        });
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
        $('#createImagePreviewContainer').hide();
    })

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = ''
            el.style.display = 'none'
        })
        $('#editCurrentImageContainer').hide();
        $('#editImagePreviewContainer').hide();
    })
  </script>
@endpush