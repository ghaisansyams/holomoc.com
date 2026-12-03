@extends('layouts.admin')
@section('title', 'Article')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Article</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">article</li>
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
                                <th>Status</th>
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
{{-- CREATE MODAL --}}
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
                        <textarea class="form-control" name="summary" rows="5" placeholder="Short summary of this article"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>SEO title <small class="text-muted">(optional, defaults to the article name)</small></label>
                        <input type="text" class="form-control" name="seo_title" maxlength="160">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group">
                        <label>SEO description <small class="text-muted">(optional, defaults to the summary)</small></label>
                        <textarea class="form-control" name="seo_description" rows="2" maxlength="320"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Image *</label>
                        <div id="createDropzone" class="dropzone"></div>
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
                        <label>Tags (Optional)</label>
                        <select id="createTags" name="tags[]" multiple placeholder="Select or type to create tag...">
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->name }}">{{ $tag->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Bisa pilih dari list atau ketik tag baru lalu tekan Enter</small>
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

{{-- EDIT MODAL --}}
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
                        <textarea class="form-control" name="summary" rows="5" placeholder="Short summary of this article"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>SEO title <small class="text-muted">(optional, defaults to the article name)</small></label>
                        <input type="text" class="form-control" name="seo_title" maxlength="160">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group">
                        <label>SEO description <small class="text-muted">(optional, defaults to the summary)</small></label>
                        <textarea class="form-control" name="seo_description" rows="2" maxlength="320"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group">
                        <label>Image</label>
                        <div id="editDropzone" class="dropzone"></div>
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP, SVG (Max: 2MB)</small>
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
                        <label>Tags (Optional)</label>
                        <select id="editTags" name="tags[]" multiple placeholder="Select or type to create tag...">
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->name }}">{{ $tag->name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Bisa pilih dari list atau ketik tag baru lalu tekan Enter</small>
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

    // Semua tag dari DB — untuk rebuild options saat reset modal
    var allTagOptions = @json($tags->map(fn($t) => ['value' => $t->name, 'text' => $t->name]));

    Dropzone.autoDiscover = false;
    var createDropzone;
    var editDropzone;
    var createTomSelect;
    var editTomSelect;

    function videoInputHtml(removeClass, value) {
        value = value || '';
        return '<div class="mb-2 video-url-item d-flex gap-2">' +
            '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=..." value="' + value + '">' +
            '<button type="button" class="btn btn-danger btn-sm ' + removeClass + '" style="min-width: 80px;">Delete</button>' +
            '</div>';
    }

    // Fix utama: clear() + clearOptions() + rebuild dari allTagOptions
    // persist:false menyebabkan options hilang setelah item di-deselect, makanya harus rebuild manual
    function resetTomSelect(instance) {
        instance.clear(true);
        instance.clearOptions();
        allTagOptions.forEach(function (opt) {
            instance.addOption(opt);
        });
        instance.refreshOptions(false);
    }

    function resetModal(formId, descriptionId, dropzone, tomSelectInstance, removeClass, videoContainerId) {
        var form = document.getElementById(formId);
        form.reset();
        $(form).find('.invalid-feedback').each(function () {
            $(this).text('').hide();
        });
        TinyMCEConfig.reset(descriptionId);
        dropzone.removeAllFiles();
        $('#' + videoContainerId).html(videoInputHtml(removeClass));
        if (tomSelectInstance) {
            resetTomSelect(tomSelectInstance);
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
        createTomSelect = new TomSelect('#createTags', {
            plugins: ['remove_button'],
            placeholder: 'Select or type to create tag...',
            create: true,
            createOnBlur: true,
            // persist:true agar options dari <select> HTML tidak ikut hilang saat user deselect
            persist: true,
            createFilter: function (input) {
                return input.trim().length > 0;
            },
        });

        editTomSelect = new TomSelect('#editTags', {
            plugins: ['remove_button'],
            placeholder: 'Select or type to create tag...',
            create: true,
            createOnBlur: true,
            persist: true,
            createFilter: function (input) {
                return input.trim().length > 0;
            },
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
            ajax: "{{ route('admin.article.index') }}",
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
                { data: 'article_status', name: 'article_status', className: 'align-middle text-center', orderable: false, searchable: false },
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
            url: "{{ route('admin.article.store') }}",
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay('hide');
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Article created successfully!' });
                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    resetModal('createForm', 'createDescription', createDropzone, createTomSelect, 'remove-video-input', 'createVideoInputs');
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
            url: "{{ route('admin.article.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="summary"]').val(data.summary);
                $('#editForm [name="seo_title"]').val(data.seo_title || '');
                $('#editForm [name="seo_description"]').val(data.seo_description || '');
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

                // Reset ke options awal dulu, baru set item milik artikel ini
                resetTomSelect(editTomSelect);
                if (data.tag_list && data.tag_list.length) {
                    data.tag_list.forEach(function (tag) {
                        if (!editTomSelect.options[tag.name]) {
                            editTomSelect.addOption({ value: tag.name, text: tag.name });
                        }
                        editTomSelect.addItem(tag.name, true);
                    });
                }

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay('hide');
            },
            error: function () {
                $.LoadingOverlay('hide');
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load Article data.' });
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
            Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Article must have at least one image.' });
            return false;
        }

        TinyMCEConfig.save('editDescription');

        var formData = new FormData(this);
        var id = $(this).attr('data-bs-id');

        newFiles.forEach(function (file) { formData.append('images[]', file); });
        deletedIds.forEach(function (imageId) { formData.append('deleted_images[]', imageId); });

        $.ajax({
            url: "{{ route('admin.article.update', ':id') }}".replace(':id', id),
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay('hide');
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Article updated successfully!' });
                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    window.deletedImageIds = [];
                }
            },
            error: function (xhr) { handleAjaxError(xhr, '#editForm'); }
        });

        setTimeout(function () { $.LoadingOverlay('hide'); }, 10000);
    });

    $(document).on('click', '.publish', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var currentStatus = parseInt($(this).data('status'));
        var newStatus = currentStatus === 1 ? 0 : 1;
        var actionLabel = currentStatus === 1 ? 'Unpublish' : 'Publish';
        var actionText = currentStatus === 1
            ? 'Article "' + name + '" akan disembunyikan dari publik.'
            : 'Article "' + name + '" akan ditampilkan ke publik.';

        Swal.fire({
            title: actionLabel + ' artikel ini?',
            text: actionText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: actionLabel + '!',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.LoadingOverlay('show');
                $.ajax({
                    url: "{{ route('admin.article.publish', ':id') }}".replace(':id', id),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        article_status: newStatus,
                    },
                    success: function (response) {
                        $.LoadingOverlay('hide');
                        if (response.success) {
                            Swal.fire('Success!', response.message || 'Status updated.', 'success');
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
                    url: "{{ route('admin.article.destroy', ':id') }}".replace(':id', id),
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (response) {
                        $.LoadingOverlay('hide');
                        if (response.success) {
                            Swal.fire('Success!', response.message || 'Article deleted successfully.', 'success');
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
        resetModal('createForm', 'createDescription', createDropzone, createTomSelect, 'remove-video-input', 'createVideoInputs');
    });

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        resetModal('editForm', 'editDescription', editDropzone, editTomSelect, 'remove-video-input-edit', 'editVideoInputs');
    });
</script>
@endpush