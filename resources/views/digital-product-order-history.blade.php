@extends('layouts.user')
@section('title', 'Digital Product Order History')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
  <div class="page-title">
      <div class="row mb-3">
          <div class="col-12 col-md-6 order-md-1 order-last">
              <h3>Digital Product Order History</h3>
          </div>
          <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
              <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">history</li>
                    <li class="breadcrumb-item">digital-product-order</li>
                </ol>
              </nav>
          </div>
      </div>
  </div>
  <section class="section">
      <div class="card">
          <div class="card-content">
              <div class="card-header"></div>
              <div class="card-body">
                  <div class="table-responsive">
                      <table id="dataTable" class="table table-lg">
                          <thead>
                              <tr>
                                  <th>No.</th>
                                  <th>Order Number</th>
                                  <th>Digital Product</th>
                                  <th>Price</th>
                                  <th>Order Status</th>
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
@endsection
@push('script')
<script>
$(document).ready(function () {
    $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        ajax: "{{ route('digital-product-order-history') }}",
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'align-middle text-center',
                render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
            },
            { data: 'order_number', name: 'order_number', className: 'align-middle' },
            { data: 'digital_product', name: 'digital_product', className: 'align-middle' },
            { data: 'price', name: 'price', className: 'align-middle' },
            { data: 'order_status', name: 'order_status', className: 'align-middle' },
            { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false },
        ]
    });
});

$(document).on('click', '.delete', function () {
    const id   = $(this).data('id');
    const orderNumber = $(this).data('order-number');
    const url  = "{{ route('digital-product-order-destroy', ':id') }}".replace(':id', id);

    Swal.fire({
        title: 'Are you sure?',
        text: 'Are you sure you want to delete "' + orderNumber + '"? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Delete!',
        cancelButtonText: 'Cancel'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: url,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' }
            })
            .done(() => {
                Swal.fire('Success!', 'Data deleted successfully.', 'success');
                $('#dataTable').DataTable().ajax.reload();
            })
            .fail(() => {
                Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
            });
        }
    });
});
</script>
@endpush