@extends('layouts.user')
@section('title', 'Rent')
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
                        <li class="breadcrumb-item">games</li>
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
                      <form id="inquiryForm" method="POST">
                      @csrf
                        <h2 class="mb-4">Rent</h2>
                        <div class="mb-4">If you have any enquiry about quotation or cooperation, please feel free to email us or use the following enquiry form. Our sales representative will contact you within 24 hours. Thank you for your interest in our products.</div>
                        @if($game)
                          <div id="productInquiry">
                            <h4 class="mb-4">Game:</h4>
                              <div class="table-responsive mb-4">
                                <table class="table table-bordered border-white mb-0">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle" style="white-space:nowrap;">
                                                Picture
                                            </th>
                                            <th class="align-middle" style="white-space:nowrap;">
                                                Name
                                            </th>
                                            <th class="align-middle" style="white-space:nowrap;">
                                                Summary
                                            </th>
                                            <th class="align-middle" style="white-space:nowrap;">
                                                Price
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center align-middle">
                                                @if($game->images->count())
                                                    <img src="{{ asset('storage/' . $game->images->first()->image) }}"
                                                      style="width: 100px; height: 70px; object-fit:cover;"
                                                      class="img-fluid">
                                                @endif
                                            </td>
                                            <td class="align-middle">
                                                <strong>{{ $game->name }}</strong>
                                                <input type="hidden" name="game_id" value="{{ $game->slug }}">
                                            </td>
                                            <td class="align-middle">
                                                <div>{{ \Illuminate\Support\Str::limit($game->summary, 50, '...') }}</div>
                                            </td>
                                            <td class="align-middle" style="white-space:nowrap;">
                                                <div>Rp {{ number_format((int) $game->price, 0, ',', '.') }}</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                              </div>
                          </div>
                        @endif
                        <div class="form-group">
                          <label>Name *</label>
                          <input type="text" class="form-control" name="name" placeholder="Example: John Doe">
                        </div>
                        <div class="form-group">
                          <label>Email *</label>
                          <input type="email" class="form-control" name="email" placeholder="Example: johndoe@example.com">
                        </div>
                        <div class="form-group">
                          <label>Phone Number *</label>
                          <input type="text" class="form-control number" name="phone_number" placeholder="Example: 081234567890">
                        </div>
                        <div class="form-group">
                          <label>Start Date *</label>
                          <input type="date" class="form-control" name="start_date" placeholder="">
                        </div>
                        <div class="form-group">
                          <label>End Date *</label>
                          <input type="date" class="form-control" name="end_date" placeholder="">
                        </div>
                        <div class="form-group">
                          <label>Vanue *</label>
                          <textarea class="form-control" name="venue" rows="3" placeholder="Example: ABC Convention Hall, South Jakarta.."></textarea>
                        </div>
                        <div class="form-group">
                          <label>Message *</label>
                          <textarea class="form-control" name="message" rows="3" placeholder="Example: Example: We are planning a wedding reception..."></textarea>
                        </div>
                        <div class="mt-4">
                          <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                      </form>
                  </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card mb-0">
                    <div class="card-body">
                        <h2 class="mb-4">Contact</h2>
                        <h6 class="mb-2">Email</h6>
                        <div class="mb-4">{{ $setting->email }}</div>
                        <h6 class="mb-2">Phone Number</h6>
                        <div class="mb-4">{{ '+' . $setting->phone_number }}</div>
                        <h6 class="mb-2">Address</h6>
                        <div class="mb-4">{{ $setting->address }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
@push('script')
    <script>
        $('#inquiryForm').on('submit', function (e) {
            e.preventDefault();
            $.LoadingOverlay("show");

            let formData = new FormData(this);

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
                            title: 'Success!',
                            text: 'Redirecting to WhatsApp...',
                            timer: 1500,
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