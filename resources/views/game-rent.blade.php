@extends('layouts.user')
@section('title', 'Rent')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>
                    <a href="{{ route('game-detail', ['slug' => $game->slug]) }}">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">game-rent</li>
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
                                            <a href="{{ route('game-detail', ['slug' => $game->slug]) }}" target="_blank">View Game</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @if($game->equipments->isNotEmpty())
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="mb-4">Equipment Included</h2>
                        <p class="text-muted mb-3">All equipment are included in the rental package.</p>
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <td width="5%">#</td>
                                        <td width="35%">Equipment Name</td>
                                        <td width="40%">Description</td>
                                        <td width="20%">Price</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($game->equipments as $index => $equipment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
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

                <div class="card mb-0">
                    <div class="card-body">
                        <h2 class="mb-4">Rent Information</h2>
                        <p class="mb-4">If you have any enquiry about quotation or cooperation, please fill out the form below. Our sales representative will contact you within 24 hours.</p>
                        
                        <form id="form" method="POST">
                            @csrf
                            <input type="hidden" name="game_id" value="{{ $game->id }}">
                            
                            <div class="form-group">
                                <label>Name *</label>
                                <input type="text" class="form-control" name="name" placeholder="Example: John Doe" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Email *</label>
                                <input type="email" class="form-control" name="email" placeholder="Example: johndoe@example.com" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="text" class="form-control" name="phone_number" placeholder="Example: 081234567890" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Start Date *</label>
                                <input type="date" class="form-control" name="start_date" required>
                            </div>
                            <div class="form-group">
                                <label>End Date *</label>
                                <input type="date" class="form-control" name="end_date" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Venue *</label>
                                <textarea class="form-control" name="venue" rows="3" placeholder="Example: ABC Convention Hall, South Jakarta.." required></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Message *</label>
                                <textarea class="form-control" name="message" rows="3" placeholder="Example: We are planning a wedding reception..." required></textarea>
                            </div>
                        </form>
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
                            <h6 class="fw-semibold mb-3">Price Summary</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Game Price</span>
                                <span id="game-price-display">Rp {{ number_format((int) $game->price, 0, ',', '.') }}</span>
                            </div>
                            @if($game->equipments->isNotEmpty())
                            <div id="equipment-summary">
                                <div id="equipment-list">
                                    @foreach($game->equipments as $equipment)
                                    <div class="d-flex justify-content-between mb-1 small">
                                        <span>- {{ $equipment->name }}</span>
                                        <span>Rp {{ number_format((int) $equipment->price, 0, ',', '.') }}</span>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Equipment Total</span>
                                    <span id="equipment-total">Rp {{ number_format($game->equipments->sum('price'), 0, ',', '.') }}</span>
                                </div>
                            </div>
                            @endif
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fw-semibold">Price per Package</span>
                                <span class="fw-semibold" id="package-price">Rp {{ number_format((int) $game->price + $game->equipments->sum('price'), 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Quantity</span>
                                <span id="quantity-display">1</span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold">Estimated Total</span>
                            <span class="fw-bold fs-5 text-primary" id="grand-total">Rp {{ number_format((int) $game->price + $game->equipments->sum('price'), 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 mb-3" id="submit-btn">Submit Rent Request</button>
                        
                        <div class="text-muted d-block text-center small">
                            Please complete the form and contact us for quotation confirmation.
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
    const equipmentTotal = {{ $game->equipments->sum('price') }};
    const packagePrice = gamePrice + equipmentTotal;
    let gameQuantity = 1;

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
        $('#quantity-display').text(gameQuantity);
        calculateTotal();
    }

    function formatRupiah(number) {
        return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function calculateTotal() {
        const grandTotal = packagePrice * gameQuantity;
        $('#grand-total').text(formatRupiah(grandTotal));
    }

    // Form submission
    $('#submit-btn').on('click', function(e) {
        e.preventDefault();
        
        // Add quantity to form
        $('<input>').attr({
            type: 'hidden',
            name: 'quantity',
            value: gameQuantity
        }).appendTo('#form');
        
        $.LoadingOverlay("show");

        let formData = new FormData($('#form')[0]);

        $.ajax({
            url: "{{ route('game-rent-post') }}",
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
                        title: 'Rent Request Submitted!',
                        html: 'Your order number is: <strong>' + response.order_number + '</strong><br>Redirecting to WhatsApp for confirmation...',
                        timer: 3000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = `/history/game-rent/${response.order_number}`;
                    });
                }
            },

            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessage = '';

                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: errorMessage,
                    });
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