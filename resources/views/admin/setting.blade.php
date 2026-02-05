@extends('layouts.admin')
@section('title', 'Setting')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Setting</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">setting</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
      <div class="card-content">
            <div class="card-header">
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTable" class="table table-lg">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Address</th>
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
            <label>Email *</label>
            <input type="email" class="form-control" name="email">
          </div>
          <div class="form-group">
            <label>Phone Number *</label>
            <input type="text" class="form-control number" name="phone_number">
          </div>
          <div class="form-group">
            <label>Address *</label>
            <textarea class="form-control" name="address" rows="5"></textarea>
          </div>
          <div class="form-group">
            <label>Title *</label>
            <input type="text" class="form-control" name="title">
          </div>
          <div class="form-group">
            <label>Subtitle *</label>
            <textarea class="form-control" name="subtitle" rows="5"></textarea>
          </div>
          <div class="form-group">
            <label>Background Image *</label>
            <input type="file" class="form-control" name="background_image" accept="image/*">
            <div id="backgroundImagePreview"></div>
          </div>
          <div class="form-group">
            <label>Brochure (PDF) *</label>
            <input type="file" class="form-control" name="brochure" accept="application/pdf">
            <div id="brochurePreview"></div>
          </div>
          <div class="form-group">
            <label>Description *</label>
            <textarea class="form-control" name="description" rows="5"></textarea>
          </div>
          <div class="form-group">
            <label>Description Image *</label>
            <input type="file" class="form-control" name="description_image" accept="image/*">
            <div id="descriptionImagePreview"></div>
          </div>
          <div class="form-group">
            <label>Description Summary *</label>
            <textarea class="form-control" name="description_summary" rows="5"></textarea>
          </div>
          <div class="form-group">
            <label>Bank *</label>
            <input type="text" class="form-control" name="bank">
          </div>
          <div class="form-group">
            <label>Account Name *</label>
            <input type="text" class="form-control" name="account_name">
          </div>
          <div class="form-group">
            <label>Account Number *</label>
            <input type="text" class="form-control number" name="account_number">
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
            ajax: "{{ route('admin.setting.index') }}",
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
                { data: 'email', name: 'email', className: 'align-middle', },
                { data: 'phone_number', name: 'phone_number', className: 'align-middle', },
                { data: 'address', name: 'address', className: 'align-middle', },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    $('#createForm').on('submit', function (e) {
      e.preventDefault();
      $.LoadingOverlay("show");

      var formData = new FormData(this);

      $.ajax({
          url: "{{ route('admin.setting.store') }}",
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

    $('#editForm input[name="background_image"]').on('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          $('#backgroundImagePreview').html('<img src="' + e.target.result + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
        }
        reader.readAsDataURL(file);
      }
    });

    $('#editForm input[name="description_image"]').on('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          $('#descriptionImagePreview').html('<img src="' + e.target.result + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
        }
        reader.readAsDataURL(file);
      }
    });

    $('#editForm input[name="brochure"]').on('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        $('#brochurePreview').html('<div style="margin-top: 10px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;"><i class="bi bi-file-pdf-fill text-danger"></i> <strong>' + file.name + '</strong> (' + (file.size / 1024).toFixed(2) + ' KB)</div>');
      }
    });

    $(document).on('click', '.edit', function () {
      $.LoadingOverlay("show");
      
      const id = $(this).data('id');
      $.ajax({
        url: "{{ route('admin.setting.show', ':id') }}".replace(':id', id),
        method: 'GET',
        success: function (data) {
          $('#editForm [name="email"]').val(data.email);
          $('#editForm [name="phone_number"]').val(data.phone_number);
          $('#editForm [name="address"]').val(data.address);
          $('#editForm [name="title"]').val(data.title);
          $('#editForm [name="subtitle"]').val(data.subtitle);
          $('#editForm [name="description"]').val(data.description);
          $('#editForm [name="description_summary"]').val(data.description_summary);
          $('#editForm [name="bank"]').val(data.bank);
          $('#editForm [name="account_name"]').val(data.account_name);
          $('#editForm [name="account_number"]').val(data.account_number);

          if (data.background_image) {
            $('#backgroundImagePreview').html('<img src="/storage/' + data.background_image + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
          } else {
            $('#backgroundImagePreview').html('');
          }

          if (data.description_image) {
            $('#descriptionImagePreview').html('<img src="/storage/' + data.description_image + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
          } else {
            $('#descriptionImagePreview').html('');
          }

          if (data.brochure) {
            const fileName = data.brochure.split('/').pop();
            $('#brochurePreview').html('<div style="margin-top: 10px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;"><i class="bi bi-file-pdf-fill text-danger"></i> <strong>' + fileName + '</strong></div>');
          } else {
            $('#brochurePreview').html('');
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
            url: "{{ route('admin.setting.update', ':id') }}".replace(':id', id),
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

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
    })
  </script>
@endpush