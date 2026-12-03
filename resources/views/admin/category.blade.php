@extends('layouts.admin')
@section('title', 'Category')
@section('content')
<div class="page-title">
    <div class="row mb-3">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Category</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first d-none d-md-block">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end float-md-end">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"></li>
                    <li class="breadcrumb-item">admin</li>
                    <li class="breadcrumb-item">category</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<section class="section">
    <div class="card">
        <div class="card-content">
            <div class="card-header d-flex gap-2">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fas fa-plus"></i> Create</button>
                <button type="button" class="btn btn-secondary" id="btnReorder"><i class="fas fa-sort"></i> Reorder</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTable" class="table table-lg">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Section</th>
                                <th>Name</th>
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
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="createForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label>Section *</label>
            <select class="form-select select2" name="section_id">
              <option value="" selected disabled>Select</option>
              @foreach ($sections as $section)
                <option value="{{ $section->id }}">{{ $section->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Parent category <small class="text-muted">(optional, same section)</small></label>
            <select class="form-select" name="parent_id">
              <option value="">None (top level)</option>
              @foreach ($parents as $pc)
                <option value="{{ $pc->id }}">{{ $pc->section->name }} / {{ $pc->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Description <small class="text-muted">(shown at the top of the category page)</small></label>
            <textarea class="form-control" name="description" rows="3" maxlength="1000"></textarea>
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
      <form id="editForm" data-bs-id="" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="form-group">
            <label>Section *</label>
            <select class="form-select select2" name="section_id">
              <option value="" selected disabled>Select</option>
              @foreach ($sections as $section)
                <option value="{{ $section->id }}">{{ $section->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Name *</label>
            <input type="text" class="form-control" name="name">
          </div>
          <div class="form-group">
            <label>Parent category <small class="text-muted">(optional, same section)</small></label>
            <select class="form-select" name="parent_id">
              <option value="">None (top level)</option>
              @foreach ($parents as $pc)
                <option value="{{ $pc->id }}">{{ $pc->section->name }} / {{ $pc->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Description <small class="text-muted">(shown at the top of the category page)</small></label>
            <textarea class="form-control" name="description" rows="3" maxlength="1000"></textarea>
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
<div class="modal fade" id="reorderModal" data-bs-backdrop="static" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reorder Categories</h5>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
        <p class="text-muted small mb-3">Drag categories up or down within each section to set the display order.</p>
        <div id="categoryReorderContainer"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Close</button>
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
            ajax: "{{ route('admin.category.index') }}",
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
                { data: 'section', name: 'section', className: 'align-middle', },
                { data: 'name', name: 'name', className: 'align-middle', },
                { data: 'action', name: 'action', className: 'align-middle', orderable: false, searchable: false }
            ]
        });
    });

    $('#createForm').on('submit', function (e) {
      e.preventDefault();
      $.LoadingOverlay("show");

      var formData = new FormData(this);

      $.ajax({
          url: "{{ route('admin.category.store') }}",
          method: "POST",
          data: formData,
          contentType: false,
          processData: false,
          success: function (response) {
              if (response.success) {
                  Swal.fire({
                      icon: 'success',
                      title: 'Success!',
                  });

                  $('#createModal').modal('hide');
                  $('#dataTable').DataTable().ajax.reload();
                  $('#createForm')[0].reset();
              }

              $.LoadingOverlay("hide");
          },
          error: function (xhr) {
            $.LoadingOverlay("hide");

            if (xhr.status === 422) {
                var errors = xhr.responseJSON.errors;
                var errorMessage = '';
                $.each(errors, function (key, value) {
                    errorMessage += value[0] + '\n';
                });

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                });
            }
          }
      });

      setTimeout(function () {
          $.LoadingOverlay("hide");
      }, 10000);
    });

    $(document).on('click', '.edit', function () {
      $.LoadingOverlay("show");
      
      const id = $(this).data('id');
      $.ajax({
        url: "{{ route('admin.category.show', ':id') }}".replace(':id', id),
        method: 'GET',
        success: function (data) {
          $('#editForm [name="section_id"]').val(data.section_id).trigger('change');
          $('#editForm [name="name"]').val(data.name);
          $('#editForm [name="parent_id"]').val(data.parent_id || '');
          $('#editForm [name="description"]').val(data.description || '');

          $('#editForm').attr('data-bs-id', id);
          $('#editModal').modal('show');
          $.LoadingOverlay("hide");
        }
      });
    });

    $('#editForm').on('submit', function (e) {
        e.preventDefault();
        $.LoadingOverlay("show");

        var formData = new FormData(this);
        const id = $(this).attr('data-bs-id');

        $.ajax({
            url: "{{ route('admin.category.update', ':id') }}".replace(':id', id),
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                    });

                    $('#editModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                }

                $.LoadingOverlay("hide");
            },
            error: function (xhr) {
                $.LoadingOverlay("hide");

                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    var errorMessage = '';
                    $.each(errors, function (key, value) {
                        errorMessage += value[0] + '\n';
                    });

                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: errorMessage,
                    });
                }
            }
        });

        setTimeout(function () {
            $.LoadingOverlay("hide");
        }, 10000);
    });

    $(document).on('click', '.delete', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var deleteUrl = "{{ route('admin.category.destroy', ':id') }}".replace(':id', id);

        Swal.fire({
            title: 'Are you sure?',
            text: "Are you sure you want to delete \"" + name + "\"? This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: deleteUrl,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}',
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire(
                                'Success!',
                                'Data deleted successfully.',
                                'success'
                            );
                            $('#dataTable').DataTable().ajax.reload();
                        } else {
                            Swal.fire(
                                'Error!',
                                'An error occurred. Please try again.',
                                'error'
                            );
                        }
                    },
                    error: function (error) {
                        console.log(error)
                        Swal.fire(
                            'Error!',
                            'An error occurred. Please try again.',
                            'error'
                        );
                    }
                });
            }
        });
    });

    document.getElementById('createModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('createForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))

        $('#createForm [name="section_id"]').val('').trigger('change')
        $('#createModal .select2').select2('destroy')
        $('#createModal .select2').select2()
    })

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('editForm')
        form.reset()
        form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'))

        $('#editForm [name="section_id"]').val('').trigger('change')
        $('#editModal .select2').select2('destroy')
        $('#editModal .select2').select2()
    })

    const sectionSortables = [];

    document.getElementById('btnReorder').addEventListener('click', function () {
        $.LoadingOverlay("show");
        $.ajax({
            url: "{{ route('admin.category.order-list') }}",
            method: 'GET',
            success: function (sections) {
                // Destroy previous sortable instances
                sectionSortables.forEach(s => s.destroy());
                sectionSortables.length = 0;

                const container = document.getElementById('categoryReorderContainer');
                container.innerHTML = '';

                sections.forEach(function (section) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'mb-4';

                    const heading = document.createElement('h6');
                    heading.className = 'fw-bold border-bottom pb-1 mb-2';
                    heading.textContent = section.name;
                    wrapper.appendChild(heading);

                    const ul = document.createElement('ul');
                    ul.className = 'list-group category-sortable';
                    ul.dataset.sectionId = section.id;
                    ul.style.cursor = 'grab';

                    if (section.categories && section.categories.length > 0) {
                        section.categories.forEach(function (cat) {
                            const li = document.createElement('li');
                            li.className = 'list-group-item d-flex align-items-center gap-2';
                            li.dataset.id = cat.id;
                            li.style.cssText = 'cursor: grab; user-select: none;';
                            li.innerHTML = '<i class="fas fa-grip-vertical text-muted" style="pointer-events:none;"></i><span style="pointer-events:none;">' + cat.name + '</span>';
                            ul.appendChild(li);
                        });
                    } else {
                        const li = document.createElement('li');
                        li.className = 'list-group-item text-muted fst-italic';
                        li.textContent = 'No categories';
                        ul.appendChild(li);
                    }

                    wrapper.appendChild(ul);
                    container.appendChild(wrapper);

                    if (section.categories && section.categories.length > 0) {
                        const sortable = Sortable.create(ul, {
                            animation: 150,
                            forceFallback: true,
                            fallbackTolerance: 3,
                        });
                        sectionSortables.push(sortable);
                    }
                });

                $.LoadingOverlay("hide");
                $('#reorderModal').modal('show');
            },
            error: function () {
                $.LoadingOverlay("hide");
                Swal.fire({ icon: 'error', title: 'Error!', text: 'Failed to load categories.' });
            }
        });
    });

    document.getElementById('btnSaveOrder').addEventListener('click', function () {
        const sections = {};
        document.querySelectorAll('.category-sortable').forEach(function (ul) {
            const sectionId = ul.dataset.sectionId;
            sections[sectionId] = Array.from(ul.querySelectorAll('li[data-id]')).map(li => li.dataset.id);
        });

        $.LoadingOverlay("show");
        $.ajax({
            url: "{{ route('admin.category.reorder') }}",
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', sections: sections },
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