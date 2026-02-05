@extends('layouts.admin')
@section('title', 'Digital Product')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Digital Product</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">digital-product</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
        <div class="card-content">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="fas fa-plus"></i> Create
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTable" class="table table-lg">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Thumbnail</th>
                                <th>Name</th>
                                <th>Summary</th>
                                <th>Price</th>
                                <th>Format</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('modal')
<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter product name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Format *</label>
                        <select class="form-select select2" name="format_id">
                            <option value="">Select Format</option>
                            @foreach($formats as $format)
                                <option value="{{ $format->id }}">{{ $format->extension }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Price *</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control price-input" id="createPrice" name="price_display" placeholder="0" autocomplete="off">
                            <input type="hidden" name="price" id="createPriceValue">
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Description *</label>
                        <textarea id="createDescription" class="form-control" name="description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Summary *</label>
                        <textarea class="form-control" name="summary" rows="3" placeholder="Short summary of this product"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Images *</label>
                        <div id="createDropzone" class="dropzone"></div>
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP, SVG (Max: 2MB)</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Download URL *</label>
                        <input type="text" class="form-control" name="download_url" placeholder="https://example.com/download">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Embed URL</label>
                        <input type="text" class="form-control" name="embed_url" placeholder="https://example.com/product">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" data-bs-id="" enctype="multipart/form-data" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter product name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Format *</label>
                        <select class="form-select select2" name="format_id">
                            <option value="">Select Format</option>
                            @foreach($formats as $format)
                                <option value="{{ $format->id }}">{{ $format->extension }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Price *</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control price-input" id="editPrice" name="price_display" placeholder="0" autocomplete="off">
                            <input type="hidden" name="price" id="editPriceValue">
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Description *</label>
                        <textarea id="editDescription" class="form-control" name="description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Summary *</label>
                        <textarea class="form-control" name="summary" rows="3" placeholder="Short summary of this product"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Images</label>
                        <div id="editDropzone" class="dropzone"></div>
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP, SVG (Max: 2MB)</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Download URL *</label>
                        <input type="text" class="form-control" name="download_url" placeholder="https://example.com/download">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Embed URL</label>
                        <input type="text" class="form-control" name="embed_url" placeholder="https://example.com/product">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    Dropzone.autoDiscover = false;
    var createDropzone;
    var editDropzone;

    function formatRupiah(value) {
        var num = value.replace(/\D/g, '');
        return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function bindPrice(displayId, hiddenId) {
        $('#' + displayId).on('keyup', function () {
            var formatted = formatRupiah($(this).val());
            $(this).val(formatted);
            $('#' + hiddenId).val(formatted.replace(/\./g, ''));
        });
    }

    function setPrice(displayId, hiddenId, value) {
        var formatted = formatRupiah(String(value));
        $('#' + displayId).val(formatted);
        $('#' + hiddenId).val(String(value));
    }

    function clearPrice(displayId, hiddenId) {
        $('#' + displayId).val('');
        $('#' + hiddenId).val('');
    }

    function createDropzoneInstance(elementId, options = {}) {
        return new Dropzone('#' + elementId, {
            url: '#',
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            maxFiles: 10,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            dictDefaultMessage: 'Drop files here or click to upload',
            ...options
        });
    }

    function loadImagesIntoDropzone(dropzone, imagesData) {
        if (!imagesData || !imagesData.length) return;

        imagesData.forEach(function (image) {
            fetch(image.url)
                .then(function (res) { return res.blob(); })
                .then(function (blob) {
                    var file = new File([blob], image.name, { type: blob.type });
                    file.imageId = image.id;
                    file.accepted = true;
                    dropzone.emit('addedfile', file);
                    dropzone.emit('thumbnail', file, image.url);
                    dropzone.emit('complete', file);
                    dropzone.files.push(file);
                })
                .catch(function () {
                    var mockFile = { name: image.name, size: image.size, accepted: true, imageId: image.id };
                    dropzone.emit('addedfile', mockFile);
                    dropzone.emit('thumbnail', mockFile, image.url);
                    dropzone.emit('complete', mockFile);
                    dropzone.files.push(mockFile);
                });
        });
    }

    function showValidationErrors(formSelector, errors) {
        $.each(errors, function (key, value) {
            var input = $(formSelector + ' [name="' + key + '"]');
            input.addClass('is-invalid');
            var feedback = input.siblings('.invalid-feedback');
            if (!feedback.length) feedback = input.parent().siblings('.invalid-feedback');
            if (!feedback.length) feedback = input.closest('.form-group').find('.invalid-feedback');
            feedback.text(value[0]).show();
        });

        Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Please check the form and try again.' });
    }

    function handleAjaxError(xhr, formSelector) {
        $.LoadingOverlay('hide');
        if (xhr.status === 422) {
            showValidationErrors(formSelector, xhr.responseJSON.errors);
        } else {
            Swal.fire({ icon: 'error', title: 'Error!', text: xhr.responseJSON?.message || 'An error occurred. Please try again.' });
        }
    }

    function resetModal(formId, descriptionId, dropzone, priceDisplayId, priceHiddenId) {
        var form = document.getElementById(formId);
        form.reset();
        $(form).find('.invalid-feedback').each(function () { $(this).text('').hide(); });
        $(form).find('.is-invalid').removeClass('is-invalid');
        clearPrice(priceDisplayId, priceHiddenId);
        TinyMCEConfig.reset(descriptionId);
        dropzone.removeAllFiles();
    }

    $(document).ready(function () {
        TinyMCEConfig.init('#createDescription', 'default');
        TinyMCEConfig.init('#editDescription', 'default');

        bindPrice('createPrice', 'createPriceValue');
        bindPrice('editPrice', 'editPriceValue');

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
            ajax: "{{ route('admin.digital-product.index') }}",
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'align-middle text-center',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 'thumbnail', name: 'thumbnail', className: 'align-middle text-center', orderable: false, searchable: false },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'summary', name: 'summary', className: 'align-middle' },
                { data: 'price', name: 'price', className: 'align-middle text-center' },
                { data: 'format', name: 'format.name', className: 'align-middle text-center' },
                { data: 'action', name: 'action', className: 'align-middle text-center', orderable: false, searchable: false }
            ]
        });

        createDropzone = createDropzoneInstance('createDropzone');

        editDropzone = createDropzoneInstance('editDropzone', {
            init: function () {
                this.on('removedfile', function (file) {
                    if (file.imageId) {
                        window.deletedImageIds = window.deletedImageIds || [];
                        window.deletedImageIds.push(file.imageId);
                    }
                });
            }
        });
    });

    $('#createForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay('show');
        $(this).find('.invalid-feedback').text('').hide();
        $(this).find('.is-invalid').removeClass('is-invalid');

        var files = createDropzone.getAcceptedFiles();
        if (!files.length) {
            $.LoadingOverlay('hide');
            Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Please upload at least one image.' });
            return false;
        }

        TinyMCEConfig.save('createDescription');

        var formData = new FormData(this);
        files.forEach(function (file) { formData.append('images[]', file); });

        $.ajax({
            url: "{{ route('admin.digital-product.store') }}",
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay('hide');
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Digital Product created successfully!', timer: 2000, showConfirmButton: false });
                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue');
                }
            },
            error: function (xhr) { handleAjaxError(xhr, '#createForm'); }
        });
    });

    $(document).on('click', '.edit', function () {
        $.LoadingOverlay('show');
        window.deletedImageIds = [];

        var id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.digital-product.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="format_id"]').val(data.format_id);
                $('#editForm [name="summary"]').val(data.summary);
                $('#editForm [name="download_url"]').val(data.download_url);
                $('#editForm [name="embed_url"]').val(data.embed_url);
                setPrice('editPrice', 'editPriceValue', data.price);
                TinyMCEConfig.setContent('editDescription', data.description);

                editDropzone.removeAllFiles();
                loadImagesIntoDropzone(editDropzone, data.images_data);

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay('hide');
            },
            error: function (xhr) {
                $.LoadingOverlay('hide');
                Swal.fire({ icon: 'error', title: 'Error!', text: xhr.responseJSON?.message || 'Failed to load Digital Product data.' });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay('show');
        $(this).find('.invalid-feedback').text('').hide();
        $(this).find('.is-invalid').removeClass('is-invalid');

        var deletedIds = window.deletedImageIds || [];
        var existingCount = editDropzone.files.filter(function (f) { return f.imageId && !deletedIds.includes(f.imageId); }).length;
        var newFiles = editDropzone.files.filter(function (f) { return !f.imageId; });

        if (existingCount + newFiles.length < 1) {
            $.LoadingOverlay('hide');
            Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Digital Product must have at least one image.' });
            return false;
        }

        TinyMCEConfig.save('editDescription');

        var formData = new FormData(this);
        var id = $(this).attr('data-bs-id');

        newFiles.forEach(function (file) { formData.append('images[]', file); });
        deletedIds.forEach(function (imageId) { formData.append('deleted_images[]', imageId); });

        $.ajax({
            url: "{{ route('admin.digital-product.update', ':id') }}".replace(':id', id),
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay('hide');
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Digital Product updated successfully!', timer: 2000, showConfirmButton: false });
                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    window.deletedImageIds = [];
                }
            },
            error: function (xhr) { handleAjaxError(xhr, '#editForm'); }
        });
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete "' + name + '"? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete!',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.LoadingOverlay('show');
                $.ajax({
                    url: "{{ route('admin.digital-product.destroy', ':id') }}".replace(':id', id),
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (response) {
                        $.LoadingOverlay('hide');
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message || 'Digital Product deleted successfully.', timer: 2000, showConfirmButton: false });
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred. Please try again.' });
                        }
                    },
                    error: function (xhr) {
                        $.LoadingOverlay('hide');
                        Swal.fire({ icon: 'error', title: 'Error!', text: xhr.responseJSON?.message || 'An error occurred. Please try again.' });
                    }
                });
            }
        });
    });

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue');
    });

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        resetModal('editForm', 'editDescription', editDropzone, 'editPrice', 'editPriceValue');
        window.deletedImageIds = [];
    });
</script>
@endpush