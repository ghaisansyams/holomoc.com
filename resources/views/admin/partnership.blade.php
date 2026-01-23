@extends('layouts.app')
@section('title', 'Partnership')
@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Partnership</h3>
                <p class="text-subtitle text-muted"></p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Partnership</li>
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
                                    <th>Logo</th>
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

<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Create</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="createForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label>Logo *</label>
            <input type="file" class="form-control" name="logo" id="createLogo" accept="image/*">
            <div id="createLogoPreview" class="mt-2" style="display: none;">
              <img src="" alt="" style="max-width: 200px; max-height: 150px; object-fit: contain; padding: 5px; border-radius: 5px;">
            </div>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Link</label>
            <input type="text" class="form-control" name="link" placeholder="https://example.com">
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
      <form id="editForm" data-bs-id="" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="form-group">
            <label>Logo</label>
            <input type="file" class="form-control" name="logo" id="editLogo" accept="image/*">
            <small class="text-muted">Leave empty if you don't want to change the logo</small>
            <div id="editLogoPreview" class="mt-2">
              <img src="" alt="" style="max-width: 200px; max-height: 150px; object-fit: contain; padding: 5px; border-radius: 5px;">
            </div>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Link</label>
            <input type="text" class="form-control" name="link" placeholder="https://example.com">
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
            ajax: "{{ route('admin.partnership.index') }}",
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
                { data: 'logo', name: 'logo', className: 'align-middle', orderable: false, searchable: false },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    $('#createLogo').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#createLogoPreview').show();
                $('#createLogoPreview img').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        } else {
            $('#createLogoPreview').hide();
            $('#createLogoPreview img').attr('src', '');
        }
    });

    $('#editLogo').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#editLogoPreview img').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    $('#createForm').on('submit', function (e) {
      e.preventDefault();
      $.LoadingOverlay("show");

      var formData = new FormData(this);

      $.ajax({
          url: "{{ route('admin.partnership.store') }}",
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
                  $('#createLogoPreview').hide();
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
      
      const id = $(this).data('id');
      $.ajax({
        url: "{{ route('admin.partnership.show', ':id') }}".replace(':id', id),
        method: 'GET',
        success: function (data) {
          $('#editForm [name="name"]').val(data.name);
          $('#editForm [name="link"]').val(data.link);
          
          if (data.logo_url) {
            $('#editLogoPreview img').attr('src', data.logo_url);
          }

          $('#editForm').attr('data-bs-id', id);
          $('#editModal').modal('show');
          $.LoadingOverlay("hide");
        }
      });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        $.ajax({
            url: "{{ route('admin.partnership.update', ':id') }}".replace(':id', id),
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
        var deleteUrl = "{{ route('admin.partnership.destroy', ':id') }}".replace(':id', id);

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

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
        $('#createLogoPreview').hide()
        $('#createLogoPreview img').attr('src', '')
    })

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
        $('#editLogoPreview img').attr('src', '')
    })
  </script>
@endpush