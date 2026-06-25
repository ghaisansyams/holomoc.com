@extends('layouts.admin')
@section('title', 'Setting')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Setting</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">setting</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
        <div class="card-content">
            <div class="card-header"></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTable" class="table table-lg">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('modal')
<div class="modal fade" id="editModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit</h5>
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" data-bs-id="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" class="form-control number" name="phone_number">
                    </div>
                    <div class="form-group">
                        <label>Address *</label>
                        <textarea class="form-control" name="address" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Map URL</label>
                        <input type="text" class="form-control" name="map_url">
                    </div>
                    <div class="form-group">
                        <label>Title *</label>
                        <input type="text" class="form-control" name="title">
                    </div>
                    <div class="form-group">
                        <label>Subtitle *</label>
                        <textarea class="form-control" name="subtitle" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Background Image</label>
                        <input type="file" class="form-control" name="background_image" accept="image/*">
                        <div id="backgroundImagePreview"></div>
                    </div>
                    <div class="form-group">
                        <label>Brochure (PDF)</label>
                        <input type="file" class="form-control" name="brochure" accept="application/pdf">
                        <div id="brochurePreview"></div>
                    </div>
                    <div class="form-group">
                        <label>Description *</label>
                        <textarea class="form-control" name="description" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Description Image</label>
                        <input type="file" class="form-control" name="description_image" accept="image/*">
                        <div id="descriptionImagePreview"></div>
                    </div>
                    <div class="form-group">
                        <label>Description Summary *</label>
                        <textarea class="form-control" name="description_summary" rows="5"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Bank *</label>
                        <input type="text" class="form-control" name="bank">
                    </div>
                    <div class="form-group">
                        <label>Account Name *</label>
                        <input type="text" class="form-control" name="account_name">
                    </div>
                    <div class="form-group">
                        <label>Account Number *</label>
                        <input type="text" class="form-control" name="account_number">
                    </div>
                    <div class="form-group">
                        <label class="mb-2 fw-semibold">Sidebar Menu Visibility</label>
                        <div class="border rounded p-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="show_digital_products" id="show_digital_products" value="1">
                                <label class="form-check-label" for="show_digital_products">Show Digital Products</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="show_games" id="show_games" value="1">
                                <label class="form-check-label" for="show_games">Show Games</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="show_equipments" id="show_equipments" value="1">
                                <label class="form-check-label" for="show_equipments">Show Equipments</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="show_articles" id="show_articles" value="1">
                                <label class="form-check-label" for="show_articles">Show Articles</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="mb-3">Social Media</label>
                        <div id="socialMediaContainer"></div>
                        <div id="deletedSocialMedia"></div>
                        <button type="button" class="btn btn-primary btn-sm" id="addSocialMedia">
                            <i class="fas fa-plus"></i> Add Social Media Account
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('script')
<script>
    var socialMediaIndex = 0;

    $(document).ready(function () {
        $('#dataTable').DataTable({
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
            ajax: "{{ route('admin.setting.index') }}",
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'align-middle text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'email', name: 'email', className: 'align-middle' },
                { data: 'phone_number', name: 'phone_number', className: 'align-middle' },
                { data: 'address', name: 'address', className: 'align-middle' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    function createSocialMediaRow(index, data) {
        var id = data ? data.id : '';
        var name = data ? data.name : '';
        var url = data ? data.url : '';
        var iconUrl = data ? (data.icon_url || '') : '';

        var html = '<div class="social-media-item border p-3 mb-3" data-index="' + index + '">';
        html += '<input type="hidden" name="social_media[' + index + '][id]" value="' + id + '">';
        html += '<div class="form-group mb-3">';
        html += '<label>Name *</label>';
        html += '<input type="text" class="form-control" name="social_media[' + index + '][name]" value="' + name + '">';
        html += '<div class="invalid-feedback"></div>';
        html += '</div>';
        html += '<div class="form-group mb-3">';
        html += '<label>URL *</label>';
        html += '<input type="text" class="form-control" name="social_media[' + index + '][url]" value="' + url + '">';
        html += '<div class="invalid-feedback"></div>';
        html += '</div>';
        html += '<div class="form-group mb-3">';
        html += '<label>Icon (1:1 Ratio)' + (id ? '' : ' *') + '</label>';
        html += '<input type="file" class="form-control social-media-icon-input" name="social_media[' + index + '][icon]" accept="image/*" data-index="' + index + '">';
        html += '<small class="text-muted">Image must be square (1:1 aspect ratio). Accepted formats: JPG, PNG, GIF, WEBP, SVG. Max: 2MB</small>';
        html += '<div class="invalid-feedback"></div>';
        html += '</div>';
        html += '<div id="smIconPreview_' + index + '" class="mb-3">';
        if (iconUrl) {
            html += '<img src="' + iconUrl + '" width="80" height="80" style="object-fit: cover;">';
        }
        html += '</div>';
        html += '<button type="button" class="btn btn-danger btn-sm remove-social-media" data-index="' + index + '" data-id="' + id + '">Delete</button>';
        html += '</div>';

        return html;
    }

    $('#addSocialMedia').on('click', function () {
        var html = createSocialMediaRow(socialMediaIndex, null);
        $('#socialMediaContainer').append(html);
        socialMediaIndex++;
    });

    $(document).on('change', '.social-media-icon-input', function (e) {
        var index = $(this).data('index');
        var file = e.target.files[0];

        if (!file) return;

        if (!file.type.match('image.*')) {
            Swal.fire({ icon: 'error', title: 'Invalid File', text: 'Please select an image file.' });
            $(this).val('');
            return;
        }

        if (file.size > 2048 * 1024) {
            Swal.fire({ icon: 'error', title: 'File Too Large', text: 'Image size must not exceed 2MB.' });
            $(this).val('');
            return;
        }

        var reader = new FileReader();
        reader.onload = function (e) {
            var img = new Image();
            img.onload = function () {
                if (this.width !== this.height) {
                    Swal.fire({ icon: 'error', title: 'Invalid Aspect Ratio', text: 'Icon must be a square image (1:1 aspect ratio).' });
                    $('[data-index="' + index + '"].social-media-icon-input').val('');
                    $('#smIconPreview_' + index).html('');
                    return;
                }
                $('#smIconPreview_' + index).html('<img src="' + e.target.result + '" width="80" height="80" style="object-fit: cover;">');
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '.remove-social-media', function () {
        var id = $(this).data('id');

        if (id) {
            $('#deletedSocialMedia').append('<input type="hidden" name="deleted_social_media[]" value="' + id + '">');
        }

        $(this).closest('.social-media-item').remove();
    });

    $('#editForm input[name="background_image"]').on('change', function (e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#backgroundImagePreview').html('<img src="' + e.target.result + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
            };
            reader.readAsDataURL(file);
        }
    });

    $('#editForm input[name="description_image"]').on('change', function (e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#descriptionImagePreview').html('<img src="' + e.target.result + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
            };
            reader.readAsDataURL(file);
        }
    });

    $('#editForm input[name="brochure"]').on('change', function (e) {
        var file = e.target.files[0];
        if (file) {
            $('#brochurePreview').html('<div style="margin-top: 10px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;"><i class="bi bi-file-pdf-fill text-danger"></i> <strong>' + file.name + '</strong> (' + (file.size / 1024).toFixed(2) + ' KB)</div>');
        }
    });

    $(document).on('click', '.edit', function () {
        $.LoadingOverlay("show");

        var id = $(this).data('id');

        $('#socialMediaContainer').empty();
        $('#deletedSocialMedia').empty();
        $('#backgroundImagePreview').html('');
        $('#descriptionImagePreview').html('');
        $('#brochurePreview').html('');
        socialMediaIndex = 0;

        $.ajax({
            url: "{{ route('admin.setting.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="email"]').val(data.email);
                $('#editForm [name="phone_number"]').val(data.phone_number);
                $('#editForm [name="address"]').val(data.address);
                $('#editForm [name="map_url"]').val(data.map_url);
                $('#editForm [name="title"]').val(data.title);
                $('#editForm [name="subtitle"]').val(data.subtitle);
                $('#editForm [name="description"]').val(data.description);
                $('#editForm [name="description_summary"]').val(data.description_summary);
                $('#editForm [name="bank"]').val(data.bank);
                $('#editForm [name="account_name"]').val(data.account_name);
                $('#editForm [name="account_number"]').val(data.account_number);

                $('#show_digital_products').prop('checked', data.show_digital_products == 1);
                $('#show_games').prop('checked', data.show_games == 1);
                $('#show_equipments').prop('checked', data.show_equipments == 1);
                $('#show_articles').prop('checked', data.show_articles == 1);

                if (data.background_image) {
                    $('#backgroundImagePreview').html('<img src="/storage/' + data.background_image + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
                }

                if (data.description_image) {
                    $('#descriptionImagePreview').html('<img src="/storage/' + data.description_image + '" style="max-width: 100%; max-height: 300px; margin-top: 10px;">');
                }

                if (data.brochure) {
                    var fileName = data.brochure.split('/').pop();
                    $('#brochurePreview').html('<div style="margin-top: 10px; padding: 10px; background-color: #f8f9fa; border-radius: 5px;"><i class="bi bi-file-pdf-fill text-danger"></i> <strong>' + fileName + '</strong></div>');
                }

                if (data.social_media && data.social_media.length > 0) {
                    $.each(data.social_media, function (i, sm) {
                        var html = createSocialMediaRow(socialMediaIndex, sm);
                        $('#socialMediaContainer').append(html);
                        socialMediaIndex++;
                    });
                }

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to load setting data.',
                });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        var formData = new FormData(this);
        var id = $(this).attr('data-bs-id');

        $.ajax({
            url: "{{ route('admin.setting.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay("hide");
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!' });
                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                }
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '';
                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + '\n';
                    });
                    Swal.fire({ icon: 'error', title: 'Error!', text: errorMessage });
                }
            }
        });

        setTimeout(function () {
            $.LoadingOverlay("hide");
        }, 10000);
    });

    var editModalEl = document.getElementById('editModal');
    if (editModalEl) {
        editModalEl.addEventListener('hidden.bs.modal', function () {
            var form = document.getElementById('editForm');
            form.reset();
            form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
            document.getElementById('socialMediaContainer').innerHTML = '';
            document.getElementById('deletedSocialMedia').innerHTML = '';
            document.getElementById('backgroundImagePreview').innerHTML = '';
            document.getElementById('descriptionImagePreview').innerHTML = '';
            document.getElementById('brochurePreview').innerHTML = '';
            socialMediaIndex = 0;
        });
    }
</script>
@endpush