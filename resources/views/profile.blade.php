@extends('layouts.user')
@section('title', 'Profile')
@section('content')
<div class="p-3 p-md-4 p-lg-5">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Profile</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active"></li>
                        <li class="breadcrumb-item active">profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            @if($user->profile_image)
                                <img src="{{ asset('storage/' . $user->profile_image) }}" 
                                     alt="Profile Image" 
                                     class="rounded-circle mb-3" 
                                     style="width: 120px; height: 120px; object-fit: cover;"
                                     id="profileImagePreview">
                            @else
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mb-3" 
                                     style="width: 120px; height: 120px; font-size: 48px;" 
                                     id="userAvatar">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <h4 class="mb-1" id="userName">{{ $user->name }}</h4>
                            <p class="text-muted mb-2" id="userEmail">{{ $user->email }}</p>
                            <p class="text-muted mb-3">
                                <small>
                                    @if($user->role == 0)
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-primary">User</span>
                                    @endif
                                </small>
                            </p>
                        </div>
                        <hr class="my-3">
                        <div class="row">
                            <div class="col-12 mb-2">
                                <small class="text-muted">Google Login Integration:</small>
                                <p class="mb-0">
                                    @if($user->google_id)
                                        <span class="badge bg-success">Connected</span>
                                    @else
                                        <span class="badge bg-secondary">Not Connected</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-12 mb-2">
                                <small class="text-muted">Email Verification Status:</small>
                                <p class="mb-0">
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success">Verified</span>
                                    @else
                                        <span class="badge bg-warning">Not Verified</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-12 mb-2">
                                <small class="text-muted">Phone Number:</small>
                                <p class="mb-0" id="userPhone">{{ $user->phone_number ?? '-' }}</p>
                            </div>
                            <div class="col-12">
                                <small class="text-muted">Member Since:</small>
                                <p class="mb-0">{{ date('d M Y', strtotime($user->created_at)) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-8">
                <div class="card mb-0">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Edit Profile</h5>
                        <form id="profileForm" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="form-group">
                                <label>Profile Image</label>
                                <input type="file" 
                                       class="form-control" 
                                       name="profile_image" 
                                       id="profileImageInput"
                                       accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP. Max: 2MB. Leave empty to keep current profile image.</small>
                                <div class="invalid-feedback"></div>
                                
                                <div id="imagePreviewContainer" class="mt-2" style="display: none;">
                                    <img id="imagePreview" src="" alt="Preview" style="max-width: 200px; max-height: 200px;">
                                    <div class="mt-1">
                                        <a href="#" id="removeImagePreview" class="text-decoration-underline">Delete</a>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       name="name" 
                                       value="{{ $user->name }}" 
                                       placeholder="John Doe">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" 
                                       class="form-control" 
                                       name="email" 
                                       value="{{ $user->email }}" 
                                       placeholder="johndoe@example.com">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="form-group">
                                <label>Phone Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control number" 
                                       name="phone_number" 
                                       value="{{ $user->phone_number }}" 
                                       placeholder="08xxxxxxxxxx">
                                <div class="invalid-feedback"></div>
                            </div>

                            <hr class="my-4">
                            <h6 class="mb-3">Change Password</h6>
                            <p class="text-muted small mb-3">Leave blank if you don't want to change your password. Enter a new password only if you wish to update it.</p>

                            <div class="form-group">
                                <label>New Password</label>
                                <div class="password-wrapper" style="position: relative;">
                                    <input type="password" 
                                           class="form-control password-input" 
                                           name="new_password" 
                                           placeholder="Include uppercase, number, and symbol"
                                           autocomplete="new-password">
                                    <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Minimum 8 characters with 1 uppercase, 1 number, and 1 symbol</small>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <div class="password-wrapper" style="position: relative;">
                                    <input type="password" 
                                           class="form-control password-input" 
                                           name="new_password_confirmation" 
                                           placeholder="Please enter the same password again"
                                           autocomplete="new-password">
                                    <button type="button" class="toggle-password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer;">
                                        <i class="bi bi-eye-slash"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    Update Profile
                                </button>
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
    $(document).ready(function() {
        $('.toggle-password').on('click', function() {
            const wrapper = $(this).closest('.password-wrapper');
            const input = wrapper.find('.password-input');
            const icon = $(this).find('i');
            
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('bi-eye-slash').addClass('bi-eye');
            } else {
                input.attr('type', 'password');
                icon.removeClass('bi-eye').addClass('bi-eye-slash');
            }
        });

        $('.number').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        $('#profileImageInput').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#imagePreview').attr('src', e.target.result);
                    $('#imagePreviewContainer').show();
                }
                reader.readAsDataURL(file);
            }
        });

        $('#removeImagePreview').on('click', function(e) {
            e.preventDefault();
            $('#profileImageInput').val('');
            $('#imagePreviewContainer').hide();
            $('#imagePreview').attr('src', '');
        });

        $('#profileForm').on('submit', function(e) {
            e.preventDefault();
            $.LoadingOverlay("show");

            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('').hide();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('profile-post') }}",
                method: "POST",
                data: formData,
                contentType: false,
                processData: false,

                success: function(response) {
                    $.LoadingOverlay("hide");

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1000
                        }).then(function() {
                            location.reload();
                        });
                    }
                },

                error: function(xhr) {
                    $.LoadingOverlay("hide");

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        
                        $.each(errors, function(key, value) {
                            let input = $('[name="' + key + '"]');
                            input.addClass('is-invalid');
                            
                            let passwordWrapper = input.closest('.password-wrapper');
                            if (passwordWrapper.length > 0) {
                                passwordWrapper.siblings('.invalid-feedback').text(value[0]).show();
                            } else {
                                input.siblings('.invalid-feedback').text(value[0]).show();
                            }
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error',
                            text: 'Please check the form and try again.',
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.error || 'Something went wrong. Please try again.',
                        });
                    }
                }
            });

            setTimeout(() => $.LoadingOverlay("hide"), 10000);
        });
    });
</script>
@endpush