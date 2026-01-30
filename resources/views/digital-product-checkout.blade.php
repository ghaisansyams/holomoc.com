@extends('layouts.user')
@section('title', 'Checkout')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('digital-product.detail', [
                        'slug' => $digitalProduct->slug,
                    ]) }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item">digital-product-checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-12">
                <div class="card mb-0">
                  <div class="card-body">
                      <form id="form" method="POST">
                      @csrf
                        <h4>Checkout</h4>
                        <div class="mb-4">Please review your order details below and proceed with payment.</div>
                        @if($digitalProduct)
                          <div id="productInquiry">
                              <div class="table-responsive mb-4">
                                  <table class="table table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="white-space:nowrap; width:140px;">
                                                Image
                                            </th>
                                            <th class="align-middle" style="white-space:nowrap;">
                                                Name
                                            </th>
                                            <th class="align-middle" style="white-space:nowrap;">
                                                Price
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center align-middle">
                                                @if($digitalProduct->digitalProductImages->count())
                                                    <img src="{{ asset('storage/' . $digitalProduct->digitalProductImages->first()->image) }}"
                                                        class="img-fluid"
                                                        style="max-width:100px; max-height:100px; object-fit:contain;">
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <div>{{ $digitalProduct->name }}</div>
                                            </td>
                                            <td class="align-middle">
                                                <div>Rp {{ number_format($digitalProduct->price, 0, ',', '.') }}</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                              </div>
                          </div>
                        @endif
                        
                        <div class="card bg-light mb-4">
                            <div class="card-body">
                                <h5 class="card-title">Payment Information</h5>
                                <div><strong>Bank:</strong> {{ $setting->bank }}</div>
                                <div><strong>Account Name:</strong> {{ $setting->account_name }}</div>
                                <div><strong>Account Number:</strong> {{ $setting->account_number }}</div>
                            </div>
                        </div>

                        <input type="hidden" name="product_id" value="{{ $digitalProduct->id }}">
                        
                        <div class="mt-4">
                          <button type="submit" class="btn btn-primary">Place Order</button>
                        </div>
                      </form>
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
                url: "{{ route('digital-product-order') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,

                success: function (response) {
                    $.LoadingOverlay("hide");

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Order Placed!',
                            html: 'Your order number is: <strong>' + response.order_number + '</strong><br>Redirecting to WhatsApp for payment confirmation...',
                            timer: 3000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = response.url;
                        });
                    }
                },

                error: function (xhr) {
                    $.LoadingOverlay("hide");

                    if (xhr.status === 422) {
                        let response = xhr.responseJSON;
                        
                        // Check if user already owns the product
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
                            // Standard validation errors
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