@extends('layouts.user')
@section('title', 'Order Detail')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('digital-product-order-history') }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">digital-product-order</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    @php
        $waText  = "Hi,\n\n";
        $waText .= "I would like to purchase the following digital product:\n\n";
        $waText .= "Order Number: {$order->order_number}\n";
        $waText .= "Product Name: {$order->digitalProduct->name}\n";
        $waText .= "Price: Rp " . number_format((int) $order->digitalProduct->price, 0, ',', '.') . "\n";

        $productLink = route('digital-product-detail', ['slug' => $order->digitalProduct->slug]);
        $waText .= "Product Link: {$productLink}\n\n";

        if(auth()->check()) {
            $waText .= "Customer Name: " . auth()->user()->name . "\n";
            $waText .= "Customer Email: " . auth()->user()->email . "\n";
        }

        $waText .= "\nI'm ready to complete the payment.";

        $phoneNumber = preg_replace('/^08/', '628', $setting->phone_number);
    @endphp

    <section class="section">
        <div class="row g-3">

            <div class="col-12 col-md-8">
                <div class="card mb-0">
                    <div class="card-body">

                        <h2 class="mb-4">Order Information</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <td><strong>Order Number</strong></td>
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
                                    <tr>
                                        <td><strong>Image</strong></td>
                                        <td>
                                            @if($order->digitalProduct->images->count())
                                                <img src="{{ asset('storage/' . $order->digitalProduct->images->first()->image) }}"
                                                     style="width:100px;height:70px;object-fit:cover;"
                                                     class="img-fluid rounded">
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Name</strong></td>
                                        <td>{{ $order->digitalProduct->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Summary</strong></td>
                                        <td>{{ $order->digitalProduct->summary }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Format</strong></td>
                                        <td>
                                            <span class="badge bg-warning text-dark">{{ $order->digitalProduct->format->extension }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Price</strong></td>
                                        <td>Rp {{ number_format((int) $order->digitalProduct->price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Link</strong></td>
                                        <td>
                                            <a href="{{ route('digital-product-detail', ['slug' => $order->digitalProduct->slug]) }}"
                                               target="_blank">
                                                View Digital Product
                                            </a>
                                        </td>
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
                        <h2 class="mb-4">Order Summary</h2>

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

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold fs-5">
                                Rp {{ number_format((int) $order->digitalProduct->price, 0, ',', '.') }}
                            </span>
                        </div>

                        @if ($order->order_status == 0)
                            <div class="border rounded p-3 mb-3 text-center">
                                <div class="text-muted small mb-3">
                                    Your order is currently pending approval.
                                    The download link will be available once payment is confirmed.
                                </div>
                                <a class="btn btn-secondary w-100 disabled">Download</a>
                            </div>
                        @else
                            <a href="{{ $order->digitalProduct->download_url }}"
                               class="btn btn-primary w-100 mb-3"
                               target="_blank">
                                Download
                            </a>
                        @endif

                        <a href="https://wa.me/{{ $phoneNumber }}?text={{ rawurlencode($waText) }}"
                           class="btn btn-success w-100 mb-3"
                           target="_blank">
                            <i class="bi bi-whatsapp"></i> Contact via WhatsApp
                        </a>

                        <div class="text-muted text-center small">
                            Please complete payment and contact us for confirmation.
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
