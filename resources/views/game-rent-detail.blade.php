@extends('layouts.user')
@section('title', 'Rent Detail')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('game-rent-history') }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">history</li>
                        <li class="breadcrumb-item active">game-rent</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @php
        $equipmentTotal = $order->game && $order->game->equipments ? $order->game->equipments->sum('price') : 0;
        $packagePrice = (int) $order->price + $equipmentTotal;
        $grandTotal = $packagePrice * $order->quantity;

        $waText = "Hi, I would like to confirm my rent order with order number *{$order->order_number}*. Thank you.";
        $phoneNumber = preg_replace('/^08/', '628', $setting->phone_number);
    @endphp

    <section class="section">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="mb-4">Order Information</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <td width="30%"><strong>Order Number</strong></td>
                                        <td>{{ $order->order_number }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Date</strong></td>
                                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Status</strong></td>
                                        <td>
                                            @if($order->order_status == 1)
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="mb-4">Game Information</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <td width="30%"><strong>Image</strong></td>
                                        <td>
                                            @if($order->game->images->count())
                                                <img src="{{ asset('storage/' . $order->game->images->first()->image) }}"
                                                     style="width:100px;height:70px;object-fit:cover;"
                                                     class="img-fluid rounded">
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Game Name</strong></td>
                                        <td>{{ $order->game->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Summary</strong></td>
                                        <td>{{ $order->game->summary }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Link</strong></td>
                                        <td>
                                            <a href="{{ route('game-detail', ['slug' => $order->game->slug]) }}"
                                               target="_blank">
                                                View Game
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if($order->game && $order->game->equipments->isNotEmpty())
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="mb-4">Equipment Included in Package</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <td width="10%">#</td>
                                        <td width="50%">Equipment Name</td>
                                        <td width="40%" class="text-end">Price</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->game->equipments as $index => $equipment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $equipment->name }}</td>
                                        <td class="text-end">
                                            Rp {{ number_format((int) $equipment->price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <div class="card mb-0">
                    <div class="card-body">
                        <h2 class="mb-4">Rent Details</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <td width="30%"><strong>Customer Name</strong></td>
                                        <td>{{ $order->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email</strong></td>
                                        <td>{{ $order->email }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Phone Number</strong></td>
                                        <td>{{ $order->phone_number }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Start Date</strong></td>
                                        <td>{{ \Carbon\Carbon::parse($order->start_date)->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>End Date</strong></td>
                                        <td>{{ \Carbon\Carbon::parse($order->end_date)->format('d M Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Venue</strong></td>
                                        <td>{{ $order->venue }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Message</strong></td>
                                        <td>{{ $order->message }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card mb-0">
                    <div class="card-body">
                        <h2 class="mb-4">Rent Summary</h2>

                        <div class="border rounded p-3 mb-3">
                            <h6 class="fw-semibold mb-3">Payment Information</h6>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Bank</span>
                                <span class="fw-semibold">{{ $setting->bank }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Account Name</span>
                                <span class="fw-semibold">{{ $setting->account_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Account Number</span>
                                <span class="fw-semibold">{{ $setting->account_number }}</span>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3">
                            <h6 class="fw-semibold mb-3">Price Breakdown</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Game</span>
                                <span>Rp {{ number_format((int) $order->price, 0, ',', '.') }}</span>
                            </div>
                            @if($equipmentTotal > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Equipment</span>
                                <span>Rp {{ number_format($equipmentTotal, 0, ',', '.') }}</span>
                            </div>
                            @endif
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="fw-semibold">Price per Package</span>
                                <span class="fw-semibold">Rp {{ number_format($packagePrice, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Quantity</span>
                                <span>{{ $order->quantity }}</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Estimated Total</span>
                            <span class="fw-bold fs-5 text-primary">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="https://wa.me/{{ $phoneNumber }}?text={{ rawurlencode($waText) }}"
                           class="btn btn-success w-100 mb-3"
                           target="_blank">
                            <i class="bi bi-whatsapp"></i> Contact via WhatsApp
                        </a>

                        <div class="text-muted text-center small">
                            Please contact us for rent quotation and confirmation.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection