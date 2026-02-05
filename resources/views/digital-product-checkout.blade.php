@extends('layouts.user')
@section('title', 'Checkout')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('digital-product-detail', [
                        'slug' => $digitalProduct->slug,
                    ]) }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">digital-product-checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <div class="card mb-0">
                    <div class="card-body">

                        <h2 class="mb-4">Digital Product Information</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <td><strong>Image</strong></td>
                                        <td>
                                            @if($digitalProduct->images->count())
                                                <img src="{{ asset('storage/' . $digitalProduct->images->first()->image) }}"
                                                    style="width: 100px; height: 70px; object-fit: cover;"
                                                    class="img-fluid">
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Name</strong></td>
                                        <td>{{ $digitalProduct->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Summary</strong></td>
                                        <td>{{ $digitalProduct->summary }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Format</strong></td>
                                        <td>
                                            <span class="badge bg-warning text-dark">{{ $digitalProduct->format->extension }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Price</strong></td>
                                        <td>Rp {{ number_format((int) $digitalProduct->price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Link</strong></td>
                                        <td>
                                          <a href="{{ route('digital-product-detail', ['slug' => $digitalProduct->slug]) }}" target="_blank" class="">View Digital Product</a>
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
                        <h2 class="mb-4">Checkout</h2>
                        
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
                            <span class="fw-bold fs-5">Rp {{ number_format((int) $digitalProduct->price, 0, ',', '.') }}</span>
                        </div>
                        <form id="form" method="POST">
                          @csrf
                          <input type="hidden" name="digital_product_id" value="{{ $digitalProduct->id }}">
                          <button type="submit" class="btn btn-primary w-100 mb-3">Order</button>
                        </form>
                        <div class="text-muted d-block text-center small">
                            Please complete payment and contact us for confirmation.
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
        $('#form').on('submit', function (e) {
            e.preventDefault();
            $.LoadingOverlay("show");

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('digital-product-checkout-post') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,

                success: function (response) {
                    $.LoadingOverlay("hide");

                    if (response.success) {
                        window.open(response.url, '_blank');

                        Swal.fire({
                            icon: 'success',
                            title: 'Order Placed!',
                            html: 'Your order number is: <strong>' + response.order_number + '</strong><br>Redirecting to WhatsApp for payment confirmation...',
                            timer: 3000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = `/history/digital-product-order/${response.order_number}`;
                        });
                    }
                },

                error: function (xhr) {
                    $.LoadingOverlay("hide");

                    if (xhr.status === 422) {
                        let response = xhr.responseJSON;
                        
                        if (response.redirect) {
                            Swal.fire({
                                icon: 'info',
                                title: 'Already Purchased',
                                text: response.message,
                                showCancelButton: true,
                                confirmButtonText: 'Go to My Orders',
                                cancelButtonText: 'Close'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = response.redirect;
                                }
                            });
                        } else {
                            let errors = response.errors;
                            let errorMessage = '';

                            $.each(errors, function (key, value) {
                                errorMessage += value[0] + '\n';
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMessage,
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Something went wrong. Please try again.',
                        });
                    }
                }
            });

            setTimeout(() => $.LoadingOverlay("hide"), 10000);
        });
    </script>
@endpush