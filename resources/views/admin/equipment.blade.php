@extends('layouts.admin')
@section('title', 'Equipment')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Equipment</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">equipment</li>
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
              <label class="form-label">Price *</label>
              <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="text" class="form-control price-input" id="createPrice" name="price_display" placeholder="0" autocomplete="off">
                  <input type="hidden" name="price" id="createPriceValue">
              </div>
              <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Description *</label>
            <textarea id="createDescription" class="form-control" name="description"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Summary *</label>
            <textarea class="form-control" name="summary" rows="5" placeholder="Summary of this equipment"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Image *</label>
            <div id="createDropzone" class="dropzone"></div>
            <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP, SVG (Max: 2MB)</small>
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
              <label class="form-label">Price *</label>
              <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="text" class="form-control price-input" id="editPrice" name="price_display" placeholder="0" autocomplete="off">
                  <input type="hidden" name="price" id="editPriceValue">
              </div>
              <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Description *</label>
            <textarea id="editDescription" class="form-control" name="description"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Summary *</label>
            <textarea class="form-control" name="summary" rows="5" placeholder="Summary of this equipment"></textarea>
            <div class="invalid-feedback"></div>
          </div>

          <div class="form-group">
            <label>Image</label>
            <div id="editDropzone" class="dropzone"></div>
            <small class="text-muted">Accepted formats: JPG, PNG, GIF, WEBP, SVG (Max: 2MB). Leave empty to keep current images.</small>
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
            ajax: "{{ route('admin.equipment.index') }}",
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
                { data: 'thumbnail', name: 'thumbnail', className: 'align-middle' },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'summary', name: 'summary', className: 'align-middle' },
                { data: 'price', name: 'price', className: 'align-middle' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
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
            init: function () {
                this.on("removedfile", function (file) {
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

        $(this).find('.invalid-feedback').text('');

        var files = createDropzone.getAcceptedFiles();
        if (files.length === 0) {
            $.LoadingOverlay("hide");
            Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Please upload at least one image.' });
            return false;
        }

        TinyMCEConfig.save('createDescription');

        var formData = new FormData(this);
        for (var i = 0; i < files.length; i++) {
            formData.append('images[]', files[i]);
        }

        $.ajax({
            url: "{{ route('admin.equipment.store') }}",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Equipment created successfully!' });
                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue');
                }
                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        var input = $('#createForm [name="' + key + '"]');
                        var feedback = input.siblings('.invalid-feedback');
                        if (feedback.length === 0) {
                            feedback = input.parent().siblings('.invalid-feedback');
                        }
                        feedback.text(value[0]).css('display', 'block');
                    });
                    Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Please check the form and try again.' });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred. Please try again.' });
                }
            }
        });

        setTimeout(function () { $.LoadingOverlay("hide"); }, 10000);
    });

    $(document).on('click', '.edit', function () {
        $.LoadingOverlay("show");

        window.deletedImageIds = [];

        const id = $(this).data('id');
        $.ajax({
            url: "{{ route('admin.equipment.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="summary"]').val(data.summary);
                setPrice('editPrice', 'editPriceValue', data.price);

                TinyMCEConfig.setContent('editDescription', data.description);

                editDropzone.removeAllFiles();

                if (data.images_data && data.images_data.length > 0) {
                    data.images_data.forEach(function (image) {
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
                                var mockFile = { name: image.name, size: image.size, accepted: true, imageId: image.id };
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
            error: function () {
                $.LoadingOverlay("hide");
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load equipment data.' });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('');

        var allFiles = editDropzone.files;
        var deletedIds = window.deletedImageIds || [];
        var remainingExistingImages = allFiles.filter(function (file) { return file.imageId && !deletedIds.includes(file.imageId); });
        var newImages = allFiles.filter(function (file) { return !file.imageId; });
        var totalImages = remainingExistingImages.length + newImages.length;

        if (totalImages < 1) {
            $.LoadingOverlay("hide");
            Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Equipment must have at least one image.' });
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
            window.deletedImageIds.forEach(function (imageId) {
                formData.append('deleted_images[]', imageId);
            });
        }

        $.ajax({
            url: "{{ route('admin.equipment.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message || 'Equipment updated successfully!' });
                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    window.deletedImageIds = [];
                }
                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        var input = $('#editForm [name="' + key + '"]');
                        var feedback = input.siblings('.invalid-feedback');
                        if (feedback.length === 0) {
                            feedback = input.parent().siblings('.invalid-feedback');
                        }
                        feedback.text(value[0]).css('display', 'block');
                    });
                    Swal.fire({ icon: 'error', title: 'Validation Error!', text: 'Please check the form and try again.' });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred. Please try again.' });
                }
            }
        });

        setTimeout(function () { $.LoadingOverlay("hide"); }, 10000);
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var deleteUrl = "{{ route('admin.equipment.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to delete \"" + name + "\"? This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.LoadingOverlay("show");
                $.ajax({
                    url: deleteUrl,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (response) {
                        $.LoadingOverlay("hide");
                        if (response.success) {
                            Swal.fire('Success!', response.message || 'Equipment deleted successfully.', 'success');
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
                        }
                    },
                    error: function () {
                        $.LoadingOverlay("hide");
                        Swal.fire('Error!', 'An error occurred. Please try again.', 'error');
                    }
                });
            }
        });
    });

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm');
        form.reset();
        form.querySelectorAll('.invalid-feedback').forEach(el => { el.textContent = ''; el.style.display = 'none'; });
        TinyMCEConfig.reset('createDescription');
        createDropzone.removeAllFiles();
        resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue');
    });

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm');
        resetModal('editForm', 'editDescription', editDropzone, 'editPrice', 'editPriceValue');
        form.reset();
        form.querySelectorAll('.invalid-feedback').forEach(el => { el.textContent = ''; el.style.display = 'none'; });
        TinyMCEConfig.reset('editDescription');
        editDropzone.removeAllFiles();
    });
</script>
@endpush