@extends('layouts.admin')
@section('title', 'Inquiry')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Inquiry</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">inquiry</li>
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
                                <th>Product</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Verification Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('modal')
<div class="modal fade" id="detailModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="product-section">
                    <h6 class="mb-3 text-success">Product Information</h6>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Product Name:</strong></div>
                        <div class="col-md-8"><span id="detail-product-name">-</span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Product Image:</strong></div>
                        <div class="col-md-8">
                            <img id="detail-product-image" src="" alt="Product Image" class="img-fluid w-100" style="display: none;">
                            <span id="detail-product-image-none">-</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Product Summary:</strong></div>
                        <div class="col-md-8"><span id="detail-product-summary">-</span></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Product Link:</strong></div>
                        <div class="col-md-8">
                            <a id="detail-product-link" href="#" target="_blank" style="display: none;">View Product</a>
                            <span id="detail-product-link-none">-</span>
                        </div>
                    </div>
                    <hr>
                </div>

                <h6 class="mb-3 text-success" id="customer-info-title">Customer Information</h6>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Name:</strong></div>
                    <div class="col-md-8"><span id="detail-name">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Email:</strong></div>
                    <div class="col-md-8"><span id="detail-email">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Phone:</strong></div>
                    <div class="col-md-8"><span id="detail-phone">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Message:</strong></div>
                    <div class="col-md-8"><span id="detail-message">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Verification Status:</strong></div>
                    <div class="col-md-8"><span id="detail-verification-status">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Created At:</strong></div>
                    <div class="col-md-8"><span id="detail-created-at">-</span></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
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
          scrollX: true,
          ajax: "{{ route('admin.inquiry.index') }}",
          columns: [
              {
                  data: null,
                  orderable: false,
                  searchable: false,
                  className: 'align-middle text-center',
                  render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
              },
              { data: 'product', name: 'product', className: 'align-middle' },
              { data: 'name', name: 'name', className: 'align-middle' },
              { data: 'email', name: 'email', className: 'align-middle' },
              { data: 'phone', name: 'phone', className: 'align-middle' },
              { data: 'verification_status', name: 'verification_status', className: 'align-middle' },
              { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
          ]
      });
  });

  $(document).on('click', '.detail', function () {
      const id = $(this).data('id');
      const url = "{{ route('admin.inquiry.show', ':id') }}".replace(':id', id);

      $.LoadingOverlay("show", { zIndex: 99999 });

      $.get(url)
          .done(response => {
              if (response.product) {
                  $('#product-section').show();
                  $('#detail-product-name').text(response.product.name || '-');
                  $('#detail-product-summary').text(response.product.summary || '-');
                  
                  if (response.product.images?.length) {
                      $('#detail-product-image')
                          .attr('src', "{{ asset('storage') }}/" + response.product.images[0].image)
                          .show();
                      $('#detail-product-image-none').hide();
                  } else {
                      $('#detail-product-image').hide();
                      $('#detail-product-image-none').show();
                  }
                  
                  if (response.product.category?.section?.slug && response.product.slug) {
                      const productUrl = `{{ url('/') }}/${response.product.category.section.slug}/${response.product.category.slug}/${response.product.slug}`;
                      $('#detail-product-link').attr('href', productUrl).show();
                      $('#detail-product-link-none').hide();
                  } else {
                      $('#detail-product-link').hide();
                      $('#detail-product-link-none').show();
                  }
              } else {
                  $('#product-section').hide();
              }
              
              $('#detail-name').text(response.name || '-');
              $('#detail-email').text(response.email || '-');
              $('#detail-phone').text(response.phone || '-');
              $('#detail-message').text(response.message || '-');
              
              const statusMap = {
                  0: '<span class="badge bg-danger text-white">Unverified</span>',
                  1: '<span class="badge bg-success text-white">Verified</span>',
                  'unverified': '<span class="badge bg-danger text-white">Unverified</span>',
                  'verified': '<span class="badge bg-success text-white">Verified</span>'
              };
              $('#detail-verification-status').html(statusMap[response.verification_status] || '-');
              
              $('#detail-created-at').text(response.created_at ? 
                  new Date(response.created_at).toLocaleString('id-ID') : '-');
              
              $('#detailModal').modal('show');
          })
          .fail(xhr => {
              Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: xhr.responseJSON?.error || 'An error occurred. Please try again.'
              });
          })
          .always(() => $.LoadingOverlay("hide"));
  });

  $(document).on('click', '.delete', function () {
      const id = $(this).data('id');
      const name = $(this).data('name');
      const url = "{{ route('admin.inquiry.destroy', ':id') }}".replace(':id', id);

      Swal.fire({
          title: 'Are you sure?',
          text: `Are you sure you want to delete "${name}"? This action cannot be undone.`,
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
              .done(response => {
                  Swal.fire('Success!', 'Data deleted successfully.', 'success');
                  $('#dataTable').DataTable().ajax.reload();
              })
              .fail(() => {
                  Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
              });
          }
      });
  });

  $(document).on('click', '.verify', function () {
      const id = $(this).data('id');
      const name = $(this).data('name');
      const url = "{{ route('admin.inquiry.verify', ':id') }}".replace(':id', id);

      Swal.fire({
          title: 'Verify?',
          text: `Are you sure you want to verify "${name}"?`,
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes, Verify!',
          cancelButtonText: 'Cancel',
          confirmButtonColor: '#28a745'
      }).then(result => {
          if (result.isConfirmed) {
              $.LoadingOverlay("show", { zIndex: 99999 });
              
              $.post(url, { _token: '{{ csrf_token() }}' })
                  .done(response => {
                      Swal.fire({
                          icon: 'success',
                          title: 'Success!',
                          text: response.message || 'Verified successfully.'
                      });
                      $('#dataTable').DataTable().ajax.reload();
                  })
                  .fail(xhr => {
                      Swal.fire({
                          icon: 'error',
                          title: 'Error!',
                          text: xhr.responseJSON?.message || 'An error occurred. Please try again.'
                      });
                  })
                  .always(() => $.LoadingOverlay("hide"));
          }
      });
  });
</script>
@endpush