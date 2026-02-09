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

          <hr class="my-4">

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
            <small class="text-muted d-block mt-2">You can add multiple YouTube video links</small>
            <div class="invalid-feedback"></div>
          </div>

          <hr class="my-4">

          <div class="form-group">
            <label>Equipments (Optional)</label>
            
            <div class="mb-3">
              <!-- Equipment Items Container -->
              <div id="createEquipmentInputs" class="mb-3"></div>

              <!-- Dropdown for selecting existing equipment (hidden by default) -->
              <div id="createExistingEquipmentDropdown" class="mb-3" style="display: none;">
                <div class="d-flex gap-2 align-items-end">
                  <div class="flex-grow-1">
                    <label class="form-label">Select Existing Equipment</label>
                    <select class="form-select" id="createExistingEquipmentSelect">
                      <option value="">Select Existing Equipment</option>
                    </select>
                  </div>
                  <button type="button" class="btn btn-success" id="confirmAddExistingCreate">Add</button>
                  <button type="button" class="btn btn-secondary" id="cancelAddExistingCreate">Cancel</button>
                </div>
              </div>

              <!-- Action Buttons -->
              <div>
                <button type="button" class="btn btn-success btn-sm" id="addExistingEquipmentCreate">
                  <i class="fas fa-list"></i> Add Existing Equipment
                </button>
                <span class="mx-2 text-muted">or</span>
                <button type="button" class="btn btn-primary btn-sm" id="addNewEquipmentCreate">
                  <i class="fas fa-plus"></i> Add New Equipment
                </button>
              </div>
            </div>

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

          <hr class="my-4">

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
            <small class="text-muted d-block mt-2">You can add multiple YouTube video links</small>
            <div class="invalid-feedback"></div>
          </div>

          <hr class="my-4">

          <div class="form-group">
            <label>Equipments (Optional)</label>
            
            <div class="mb-3">
              <!-- Equipment Items Container -->
              <div id="editEquipmentInputs" class="mb-3"></div>

              <!-- Dropdown for selecting existing equipment (hidden by default) -->
              <div id="editExistingEquipmentDropdown" class="mb-3" style="display: none;">
                <div class="d-flex gap-2 align-items-end">
                  <div class="flex-grow-1">
                    <label class="form-label">Select Existing Equipment</label>
                    <select class="form-select" id="editExistingEquipmentSelect">
                      <option value="">Select Existing Equipment</option>
                    </select>
                  </div>
                  <button type="button" class="btn btn-success" id="confirmAddExistingEdit">Add</button>
                  <button type="button" class="btn btn-secondary" id="cancelAddExistingEdit">Cancel</button>
                </div>
              </div>

              <!-- Action Buttons -->
              <div>
                <button type="button" class="btn btn-success btn-sm" id="addExistingEquipmentEdit">
                  <i class="fas fa-list"></i> Add Existing Equipment
                </button>
                <span class="mx-2 text-muted">or</span>
                <button type="button" class="btn btn-primary btn-sm" id="addNewEquipmentEdit">
                  <i class="fas fa-plus"></i> Add New Equipment
                </button>
              </div>
            </div>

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
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    Dropzone.autoDiscover = false;
    var createDropzone;
    var editDropzone;
    var equipmentIndexCreate = 0;
    var equipmentIndexEdit = 0;
    var allEquipments = [];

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

    function bindEquipmentPrice(classPrefix) {
        $(document).on('keyup', '.' + classPrefix, function () {
            var formatted = formatRupiah($(this).val());
            $(this).val(formatted);
            $(this).closest('.row').find('.equipment-price-value').val(formatted.replace(/\./g, ''));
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

    function loadEquipments() {
        $.ajax({
            url: "{{ route('admin.game.equipments') }}",
            method: 'GET',
            success: function(response) {
                console.log('Equipments loaded:', response);
                allEquipments = response.equipments;
                populateEquipmentSelect('createExistingEquipmentSelect', allEquipments);
                populateEquipmentSelect('editExistingEquipmentSelect', allEquipments);
            },
            error: function(xhr, status, error) {
                console.error('Error loading equipments:', error);
                console.error('Response:', xhr.responseText);
            }
        });
    }

    function populateEquipmentSelect(selectId, equipments) {
        var select = $('#' + selectId);
        select.empty();
        select.append('<option value="">Select Existing Equipment</option>');
        
        equipments.forEach(function(equipment) {
            select.append('<option value="' + equipment.id + '" data-name="' + equipment.name + '" data-description="' + (equipment.description || '') + '" data-price="' + equipment.price + '">' + equipment.name + ' (Rp ' + formatRupiah(String(equipment.price)) + ')</option>');
        });
    }

    function createEquipmentFormItem(index, modalType, equipmentData) {
        var priceClass = modalType === 'create' ? 'equipment-price-input-create' : 'equipment-price-input-edit';
        var removeClass = modalType === 'create' ? 'remove-equipment-input-create' : 'remove-equipment-input-edit';
        
        var name = equipmentData ? equipmentData.name : '';
        var description = equipmentData ? (equipmentData.description || '') : '';
        var price = equipmentData ? equipmentData.price : '';
        var priceFormatted = price ? formatRupiah(String(price)) : '';
        var equipmentId = equipmentData ? equipmentData.id : '';
        var isExisting = equipmentData && equipmentData.id;
        
        // Untuk existing equipment, gunakan nama field yang berbeda agar tidak tercampur dengan new_equipments
        var nameField = isExisting ? 'existing_equipments[' + equipmentId + '][name]' : 'new_equipments[' + index + '][name]';
        var descField = isExisting ? 'existing_equipments[' + equipmentId + '][description]' : 'new_equipments[' + index + '][description]';
        var priceField = isExisting ? 'existing_equipments[' + equipmentId + '][price]' : 'new_equipments[' + index + '][price]';
        
        var html = '<div class="mb-3 equipment-item border rounded p-3" data-index="' + index + '"' + (isExisting ? ' data-equipment-id="' + equipmentId + '"' : '') + '>' +
                    '<div class="row">' +
                    '<div class="col-md-12 mb-2">' +
                    '<label class="form-label">Equipment Name *</label>' +
                    '<input type="text" class="form-control" name="' + nameField + '" placeholder="Equipment name" value="' + name + '">' +
                    (isExisting ? '<input type="hidden" name="existing_equipment_ids[]" value="' + equipmentId + '">' : '') +
                    '</div>' +
                    '<div class="col-md-12 mb-2">' +
                    '<label class="form-label">Description</label>' +
                    '<textarea class="form-control" name="' + descField + '" rows="2" placeholder="Equipment description (optional)">' + description + '</textarea>' +
                    '</div>' +
                    '<div class="col-md-12 mb-2">' +
                    '<label class="form-label">Price *</label>' +
                    '<div class="input-group">' +
                    '<span class="input-group-text">Rp</span>' +
                    '<input type="text" class="form-control ' + priceClass + '" data-index="' + index + '" placeholder="0" value="' + priceFormatted + '">' +
                    '<input type="hidden" name="' + priceField + '" class="equipment-price-value" value="' + price + '">' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-12">' +
                    '<button type="button" class="btn btn-danger btn-sm w-100 ' + removeClass + '">Delete</button>' +
                    '</div>' +
                    '</div>' +
                    '</div>';
        
        return html;
    }

    function resetModal(formId, descriptionId, dropzone, priceDisplayId, priceHiddenId) {
        var form = document.getElementById(formId);
        form.reset();
        $(form).find('.invalid-feedback').each(function () {
            $(this).text('').hide();
        });
        clearPrice(priceDisplayId, priceHiddenId);
        TinyMCEConfig.reset(descriptionId);
        dropzone.removeAllFiles();
        
        if (formId === 'createForm') {
            $('#createVideoInputs').html('<div class="mb-2 video-url-item d-flex gap-2">' +
                '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">' +
                '<button type="button" class="btn btn-danger btn-sm remove-video-input" style="min-width: 80px;">Delete</button>' +
                '</div>');
            
            equipmentIndexCreate = 0;
            $('#createEquipmentInputs').empty();
            $('#createExistingEquipmentDropdown').hide();
            $('#createExistingEquipmentSelect').val('');
        } else if (formId === 'editForm') {
            $('#editVideoInputs').html('<div class="mb-2 video-url-item d-flex gap-2">' +
                '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">' +
                '<button type="button" class="btn btn-danger btn-sm remove-video-input-edit" style="min-width: 80px;">Delete</button>' +
                '</div>');
            
            equipmentIndexEdit = 0;
            $('#editEquipmentInputs').empty();
            $('#editExistingEquipmentDropdown').hide();
            $('#editExistingEquipmentSelect').val('');
        }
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

    $(document).ready(function () {
        TinyMCEConfig.init('#createDescription', 'default');
        TinyMCEConfig.init('#editDescription', 'default');

        bindPrice('createPrice', 'createPriceValue');
        bindPrice('editPrice', 'editPriceValue');
        bindEquipmentPrice('equipment-price-input-create');
        bindEquipmentPrice('equipment-price-input-edit');

        loadEquipments();

        // CREATE MODAL - Add Existing Equipment button
        $('#addExistingEquipmentCreate').on('click', function() {
            var dropdown = $('#createExistingEquipmentDropdown');
            if (dropdown.is(':visible')) {
                dropdown.hide();
            } else {
                dropdown.show();
            }
        });

        // CREATE MODAL - Confirm add existing equipment
        $('#confirmAddExistingCreate').on('click', function() {
            var select = $('#createExistingEquipmentSelect');
            var selectedOption = select.find('option:selected');
            var equipmentId = selectedOption.val();
            
            if (equipmentId) {
                // Check if already added
                var alreadyAdded = false;
                $('#createEquipmentInputs .equipment-item').each(function() {
                    if ($(this).data('equipment-id') == equipmentId) {
                        alreadyAdded = true;
                        return false;
                    }
                });
                
                if (!alreadyAdded) {
                    var equipmentData = {
                        id: equipmentId,
                        name: selectedOption.data('name'),
                        description: selectedOption.data('description'),
                        price: selectedOption.data('price')
                    };
                    
                    var html = createEquipmentFormItem(equipmentIndexCreate, 'create', equipmentData);
                    $('#createEquipmentInputs').append(html);
                    equipmentIndexCreate++;
                } else {
                    Swal.fire({ icon: 'warning', title: 'Warning!', text: 'Equipment already added.' });
                }
                
                select.val('');
                $('#createExistingEquipmentDropdown').hide();
            }
        });

        // CREATE MODAL - Cancel add existing equipment
        $('#cancelAddExistingCreate').on('click', function() {
            $('#createExistingEquipmentSelect').val('');
            $('#createExistingEquipmentDropdown').hide();
        });

        // CREATE MODAL - Add New Equipment button
        $('#addNewEquipmentCreate').on('click', function() {
            var html = createEquipmentFormItem(equipmentIndexCreate, 'create', null);
            $('#createEquipmentInputs').append(html);
            equipmentIndexCreate++;
        });

        // CREATE MODAL - Remove equipment
        $(document).on('click', '.remove-equipment-input-create', function() {
            $(this).closest('.equipment-item').remove();
        });

        // EDIT MODAL - Add Existing Equipment button
        $('#addExistingEquipmentEdit').on('click', function() {
            var dropdown = $('#editExistingEquipmentDropdown');
            if (dropdown.is(':visible')) {
                dropdown.hide();
            } else {
                dropdown.show();
            }
        });

        // EDIT MODAL - Confirm add existing equipment
        $('#confirmAddExistingEdit').on('click', function() {
            var select = $('#editExistingEquipmentSelect');
            var selectedOption = select.find('option:selected');
            var equipmentId = selectedOption.val();
            
            if (equipmentId) {
                // Check if already added
                var alreadyAdded = false;
                $('#editEquipmentInputs .equipment-item').each(function() {
                    if ($(this).data('equipment-id') == equipmentId) {
                        alreadyAdded = true;
                        return false;
                    }
                });
                
                if (!alreadyAdded) {
                    var equipmentData = {
                        id: equipmentId,
                        name: selectedOption.data('name'),
                        description: selectedOption.data('description'),
                        price: selectedOption.data('price')
                    };
                    
                    var html = createEquipmentFormItem(equipmentIndexEdit, 'edit', equipmentData);
                    $('#editEquipmentInputs').append(html);
                    equipmentIndexEdit++;
                } else {
                    Swal.fire({ icon: 'warning', title: 'Warning!', text: 'Equipment already added.' });
                }
                
                select.val('');
                $('#editExistingEquipmentDropdown').hide();
            }
        });

        // EDIT MODAL - Cancel add existing equipment
        $('#cancelAddExistingEdit').on('click', function() {
            $('#editExistingEquipmentSelect').val('');
            $('#editExistingEquipmentDropdown').hide();
        });

        // EDIT MODAL - Add New Equipment button
        $('#addNewEquipmentEdit').on('click', function() {
            var html = createEquipmentFormItem(equipmentIndexEdit, 'edit', null);
            $('#editEquipmentInputs').append(html);
            equipmentIndexEdit++;
        });

        // EDIT MODAL - Remove equipment
        $(document).on('click', '.remove-equipment-input-edit', function() {
            $(this).closest('.equipment-item').remove();
        });

        // Handle add video input untuk create modal
        $(document).on('click', '.add-video-input', function() {
            var html = '<div class="mb-2 video-url-item d-flex gap-2">' +
                        '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">' +
                        '<button type="button" class="btn btn-danger btn-sm remove-video-input" style="min-width: 80px;">Delete</button>' +
                        '</div>';
            $('#createVideoInputs').append(html);
        });

        $(document).on('click', '.remove-video-input', function() {
            var container = $('#createVideoInputs');
            var items = container.find('.video-url-item');
            
            if (items.length === 1) {
                $(this).siblings('input').val('');
            } else {
                $(this).closest('.video-url-item').remove();
            }
        });

        // Handle add video input untuk edit modal
        $(document).on('click', '.add-video-input-edit', function() {
            var html = '<div class="mb-2 video-url-item d-flex gap-2">' +
                        '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">' +
                        '<button type="button" class="btn btn-danger btn-sm remove-video-input-edit" style="min-width: 80px;">Delete</button>' +
                        '</div>';
            $('#editVideoInputs').append(html);
        });

        $(document).on('click', '.remove-video-input-edit', function() {
            var container = $('#editVideoInputs');
            var items = container.find('.video-url-item');
            
            if (items.length === 1) {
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
                  render: function (data, type, row, meta) {
                    return meta.row + 1;
                  }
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

    function showValidationErrors(formSelector, errors) {
        $.each(errors, function (key, value) {
            var input = $(formSelector + ' [name="' + key + '"]');
            var feedback = input.siblings('.invalid-feedback');
            if (!feedback.length) feedback = input.parent().siblings('.invalid-feedback');
            feedback.text(value[0]).css('display', 'block');
        });

        Swal.fire({
            icon: 'error',
            title: 'Validation Error!',
            text: 'Please check the form and try again.',
        });
    }

    function handleAjaxError(xhr, formSelector) {
        $.LoadingOverlay('hide');
        if (xhr.status === 422) {
            showValidationErrors(formSelector, xhr.responseJSON.errors);
        } else {
            Swal.fire({ icon: 'error', title: 'Error!', text: 'An error occurred. Please try again.' });
        }
    }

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
                    resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue');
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

                // Handle video URLs
                $('#editVideoInputs').empty();
                if (data.videos_data && data.videos_data.length) {
                    data.videos_data.forEach(function(video) {
                        var html = '<div class="mb-2 video-url-item d-flex gap-2">' +
                                    '<input type="text" class="form-control" name="youtube_urls[]" value="' + video.url + '">' +
                                    '<button type="button" class="btn btn-danger btn-sm remove-video-input-edit" style="min-width: 80px;">Delete</button>' +
                                    '</div>';
                        $('#editVideoInputs').append(html);
                    });
                } else {
                    $('#editVideoInputs').html('<div class="mb-2 video-url-item d-flex gap-2">' +
                        '<input type="text" class="form-control" name="youtube_urls[]" placeholder="https://www.youtube.com/watch?v=...">' +
                        '<button type="button" class="btn btn-danger btn-sm remove-video-input-edit" style="min-width: 80px;">Delete</button>' +
                        '</div>');
                }

                // Handle equipments - RESET FIRST to prevent duplicates
                equipmentIndexEdit = 0;
                $('#editEquipmentInputs').empty();
                
                if (data.equipments_data && data.equipments_data.length) {
                    data.equipments_data.forEach(function(equipment) {
                        var equipmentData = {
                            id: equipment.id,
                            name: equipment.name,
                            description: equipment.description,
                            price: equipment.price
                        };
                        
                        var html = createEquipmentFormItem(equipmentIndexEdit, 'edit', equipmentData);
                        $('#editEquipmentInputs').append(html);
                        equipmentIndexEdit++;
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
        resetModal('createForm', 'createDescription', createDropzone, 'createPrice', 'createPriceValue');
    });

    document.getElementById('editModal').addEventListener('hidden.bs.modal', function () {
        resetModal('editForm', 'editDescription', editDropzone, 'editPrice', 'editPriceValue');
    });
</script>
@endpush