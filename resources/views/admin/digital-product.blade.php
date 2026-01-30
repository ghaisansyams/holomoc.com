@extends('layouts.admin')
@section('title', 'Digital Product')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Digital Product</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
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
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP (Max: 2MB)</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Download URL *</label>
                        <input type="text" class="form-control" name="download_url" placeholder="https://example.com/download">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Embed URL *</label>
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
                        <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP (Max: 2MB)</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Download URL *</label>
                        <input type="text" class="form-control" name="download_url" placeholder="https://example.com/download">
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Embed URL *</label>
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

    function formatRupiah(angka, prefix = '') {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? prefix + rupiah : '');
    }

    function getNumericValue(formattedValue) {
        return formattedValue.replace(/\./g, '').replace(/,/g, '');
    }

    $(document).ready(function () {
        TinyMCEConfig.init('#createDescription', 'default');
        TinyMCEConfig.init('#editDescription', 'default');

        $('#createPrice').on('keyup', function(e) {
            var value = $(this).val();
            $(this).val(formatRupiah(value));
            $('#createPriceValue').val(getNumericValue($(this).val()));
        });

        $('#editPrice').on('keyup', function(e) {
            var value = $(this).val();
            $(this).val(formatRupiah(value));
            $('#editPriceValue').val(getNumericValue($(this).val()));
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

        createDropzone = new Dropzone("#createDropzone", {
            url: "#",
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            maxFiles: 10,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            dictDefaultMessage: "Drop files here or click to upload",
        });

        editDropzone = new Dropzone("#editDropzone", {
            url: "#",
            autoProcessQueue: false,
            uploadMultiple: true,
            parallelUploads: 10,
            maxFiles: 10,
            acceptedFiles: 'image/*',
            addRemoveLinks: true,
            dictDefaultMessage: "Drop files here or click to upload",
            init: function() {
                this.on("removedfile", function(file) {
                    if (file.imageId) {
                        if (!window.deletedImageIds) {
                            window.deletedImageIds = [];
                        }
                        window.deletedImageIds.push(file.imageId);
                    }
                });
            }
        });
    });

    $('#createForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('').hide();
        $(this).find('.is-invalid').removeClass('is-invalid');

        var files = createDropzone.getAcceptedFiles();
        if (files.length === 0) {
            $.LoadingOverlay("hide");
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: 'Please upload at least one image.',
            });
            return false;
        }

        TinyMCEConfig.save('createDescription');

        var formData = new FormData(this);
        
        for (var i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }

        $.ajax({
            url: "{{ route('admin.digital-product.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay("hide");
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Digital Product created successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    $('#createForm')[0].reset();
                    $('#createPrice').val('');
                    $('#createPriceValue').val('');
                    TinyMCEConfig.reset('createDescription');
                    createDropzone.removeAllFiles();
                }
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function (key, value) {
                        var input = $('#createForm [name="' + key + '"]');
                        input.addClass('is-invalid');
                        var feedback = input.siblings('.invalid-feedback');
                        if (feedback.length === 0) {
                            feedback = input.parent().siblings('.invalid-feedback');
                        }
                        if (feedback.length === 0) {
                            feedback = input.closest('.form-group').find('.invalid-feedback');
                        }
                        feedback.text(value[0]).show();
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error!',
                        text: 'Please check the form and try again.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'An error occurred. Please try again.',
                    });
                }
            }
        });
    });

    $(document).on('click', '.edit', function () {
        $.LoadingOverlay("show");
        
        window.deletedImageIds = [];
        
        const id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.digital-product.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="format_id"]').val(data.format_id);
                
                var priceFormatted = formatRupiah(data.price.toString());
                $('#editPrice').val(priceFormatted);
                $('#editPriceValue').val(data.price);
                
                $('#editForm [name="summary"]').val(data.summary);
                $('#editForm [name="download_url"]').val(data.download_url);
                $('#editForm [name="embed_url"]').val(data.embed_url);
                
                TinyMCEConfig.setContent('editDescription', data.description);

                editDropzone.removeAllFiles();

                if (data.images_data && data.images_data.length > 0) {
                    data.images_data.forEach(function(image) {
                        fetch(image.url)
                            .then(res => res.blob())
                            .then(blob => {
                                var file = new File([blob], image.name, { type: blob.type });
                                file.imageId = image.id;
                                file.accepted = true;
                                
                                editDropzone.emit("addedfile", file);
                                editDropzone.emit("thumbnail", file, image.url);
                                editDropzone.emit("complete", file);
                                
                                editDropzone.files.push(file);
                            })
                            .catch(err => {
                                console.error('Error loading image:', err);
                                var mockFile = { 
                                    name: image.name, 
                                    size: image.size,
                                    accepted: true,
                                    imageId: image.id
                                };
                                
                                editDropzone.emit("addedfile", mockFile);
                                editDropzone.emit("thumbnail", mockFile, image.url);
                                editDropzone.emit("complete", mockFile);
                                editDropzone.files.push(mockFile);
                            });
                    });
                }

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay("hide");
            },
            error: function(xhr) {
                $.LoadingOverlay("hide");
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to load Digital Product data.',
                });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('').hide();
        $(this).find('.is-invalid').removeClass('is-invalid');

        var allFiles = editDropzone.files;
        var deletedIds = window.deletedImageIds || [];
        
        var remainingExistingImages = allFiles.filter(file => {
            return file.imageId && !deletedIds.includes(file.imageId);
        });
        
        var newImages = allFiles.filter(file => !file.imageId);
        
        var totalImages = remainingExistingImages.length + newImages.length;
        
        if (totalImages < 1) {
            $.LoadingOverlay("hide");
            Swal.fire({
                icon: 'error',
                title: 'Validation Error!',
                text: 'Digital Product must have at least one image.',
            });
            return false;
        }

        TinyMCEConfig.save('editDescription');

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        var files = editDropzone.getAcceptedFiles();
        for (var i = 0; i < files.length; i++) {
            if (!files[i].imageId) {
                formData.append('images[]', files[i]);
            }
        }

        if (window.deletedImageIds && window.deletedImageIds.length > 0) {
            window.deletedImageIds.forEach(function(imageId) {
                formData.append('deleted_images[]', imageId);
            });
        }

        $.ajax({
            url: "{{ route('admin.digital-product.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                $.LoadingOverlay("hide");
                
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Digital Product updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    
                    window.deletedImageIds = [];
                }
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function (key, value) {
                        var input = $('#editForm [name="' + key + '"]');
                        input.addClass('is-invalid');
                        var feedback = input.siblings('.invalid-feedback');
                        if (feedback.length === 0) {
                            feedback = input.parent().siblings('.invalid-feedback');
                        }
                        if (feedback.length === 0) {
                            feedback = input.closest('.form-group').find('.invalid-feedback');
                        }
                        feedback.text(value[0]).show();
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error!',
                        text: 'Please check the form and try again.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'An error occurred. Please try again.',
                    });
                }
            }
        });
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var deleteUrl = "{{ route('admin.digital-product.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            html: 'Are you sure you want to delete <strong>"' + name + '"</strong>?<br>This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-trash"></i> Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.LoadingOverlay("show");
                
                $.ajax({
                    url: deleteUrl,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        $.LoadingOverlay("hide");
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message || 'Digital Product deleted successfully.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'An error occurred. Please try again.',
                            });
                        }
                    },
                    error: function (xhr) {
                        $.LoadingOverlay("hide");
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'An error occurred. Please try again.',
                        });
                    }
                });
            }
        });
    });

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm');
        form.reset();
        form.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
        form.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        $('#createPrice').val('');
        $('#createPriceValue').val('');
        TinyMCEConfig.reset('createDescription');
        createDropzone.removeAllFiles();
    });

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm');
        form.reset();
        form.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
        form.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        $('#editPrice').val('');
        $('#editPriceValue').val('');
        TinyMCEConfig.reset('editDescription');
        editDropzone.removeAllFiles();
        window.deletedImageIds = [];
    });
</script>
@endpush