@extends('layouts.user')
@section('title', 'Order Detail')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Order Detail</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">order-detail</li>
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
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Order Information</h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150"><strong>Order Number:</strong></td>
                                        <td>{{ $order->order_number }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Order Date:</strong></td>
                                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Payment Status:</strong></td>
                                        <td>
                                            @if($order->payment_status == 1)
                                                <span class="badge bg-success">Paid</span>
                                            @else
                                                <span class="badge bg-warning">Pending Payment</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if($order->payment_status == 1 && $order->paid_at)
                                    <tr>
                                        <td><strong>Paid At:</strong></td>
                                        <td>{{ $order->paid_at->format('d M Y, H:i') }}</td>
                                    </tr>
                                    @endif
                                    <tr>
                                        <td><strong>Verification Status:</strong></td>
                                        <td>
                                            @if($order->payment_verification_status == 1)
                                                <span class="badge bg-success">Verified</span>
                                            @else
                                                <span class="badge bg-secondary">Unverified</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status:</strong></td>
                                        <td>
                                            @if($order->status == 1)
                                                <span class="badge bg-primary">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            
                            @if($order->payment_status == 0)
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title">Payment Information</h5>
                                        <div><strong>Bank:</strong> {{ $setting->bank }}</div>
                                        <div><strong>Account Name:</strong> {{ $setting->account_name }}</div>
                                        <div><strong>Account Number:</strong> {{ $setting->account_number }}</div>
                                        <div class="mt-3">
                                            <small class="text-muted">Please complete payment and contact us via WhatsApp for confirmation.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <h5>Product Details</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width:140px;">Image</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center align-middle">
                                            @if($order->digitalProduct->digitalProductImages->count())
                                                <img src="{{ asset('storage/' . $order->digitalProduct->digitalProductImages->first()->image) }}"
                                                    class="img-fluid"
                                                    style="max-width:100px; max-height:100px; object-fit:contain;">
                                            @endif
                                        </td>
                                        <td class="align-middle">
                                            {{ $order->digitalProduct->name }}
                                        </td>
                                        <td class="align-middle">
                                            Rp {{ number_format((int) $order->digitalProduct->price, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center align-middle">
                                            <a href="{{ route('digital-product.detail', ['slug' => $order->digitalProduct->slug]) }}" 
                                               class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> View Product
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        @if($order->payment_status == 0)
                        <div class="mt-4">
                            <a href="https://wa.me/{{ preg_replace('/^08/', '628', $setting->phone) }}?text={{ urlencode('Hi, I need help with my order: ' . $order->order_number) }}" 
                               class="btn btn-success" 
                               target="_blank">
                                <i class="bi bi-whatsapp"></i> Contact via WhatsApp
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection