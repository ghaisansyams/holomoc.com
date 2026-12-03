@extends('layouts.admin')
@section('title', 'Section')
@section('content')
<div class="page-heading mb-0">
    <div class="page-title">
        <div class="row mb-3">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Section</h3>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">section</li>
                </ol>
            </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-content">
                <div class="card-header d-flex gap-2">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="fas fa-plus"></i> Create
                    </button>
                    <button type="button" class="btn btn-secondary" id="btnReorder">
                        <i class="fas fa-sort"></i> Reorder
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTable" class="table table-lg">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Slug</th>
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
</div>
@endsection

@section('modal')
<div class="modal fade" id="createModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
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
                        <input type="text" class="form-control" name="name" placeholder="Enter section name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Description <small class="text-muted">(shown at the top of the section page)</small></label>
                        <textarea class="form-control" name="description" rows="3" maxlength="1000"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Icon (1:1 Ratio) *</label>
                        <input type="file" class="form-control" id="createIcon" name="icon" accept="image/*">
                        <small class="text-muted">Image must be square (1:1 aspect ratio). Accepted formats: JPG, PNG, GIF, WEBP, SVG. Max: 2MB</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3" id="createIconPreview" style="display: none;">
                        <img id="createIconImage" src="" alt="Preview" width="100" height="100" style="object-fit: cover;">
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
    <div class="modal-dialog">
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
                        <input type="text" class="form-control" name="name" placeholder="Enter section name">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Description <small class="text-muted">(shown at the top of the section page)</small></label>
                        <textarea class="form-control" name="description" rows="3" maxlength="1000"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label">Icon (1:1 Ratio)</label>
                        <input type="file" class="form-control" id="editIcon" name="icon" accept="image/*">
                        <small class="text-muted">Image must be square (1:1 aspect ratio). Accepted formats: JPG, PNG, GIF, WEBP, SVG. Leave empty to keep current icon. Max: 2MB</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-group mb-3" id="editIconPreview">
                        <img id="editIconImage" src="" alt="" width="100" height="100" style="object-fit: cover;">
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
<div class="modal fade" id="reorderModal" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reorder Sections</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Drag and drop to set the display order.</p>
                <ul id="sectionSortable" class="list-group" style="cursor: grab;">
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btnSaveOrder">
                    <i class="fas fa-save"></i> Save Order
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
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
            ajax: "{{ route('admin.section.index') }}",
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
                { data: 'icon', name: 'icon', className: 'align-middle', orderable: false, searchable: false },
                { data: 'name', name: 'name', className: 'align-middle' },
                { data: 'slug', name: 'slug', className: 'align-middle' },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });

        $('#createIcon').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (!file.type.match('image.*')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File',
                        text: 'Please select an image file.',
                    });
                    $(this).val('');
                    $('#createIconPreview').hide();
                    return;
                }

                if (file.size > 2048 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'Image size must not exceed 2MB.',
                    });
                    $(this).val('');
                    $('#createIconPreview').hide();
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.onload = function() {
                        if (this.width !== this.height) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Aspect Ratio',
                                text: 'Icon must be a square image (1:1 aspect ratio).',
                            });
                            $('#createIcon').val('');
                            $('#createIconPreview').hide();
                            return;
                        }

                        $('#createIconImage').attr('src', e.target.result);
                        $('#createIconPreview').show();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                $('#createIconPreview').hide();
            }
        });

        $('#editIcon').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (!file.type.match('image.*')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File',
                        text: 'Please select an image file.',
                    });
                    $(this).val('');
                    return;
                }

                if (file.size > 2048 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'Image size must not exceed 2MB.',
                    });
                    $(this).val('');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = new Image();
                    img.onload = function() {
                        if (this.width !== this.height) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Aspect Ratio',
                                text: 'Icon must be a square image (1:1 aspect ratio).',
                            });
                            $('#editIcon').val('');
                            return;
                        }

                        $('#editIconImage').attr('src', e.target.result);
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });

    $('#createForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('').hide();
        $(this).find('.is-invalid').removeClass('is-invalid');

        var formData = new FormData(this);

        $.ajax({
            url: "{{ route('admin.section.store') }}",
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
                        text: response.message || 'Section created successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#createModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    $('#createForm')[0].reset();
                    $('#createIconPreview').hide();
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
        
        const id = $(this).data('id');
        
        // Reset form dan image preview terlebih dahulu
        $('#editForm')[0].reset();
        $('#editForm').find('.invalid-feedback').text('').hide();
        $('#editForm').find('.is-invalid').removeClass('is-invalid');
        $('#editIconImage').attr('src', ''); // Reset image preview
        
        $.ajax({
            url: "{{ route('admin.section.show', ':id') }}".replace(':id', id),
            method: 'GET',
            success: function (data) {
                $('#editForm [name="name"]').val(data.name);
                $('#editForm [name="description"]').val(data.description || '');
                
                if (data.icon_url) {
                    $('#editIconImage').attr('src', data.icon_url);
                }

                $('#editIcon').val('');

                $('#editForm').attr('data-bs-id', id);
                $('#editModal').modal('show');
                $.LoadingOverlay("hide");
            },
            error: function(xhr) {
                $.LoadingOverlay("hide");
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: xhr.responseJSON?.message || 'Failed to load Section data.',
                });
            }
        });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        $(this).find('.invalid-feedback').text('').hide();
        $(this).find('.is-invalid').removeClass('is-invalid');

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        $.ajax({
            url: "{{ route('admin.section.update', ':id') }}".replace(':id', id),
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
                        text: response.message || 'Section updated successfully!',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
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
        var deleteUrl = "{{ route('admin.section.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete "' + name + '"? This action cannot be undone.',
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
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        $.LoadingOverlay("hide");
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message || 'Section deleted successfully.',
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
        document.getElementById('createIconPreview').style.display = 'none';
        document.getElementById('createIconImage').src = '';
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
        document.getElementById('editIconImage').src = '';
    });

    let sectionSortable = null;

    document.getElementById('btnReorder').addEventListener('click', function () {
        $.LoadingOverlay("show");
        $.ajax({
            url: "{{ route('admin.section.order-list') }}",
            method: 'GET',
            success: function (data) {
                const list = document.getElementById('sectionSortable');
                list.innerHTML = '';
                data.forEach(function (item) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex align-items-center gap-2';
                    li.dataset.id = item.id;
                    li.style.cssText = 'cursor: grab; user-select: none;';
                    li.innerHTML = '<i class="fas fa-grip-vertical text-muted" style="pointer-events:none;"></i><span style="pointer-events:none;">' + item.name + '</span>';
                    list.appendChild(li);
                });

                if (sectionSortable) sectionSortable.destroy();
                sectionSortable = Sortable.create(list, {
                    animation: 150,
                    forceFallback: true,
                    fallbackTolerance: 3,
                });

                $.LoadingOverlay("hide");
                $('#reorderModal').modal('show');
            },
            error: function () {
                $.LoadingOverlay("hide");
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load sections.' });
            }
        });
    });

    document.getElementById('btnSaveOrder').addEventListener('click', function () {
        const items = document.querySelectorAll('#sectionSortable li');
        const order = Array.from(items).map(li => li.dataset.id);

        $.LoadingOverlay("show");
        $.ajax({
            url: "{{ route('admin.section.reorder') }}",
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', order: order },
            success: function (response) {
                $.LoadingOverlay("hide");
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Order saved!', timer: 1500, showConfirmButton: false });
                    $('#reorderModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                }
            },
            error: function () {
                $.LoadingOverlay("hide");
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to save order.' });
            }
        });
    });
</script>
@endpush