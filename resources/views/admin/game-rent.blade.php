@extends('layouts.admin')
@section('title', 'Game Rent')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Game Rent</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">order-rent</li>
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
                                <th>Order Number</th>
                                <th>Game</th>
                                <th>User</th>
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
@endsection

@section('modal')
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Order Number:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-order-number">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Game:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-game">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Name:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-name">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Email:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-email">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Phone Number:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-phone-number">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Start Date:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-start-date">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>End Date:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-end-date">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Message:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-message">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Vanue:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-vanue">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Order Status:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-order-status">-</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong>Order Date:</strong>
                    </div>
                    <div class="col-md-8">
                        <span id="detail-created-at">-</span>
                    </div>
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
            paging: true,
            searching: true,
            lengthChange: true,
            ordering: true,
            info: true,
            autoWidth: true,
            scrollX: true,
            responsive: false,
            ajax: "{{ route('admin.game-rent.index') }}",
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
                { data: 'order_number', name: 'order_number', className: 'align-middle' },
                { data: 'game', name: 'game', className: 'align-middle' },
                { data: 'user', name: 'user', className: 'align-middle' },
                { data: 'order_status', name: 'order_status', className: 'align-middle' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    $(document).on('click', '.detail', function () {
        var id = $(this).data('id');
        var detailUrl = "{{ route('admin.game-rent.show', ':id') }}".replace(':id', id);

        $.LoadingOverlay("show");

        $.ajax({
            url: detailUrl,
            method: 'GET',
            success: function (response) {
                $.LoadingOverlay("hide");
                
                $('#detail-order-number').text(response.order_number || '-');
                $('#detail-game').text(response.game ? response.game.name : '-');
                $('#detail-name').text(response.user ? response.user.name : '-');
                $('#detail-email').text(response.user ? response.user.email : '-');
                $('#detail-phone-number').text(response.user ? response.user.phone_number : '-');
                $('#detail-start_date').text(response.user ? response.start_date : '-');
                $('#detail-end_date').text(response.user ? response.end_date : '-');
                $('#detail-message').text(response.user ? response.message : '-');
                $('#detail-vanue').text(response.user ? response.vanue : '-');
                
                var statusBadge = '';
                if (response.order_status == 0) {
                    statusBadge = '<span class="badge bg-danger text-white">Pending</span>';
                } else if (response.order_status == 1) {
                    statusBadge = '<span class="badge bg-success text-white">Approved</span>';
                }
                $('#detail-order-status').html(statusBadge);
                
                $('#detail-created-at').text(response.created_at ? new Date(response.created_at).toLocaleString('id-ID') : '-');
                
                $('#detailModal').modal('show');
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");
                
                var message = 'An error occurred. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: message
                });
            }
        });
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var deleteUrl = "{{ route('admin.game-rent.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to delete this order? This action cannot be undone.",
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
                                response.message || 'Game Rent deleted successfully.',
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

    $(document).on('click', '.approve', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var approveUrl = "{{ route('admin.game-rent.approve', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Approve Order?',
            text: "Are you sure you want to approve this order?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Approve!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#28a745'
        }).then((result) => {
            if (result.isConfirmed) {
                $.LoadingOverlay("show");
                
                $.ajax({
                    url: approveUrl,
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
                                text: response.message || 'Game Rent approved successfully.'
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
  </script>
@endpush