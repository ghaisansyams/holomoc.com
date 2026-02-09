@extends('layouts.admin')
@section('title', 'Game Rent')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Game Rent</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item active">game-rent</li>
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
                                <th>Game</th>
                                <th>User</th>
                                <th>Order Date</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Total Price</th>
                                <th>Order Status</th>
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
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Order Number:</strong></div>
                    <div class="col-md-8"><span id="detail-order-number">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Game:</strong></div>
                    <div class="col-md-8"><span id="detail-game">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Game Image:</strong></div>
                    <div class="col-md-8">
                        <img id="detail-game-image" src="" alt="Game Image" class="img-fluid w-100" style="display: none; max-height: 250px; object-fit: cover;">
                        <span id="detail-game-image-none">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Game Link:</strong></div>
                    <div class="col-md-8">
                        <a id="detail-game-link" href="#" target="_blank" style="display: none;">View Game</a>
                        <span id="detail-game-link-none">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Name:</strong></div>
                    <div class="col-md-8"><span id="detail-name">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Email:</strong></div>
                    <div class="col-md-8"><span id="detail-email">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Phone Number:</strong></div>
                    <div class="col-md-8"><span id="detail-phone-number">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Start Date:</strong></div>
                    <div class="col-md-8"><span id="detail-start-date">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>End Date:</strong></div>
                    <div class="col-md-8"><span id="detail-end-date">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Venue:</strong></div>
                    <div class="col-md-8"><span id="detail-venue">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Message:</strong></div>
                    <div class="col-md-8"><span id="detail-message">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Game Price:</strong></div>
                    <div class="col-md-8"><span id="detail-game-price">-</span></div>
                </div>
                <div id="equipment-section" style="display: none;">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Equipment:</strong></div>
                        <div class="col-md-8">
                            <div id="detail-equipment-list"></div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Equipment Total:</strong></div>
                        <div class="col-md-8"><span id="detail-equipment-total">-</span></div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Package Price:</strong></div>
                    <div class="col-md-8"><span id="detail-package-price">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Quantity:</strong></div>
                    <div class="col-md-8"><span id="detail-quantity">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Estimated Total:</strong></div>
                    <div class="col-md-8"><span id="detail-total-price">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Order Status:</strong></div>
                    <div class="col-md-8"><span id="detail-order-status">-</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Created At:</strong></div>
                    <div class="col-md-8"><span id="detail-created-at">-</span></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning approve" id="modalApproveBtn" data-id="" style="display: none;">Approve</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
  function formatRupiah(angka) {
      if (!angka) return '-';
      return new Intl.NumberFormat('id-ID', {
          style: 'currency',
          currency: 'IDR',
          minimumFractionDigits: 0
      }).format(angka);
  }

  $(document).ready(function () {
      $('#dataTable').DataTable({
          processing: true,
          serverSide: true,
          scrollX: true,
          ajax: "{{ route('admin.game-rent.index') }}",
          columns: [
              {
                  data: null,
                  orderable: false,
                  searchable: false,
                  className: 'align-middle text-center',
                  render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
              },
              { data: 'order_number', name: 'order_number', className: 'align-middle text-nowrap' },
              { data: 'game', name: 'game', className: 'align-middle' },
              { data: 'user', name: 'user', className: 'align-middle' },
              { data: 'created_at', name: 'created_at', className: 'align-middle text-nowrap' },
              { data: 'start_date', name: 'start_date', className: 'align-middle text-nowrap' },
              { data: 'end_date', name: 'end_date', className: 'align-middle text-nowrap' },
              { data: 'price', name: 'price', className: 'align-middle text-nowrap' },
              { data: 'order_status', name: 'order_status', className: 'align-middle' },
              { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
          ]
      });
  });

  $(document).on('click', '.detail', function () {
      const id = $(this).data('id');
      const url = "{{ route('admin.game-rent.show', ':id') }}".replace(':id', id);

      $.LoadingOverlay("show", { zIndex: 99999 });

      $.get(url)
          .done(response => {
              $('#detail-order-number').text(response.order_number || '-');
              $('#detail-game').text(response.game ? response.game.name : '-');
              
              if (response.game && response.game.images && response.game.images.length) {
                  $('#detail-game-image')
                      .attr('src', "{{ asset('storage') }}/" + response.game.images[0].image)
                      .show();
                  $('#detail-game-image-none').hide();
              } else {
                  $('#detail-game-image').hide();
                  $('#detail-game-image-none').show();
              }
              
              if (response.game && response.game.slug) {
                  const gameUrl = `{{ url('/games') }}/${response.game.slug}`;
                  $('#detail-game-link').attr('href', gameUrl).show();
                  $('#detail-game-link-none').hide();
              } else {
                  $('#detail-game-link').hide();
                  $('#detail-game-link-none').show();
              }
              
              $('#detail-name').text(response.name || '-');
              $('#detail-email').text(response.email || '-');
              $('#detail-phone-number').text(response.phone_number || '-');
              $('#detail-start-date').text(response.start_date || '-');
              $('#detail-end-date').text(response.end_date || '-');
              $('#detail-message').text(response.message || '-');
              $('#detail-venue').text(response.venue || '-');
              $('#detail-game-price').text(formatRupiah(response.price));
              
              // Equipment details (from game.equipments)
              let equipmentTotal = 0;
              if (response.game && response.game.equipments && response.game.equipments.length > 0) {
                  let equipmentHtml = '<ul class="mb-0">';
                  response.game.equipments.forEach(equipment => {
                      equipmentHtml += `<li>${equipment.name}: ${formatRupiah(equipment.price)}</li>`;
                      equipmentTotal += parseFloat(equipment.price);
                  });
                  equipmentHtml += '</ul>';
                  $('#detail-equipment-list').html(equipmentHtml);
                  $('#detail-equipment-total').text(formatRupiah(equipmentTotal));
                  $('#equipment-section').show();
              } else {
                  $('#equipment-section').hide();
              }
              
              // Calculate totals
              const packagePrice = parseFloat(response.price || 0) + equipmentTotal;
              const quantity = response.quantity || 1;
              const totalPrice = packagePrice * quantity;
              
              $('#detail-package-price').text(formatRupiah(packagePrice));
              $('#detail-quantity').text(quantity);
              $('#detail-total-price').text(formatRupiah(totalPrice));
              
              const statusMap = {
                  0: '<span class="badge bg-danger text-white">Pending</span>',
                  1: '<span class="badge bg-success text-white">Approved</span>'
              };
              $('#detail-order-status').html(statusMap[response.order_status] || '-');
              
              $('#detail-created-at').text(response.created_at ? 
                  new Date(response.created_at).toLocaleString('id-ID') : '-');
              
              if (response.order_status == 0) {
                  $('#modalApproveBtn').data('id', response.id).data('name', response.order_number).show();
              } else {
                  $('#modalApproveBtn').hide();
              }
              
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
      const url = "{{ route('admin.game-rent.destroy', ':id') }}".replace(':id', id);

      Swal.fire({
          title: 'Are you sure?',
          text: "Are you sure you want to delete \"" + name + "\"? This action cannot be undone.",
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

  $(document).on('click', '.approve, #modalApproveBtn', function () {
      const id = $(this).data('id');
      const name = $(this).data('name');
      const url = "{{ route('admin.game-rent.approve', ':id') }}".replace(':id', id);

      Swal.fire({
          title: 'Approve Order?',
          text: "Are you sure you want to approve \"" + name + "\" order?",
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Yes, Approve!',
          cancelButtonText: 'Cancel',
          confirmButtonColor: '#28a745'
      }).then(result => {
          if (result.isConfirmed) {
              $.LoadingOverlay("show", { zIndex: 99999 });
              
              $.post(url, { _token: '{{ csrf_token() }}' })
                  .done(response => {
                      $('#detailModal').modal('hide');
                      Swal.fire({
                          icon: 'success',
                          title: 'Success!',
                          text: response.message || 'Order approved successfully.'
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