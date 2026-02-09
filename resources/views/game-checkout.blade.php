@extends('layouts.user')
@section('title', 'Checkout')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('game-detail', [
                        'slug' => $game->slug,
                    ]) }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">game-checkout</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row g-3">
            <div class="col-12 col-md-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="mb-4">Game Information</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <td><strong>Image</strong></td>
                                        <td>
                                            @if($game->images->count())
                                                <img src="{{ asset('storage/' . $game->images->first()->image) }}"
                                                    style="width: 100px; height: 70px; object-fit: cover;"
                                                    class="img-fluid">
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Name</strong></td>
                                        <td>{{ $game->name }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Summary</strong></td>
                                        <td>{{ $game->summary }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Price</strong></td>
                                        <td>Rp {{ number_format((int) $game->price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Link</strong></td>
                                        <td>
                                          <a href="{{ route('game-detail', ['slug' => $game->slug]) }}" target="_blank" class="">View Game</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if($game->equipments->isNotEmpty())
                <div class="card mb-0">
                    <div class="card-body">
                        <h2 class="mb-4">Equipment Included</h2>
                        <p class="text-muted mb-3">These equipment are included in the package. You can uncheck items you don't want.</p>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <td width="5%">
                                            <input type="checkbox" id="select-all-equipment" checked>
                                        </td>
                                        <td width="35%">Equipment Name</td>
                                        <td width="40%">Description</td>
                                        <td width="20%">Price</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($game->equipments as $equipment)
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="equipment-checkbox" name="equipments[]" value="{{ $equipment->id }}" data-price="{{ $equipment->price }}" data-name="{{ $equipment->name }}" checked>
                                        </td>
                                        <td class="fw-bold">{{ $equipment->name }}</td>
                                        <td>{{ $equipment->description ?? '-' }}</td>
                                        <td>Rp {{ number_format((int) $equipment->price, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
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

                        <div class="border rounded p-3 mb-3">
                            <h6 class="fw-semibold mb-3">Quantity</h6>
                            <div class="d-flex align-items-center w-100">
                                <button type="button" class="btn btn-outline-secondary" id="decrease-qty" style="width: 50px;">
                                    -
                                </button>
                                <input type="number" class="form-control mx-2 text-center" id="game-quantity" name="quantity" value="1" min="1" readonly>
                                <button type="button" class="btn btn-outline-secondary" id="increase-qty" style="width: 50px;">
                                    +
                                </button>
                            </div>
                        </div>

                        <div class="border rounded p-3 mb-3">
                            <h6 class="fw-semibold mb-3">Order Summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Game Price</span>
                                <span id="game-price-display">Rp {{ number_format((int) $game->price, 0, ',', '.') }}</span>
                            </div>
                            <div id="equipment-summary">
                                <div id="equipment-list"></div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Equipment Total</span>
                                    <span id="equipment-total">Rp 0</span>
                                </div>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fw-semibold">Price per Package</span>
                                <span class="fw-semibold" id="package-price">Rp {{ number_format((int) $game->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Quantity</span>
                                <span id="quantity-display">1</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Grand Total</span>
                            <span class="fw-bold fs-5 text-primary" id="grand-total">Rp {{ number_format((int) $game->price, 0, ',', '.') }}</span>
                        </div>

                        <form id="form" method="POST">
                          @csrf
                          <input type="hidden" name="game_id" value="{{ $game->id }}">
                          <input type="hidden" name="quantity" id="quantity-input" value="1">
                          <div id="equipment-inputs"></div>
                          <button type="submit" class="btn btn-primary w-100 mb-3">Order Now</button>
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
        const gamePrice = {{ (int) $game->price }};
        let gameQuantity = 1;
        let selectedEquipments = {};

        // Initialize selected equipments on page load (all checked by default)
        $(document).ready(function() {
            $('.equipment-checkbox:checked').each(function() {
                const equipmentId = $(this).val();
                const price = parseFloat($(this).data('price'));
                const name = $(this).data('name');
                
                selectedEquipments[equipmentId] = {
                    name: name,
                    price: price
                };
            });
            calculateTotal();
        });

        // Game quantity controls
        $('#increase-qty').on('click', function() {
            gameQuantity++;
            updateQuantity();
        });

        $('#decrease-qty').on('click', function() {
            if (gameQuantity > 1) {
                gameQuantity--;
                updateQuantity();
            }
        });

        function updateQuantity() {
            $('#game-quantity').val(gameQuantity);
            $('#quantity-input').val(gameQuantity);
            $('#quantity-display').text(gameQuantity);
            calculateTotal();
        }

        // Select all equipment checkbox
        $('#select-all-equipment').on('change', function() {
            const isChecked = $(this).is(':checked');
            $('.equipment-checkbox').prop('checked', isChecked).trigger('change');
        });

        // Equipment checkbox handling
        $('.equipment-checkbox').on('change', function() {
            const equipmentId = $(this).val();
            const isChecked = $(this).is(':checked');
            const price = parseFloat($(this).data('price'));
            const name = $(this).data('name');
            
            if (isChecked) {
                selectedEquipments[equipmentId] = {
                    name: name,
                    price: price
                };
            } else {
                delete selectedEquipments[equipmentId];
            }

            updateSelectAllCheckbox();
            calculateTotal();
        });

        function updateSelectAllCheckbox() {
            const totalCheckboxes = $('.equipment-checkbox').length;
            const checkedCheckboxes = $('.equipment-checkbox:checked').length;
            $('#select-all-equipment').prop('checked', totalCheckboxes === checkedCheckboxes && totalCheckboxes > 0);
        }

        function formatRupiah(number) {
            return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function calculateTotal() {
            // Calculate equipment total
            let equipmentTotal = 0;
            let equipmentListHtml = '';
            
            $('#equipment-inputs').empty();
            
            Object.keys(selectedEquipments).forEach(function(equipmentId) {
                const equipment = selectedEquipments[equipmentId];
                equipmentTotal += equipment.price;
                
                equipmentListHtml += `
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>- ${equipment.name}</span>
                        <span>${formatRupiah(equipment.price)}</span>
                    </div>
                `;
                
                // Add hidden input for form submission
                $('#equipment-inputs').append(`
                    <input type="hidden" name="equipments[]" value="${equipmentId}">
                `);
            });

            $('#equipment-list').html(equipmentListHtml);
            $('#equipment-total').text(formatRupiah(equipmentTotal));

            // Calculate package price (game + equipment)
            const packagePrice = gamePrice + equipmentTotal;
            $('#package-price').text(formatRupiah(packagePrice));

            // Calculate grand total (package × quantity)
            const grandTotal = packagePrice * gameQuantity;
            $('#grand-total').text(formatRupiah(grandTotal));
        }

        // Form submission
        $('#form').on('submit', function (e) {
            e.preventDefault();
            $.LoadingOverlay("show");

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('game-checkout-post') }}",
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
                            window.location.href = `/history/game-order/${response.order_number}`;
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