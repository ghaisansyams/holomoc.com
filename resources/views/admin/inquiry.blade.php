@extends('layouts.app')
@section('title', 'Inquiry')
@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Inquiry</h3>
                <p class="text-subtitle text-muted"></p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Inquiry</li>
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
                                    <th>Product</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Is Read</th>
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
            <label>Product *</label>
            <select class="form-select" name="prouct_id">
              <option value="" selected disabled>Select</option>
              @foreach ($products as $product)
                <option value="{{ $product->id }}">{{ $product->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Email *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Phone *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Message *</label>
            <textarea class="form-control" name="message" rows="5"></textarea>
          </div>
          <div class="form-group">
            <label>Icon</label>
            <select class="form-control" name="is_read">
              <option value="" selected disabled>Select</option>
              <option value="" selected disabled>Select</option>
            </select>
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
            ajax: "{{ route('admin.inquiry.index') }}",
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
                { data: 'product', name: 'product', className: 'align-middle', },
                { data: 'name', name: 'name', className: 'align-middle', },
                { data: 'email', name: 'email', className: 'align-middle', },
                { data: 'phone', name: 'phone', className: 'align-middle', },
                { data: 'isRead', name: 'isRead', className: 'align-middle', },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    $(document).on('click', '.show', function () {
      $.LoadingOverlay("show");
      
      const id = $(this).data('id');
      $.ajax({
        url: "{{ route('admin.inquiry.show', ':id') }}".replace(':id', id),
        method: 'GET',
        success: function (data) {
        $('#showForm [name="product_id"]').val(data.product_id).trigger('change');
          $('#showForm [name="name"]').val(data.name);
          $('#showForm [name="email"]').val(data.email);
          $('#showForm [name="phone"]').val(data.phone);
          $('#showForm [name="message"]').val(data.message).trigger('change');

          $('#showForm').attr('data-bs-id', id);
          $('#showModal').modal('show');
          $.LoadingOverlay("hide");
        }
      });
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var deleteUrl = "{{ route('admin.inquiry.destroy', ':id') }}".replace(':id', id);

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

    document.getElementById('showModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('showForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))
    })
  </script>
@endpush