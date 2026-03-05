@extends('layouts.admin')
@section('title', 'Game')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Game</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">game</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
        <div class="card-content">
            <div class="card-header">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fas fa-plus"></i> Create</button>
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
<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create</h5>
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="createForm" enctype="multipart/form-data" autocomplete="off">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" class="form-control" name="name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Description *</label>
                        <textarea id="createDescription" class="form-control" name="description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Summary *</label>
                        <textarea class="form-control" name="summary" rows="5" placeholder="Short summary of this product"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Image *</label>
                        <div id="createDropzone" class="dropzone"></div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Download URL *</label>
                        <input type="text" class="form-control" name="download_url">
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

                    <div class="form-group">
                        <label>YouTube Video URLs (Optional)</label>
                        <div id="createVideoInputs">
                            <div class="mb-2 video-url-item d-flex gap-2">
                                <input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">
                                <button type="button" class="btn btn-danger btn-sm remove-video-input" style="min-width: 80px;">Delete</button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-primary btn-sm add-video-input">Add Video URL</button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Equipments (Optional)</label>
                        <select class="" name="equipment_ids[]" id="createEquipments" multiple>
                            @foreach ($equipments as $equipment)
                                <option value="{{ $equipment->id }}">{{ $equipment->name }} (Rp {{ number_format($equipment->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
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

<div class="modal fade" id="editModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit</h5>
                <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" data-bs-id="" enctype="multipart/form-data" autocomplete="off">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Name *</label>
                        <input type="text" class="form-control" name="name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Description *</label>
                        <textarea id="editDescription" class="form-control" name="description"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Summary *</label>
                        <textarea class="form-control" name="summary" rows="5" placeholder="Short summary of this product"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Image</label>
                        <div id="editDropzone" class="dropzone"></div>
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP, SVG (Max: 2MB)</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Download URL *</label>
                        <input type="text" class="form-control" name="download_url">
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

                    <div class="form-group">
                        <label>YouTube Video URLs (Optional)</label>
                        <div id="editVideoInputs">
                            <div class="mb-2 video-url-item d-flex gap-2">
                                <input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">
                                <button type="button" class="btn btn-danger btn-sm remove-video-input-edit" style="min-width: 80px;">Delete</button>
                            </div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-primary btn-sm add-video-input-edit">Add Video URL</button>
                        </div>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Equipments (Optional)</label>
                        <select class="" name="equipment_ids[]" id="editEquipments" multiple>
                            @foreach ($equipments as $equipment)
                                <option value="{{ $equipment->id }}">{{ $equipment->name }} (Rp {{ number_format($equipment->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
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
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.default.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<script>
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    Dropzone.autoDiscover = false;
    var createDropzone;
    var editDropzone;
    var createTomSelect;
    var editTomSelect;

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

    function videoInputHtml(removeClass, value) {
        value = value || '';
        return '<div class="mb-2 video-url-item d-flex gap-2">' +
            '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=..." value="' + value + '">' +
            '<button type="button" class="btn btn-danger btn-sm ' + removeClass + '" style="min-width: 80px;">Delete</button>' +
            '</div>';
    }

    function resetModal(formId, descriptionId, dropzone, priceDisplayId, priceHiddenId, tomSelectInstance, removeClass, videoContainerId) {
        var form = document.getElementById(formId);
        form.reset();
        $(form).find('.invalid-feedback').each(function () {
            $(this).text('').hide();
        });
        clearPrice(priceDisplayId, priceHiddenId);
        TinyMCEConfig.reset(descriptionId);
        dropzone.removeAllFiles();
        $('#' + videoContainerId).html(videoInputHtml(removeClass));
        if (tomSelectInstance) {
            tomSelectInstance.clear();
        }
    }

    function createDropzoneInstance(elementId, options) {
        options = options || {};
        return new Dropzone('#' + elementId, Object.assign({
            url: '#',
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            maxFiles: 10,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            dictDefaultMessage: 'Drop files here or click to upload',
        }, options));
    }

    function initTomSelects() {
        createTomSelect = new TomSelect('#createEquipments', {
            plugins: ['remove_button'],
            placeholder: 'Select equipments...',
            allowEmptyOption: false,
        });

        editTomSelect = new TomSelect('#editEquipments', {
            plugins: ['remove_button'],
            placeholder: 'Select equipments...',
            allowEmptyOption: false,
        });
    }

    function showValidationErrors(formSelector, errors) {
        $.each(errors, function (key, value) {
            var input = $(formSelector + ' [name="' + key + '"]');
            var feedback = input.siblings('.invalid-feedback');
            if (!feedback.length) feedback = input.parent().siblings('.invalid-feedback');
            feedback.text(value[0]).css('display', 'block');
        });
        Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Please check the form and try again.' });
    }

    function handleAjaxError(xhr, formSelector) {
        $.LoadingOverlay('hide');
        if (xhr.status === 422) {
            showValidationErrors(formSelector, xhr.responseJSON.errors);
        } else {
            Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred. Please try again.' });
        }
    }

    $(document).ready(function () {
        TinyMCEConfig.init('#createDescription', 'default');
        TinyMCEConfig.init('#editDescription', 'default');

        bindPrice('createPrice', 'createPriceValue');
        bindPrice('editPrice', 'editPriceValue');

        initTomSelects();

        $(document).on('click', '.add-video-input', function () {
            $('#createVideoInputs').append(videoInputHtml('remove-video-input'));
        });

        $(document).on('click', '.remove-video-input', function () {
            var container = $('#createVideoInputs');
            if (container.find('.video-url-item').length === 1) {
                $(this).siblings('input').val('');
            } else {
                $(this).closest('.video-url-item').remove();
            }
        });

        $(document).on('click', '.add-video-input-edit', function () {
            $('#editVideoInputs').append(videoInputHtml('remove-video-input-edit'));
        });

        $(document).on('click', '.remove-video-input-edit', function () {
            var container = $('#editVideoInputs');
            if (container.find('.video-url-item').length === 1) {
                $(this).siblings('input').val('');
            } else {
                $(this).closest('.video-url-item').remove();
            }
        });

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
            ajax: "{{ route('admin.game.index') }}",
            columns: [
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: 'align-middle text-center',
                    render: function (data, type, row, meta) { return meta.row + 1; }
                },
                { data: 'thumbnail', name: 'thumbnail', className: 'align-middle' },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'summary', name: 'summary', className: 'align-middle' },
                { data: 'price', name: 'price', className: 'align-middle text-center' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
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
        $(this).find('.invalid-feedback').text('');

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
            url: "{{ route('admin.game.store') }}",
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay('hide');
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Game created successfully!' });
                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue', createTomSelect, 'remove-video-input', 'createVideoInputs');
                }
            },
            error: function (xhr) { handleAjaxError(xhr, '#createForm'); }
        });

        setTimeout(function () { $.LoadingOverlay('hide'); }, 10000);
    });

    $(document).on('click', '.edit', function () {
        $.LoadingOverlay('show');
        window.deletedImageIds = [];

        var id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.game.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="summary"]').val(data.summary);
                $('#editForm [name="download_url"]').val(data.download_url);
                setPrice('editPrice', 'editPriceValue', data.price);
                TinyMCEConfig.setContent('editDescription', data.description);

                editDropzone.removeAllFiles();
                if (data.images_data && data.images_data.length) {
                    data.images_data.forEach(function (image) {
                        fetch(image.url)
                            .then(function (res) { return res.blob(); })
                            .then(function (blob) {
                                var file = new File([blob], image.name, { type: blob.type });
                                file.imageId = image.id;
                                file.accepted = true;
                                editDropzone.emit('addedfile', file);
                                editDropzone.emit('thumbnail', file, image.url);
                                editDropzone.emit('complete', file);
                                editDropzone.files.push(file);
                            })
                            .catch(function () {
                                var mockFile = { name: image.name, size: image.size, accepted: true, imageId: image.id };
                                editDropzone.emit('addedfile', mockFile);
                                editDropzone.emit('thumbnail', mockFile, image.url);
                                editDropzone.emit('complete', mockFile);
                                editDropzone.files.push(mockFile);
                            });
                    });
                }

                $('#editVideoInputs').empty();
                if (data.videos_data && data.videos_data.length) {
                    data.videos_data.forEach(function (video) {
                        $('#editVideoInputs').append(videoInputHtml('remove-video-input-edit', video.url));
                    });
                } else {
                    $('#editVideoInputs').html(videoInputHtml('remove-video-input-edit'));
                }

                editTomSelect.clear();
                if (data.equipment_ids && data.equipment_ids.length) {
                    data.equipment_ids.forEach(function (eqId) {
                        editTomSelect.addItem(String(eqId));
                    });
                }

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay('hide');
            },
            error: function () {
                $.LoadingOverlay('hide');
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load Game data.' });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay('show');
        $(this).find('.invalid-feedback').text('');

        var deletedIds = window.deletedImageIds || [];
        var existingCount = editDropzone.files.filter(function (f) { return f.imageId && !deletedIds.includes(f.imageId); }).length;
        var newFiles = editDropzone.files.filter(function (f) { return !f.imageId; });

        if (existingCount + newFiles.length < 1) {
            $.LoadingOverlay('hide');
            Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Game must have at least one image.' });
            return false;
        }

        TinyMCEConfig.save('editDescription');

        var formData = new FormData(this);
        var id = $(this).attr('data-bs-id');

        newFiles.forEach(function (file) { formData.append('images[]', file); });
        deletedIds.forEach(function (imageId) { formData.append('deleted_images[]', imageId); });

        $.ajax({
            url: "{{ route('admin.game.update', ':id') }}".replace(':id', id),
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay('hide');
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Game updated successfully!' });
                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    window.deletedImageIds = [];
                }
            },
            error: function (xhr) { handleAjaxError(xhr, '#editForm'); }
        });

        setTimeout(function () { $.LoadingOverlay('hide'); }, 10000);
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
                    url: "{{ route('admin.game.destroy', ':id') }}".replace(':id', id),
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (response) {
                        $.LoadingOverlay('hide');
                        if (response.success) {
                            Swal.fire('Success!', response.message || 'Game deleted successfully.', 'success');
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
                        }
                    },
                    error: function () {
                        $.LoadingOverlay('hide');
                        Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
                    }
                });
            }
        });
    });

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue', createTomSelect, 'remove-video-input', 'createVideoInputs');
    });

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        resetModal('editForm', 'editDescription', editDropzone, 'editPrice', 'editPriceValue', editTomSelect, 'remove-video-input-edit', 'editVideoInputs');
    });
</script>
@endpush