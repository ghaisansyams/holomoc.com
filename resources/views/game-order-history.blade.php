@extends('layouts.user')
@section('title', 'Game Order History')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Game Order History</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">game-order-history</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    
    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table" id="ordersTable">
                                <thead>
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Game</th>
                                        <th>Price</th>
                                        <th>Order Date</th>
                                        <th>Order Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
@push('script')
<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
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
        ajax: "{{ route('game-order-history') }}",
        columns: [
            { data: 'order_number', name: 'order_number' },
            { data: 'game', name: 'game', orderable: false, searchable: false },
            { data: 'price', name: 'price' },
            { data: 'order_date', name: 'created_at' },
            { data: 'order_status', name: 'payment_status' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[3, 'desc']]
    });
});
</script>
@endpush