@extends('layouts.admin.app')

@section('content')
<div class="content container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">Property, Tour & Room Settings</h5>
            <button class="btn btn-primary btn-sm" id="addNewSetting">
                <i class="fi fi-rr-plus"></i> Add New
            </button>
        </div>

        <div class="card-body">
            <!-- Tabs -->
            <ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tour-types" type="button" role="tab">
                        Tour Types
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#bathroom-items" type="button" role="tab">
                        Bathroom Items
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#food-drinks" type="button" role="tab">
                        Food & Drinks
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#general-amenities" type="button" role="tab">
                        General Amenities
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#room-views" type="button" role="tab">
                        Room Views
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#room-beds" type="button" role="tab">
                        Room Beds
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#room-details" type="button" role="tab">
                        Room Details
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#languages" type="button" role="tab">
                        Languages
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#property-types" type="button" role="tab">
                        Property Types
                    </button>
                </li>
                <!-- Add more tabs here if needed -->
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                @foreach($settingsConfig as $tab => $config)
                <div class="tab-pane fade {{ $tab === 'tour-types' ? 'show active' : '' }}" id="{{ $tab }}" role="tabpanel">
                    @include('admin-views.settings.partials.table', [
                    'items' => $config['items'],
                    'model' => $config['model'],
                    'title' => $config['title'],
                    'fields' => $config['fields'] ?? ['name'],
                    'extraFields' => $config['extraFields'] ?? [],
                    ])
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Reusable Offcanvas -->
    @include('admin-views.settings.partials.offcanvas-form')
</div>

<!-- Delete Confirmation Modal (optional fallback) -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong id="deleteItemName"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
    window.settingsConfig = @json($settingsConfig);
</script>
@endsection
@push('script')
<script>
    $(document).ready(function() {
        let currentConfig = null;

        // Save active tab on click
        $('#settingsTabs .nav-link').on('shown.bs.tab', function(e) {
            localStorage.setItem('activeSettingsTab', $(e.target).attr('data-bs-target'));
        });

        // On page load, activate last active tab
        let activeTab = localStorage.getItem('activeSettingsTab');
        if (activeTab) {
            $('#settingsTabs button[data-bs-target="' + activeTab + '"]').tab('show');
        }

        $('#addNewSetting').on('click', function() {
            let activeTabId = $('.nav-link.active').attr('data-bs-target')?.replace('#', '') || 'tour-types';
            currentConfig = window.settingsConfig[activeTabId];

            if (!currentConfig) {
                toastMagic.error('No configuration found');
                return;
            }

            $('#offcanvasLabel').text('Add New ' + currentConfig.title);
            $('#settingForm').attr('action', '{{ route("admin.settings.store") }}');
            $('#modelField').val(currentConfig.model);
            $('#settingForm')[0].reset();
            $('#idField').val('');
            $('#statusField').hide();
            $('#extraFieldsContainer').empty();

            if (currentConfig.fields) {
                currentConfig.fields.forEach(field => {
                    let label = field.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    $('#extraFieldsContainer').append(`
                <div class="mb-3">
                    <label class="form-label fw-bold">${label} <span class="text-danger">*</span></label>
                    <input type="text" name="${field}" class="form-control" required>
                </div>
            `);
                });
            }

            if (currentConfig.extraFields) {
                currentConfig.extraFields.forEach(field => {
                    $('#extraFieldsContainer').append(`
                <div class="mb-3">
                    <label class="form-label fw-bold">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                    <input type="${field.type || 'text'}" 
                           name="${field.name}" 
                           id="${field.name}" 
                           class="form-control" 
                           ${field.required ? 'required' : ''}>
                </div>
            `);
                });
            }

            new bootstrap.Offcanvas($('#settingOffcanvas')[0]).show();
        });

        // 2. Edit Button
        $(document).on('click', '.edit-btn', function() {
            let id = $(this).data('id');
            let model = $(this).data('model');

            currentConfig = Object.values(window.settingsConfig).find(c => c.model === model);
            if (!currentConfig) {
                toastMagic.error('Config not found');
                return;
            }

            $('#offcanvasLabel').text('Edit ' + currentConfig.title);
            $('#settingForm').attr('action', '{{ route("admin.settings.update", ":id") }}'.replace(':id', id));
            $('#idField').val(id);
            $('#modelField').val(model);
            $('#statusField').show();

            $('#extraFieldsContainer').empty();
            if (currentConfig.fields) {
                currentConfig.fields.forEach(field => {
                    let label = field.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
                    let value = $(this).data(field) || '';
                    $('#extraFieldsContainer').append(`
            <div class="mb-3">
                <label class="form-label fw-bold">${label} <span class="text-danger">*</span></label>
                <input type="text" name="${field}" value="${value}" class="form-control" required>
            </div>
        `);
                });
            }

            if (currentConfig.extraFields) {
                currentConfig.extraFields.forEach(field => {
                    let value = $(this).data(field.name) || '';
                    $('#extraFieldsContainer').append(`
            <div class="mb-3">
                <label class="form-label fw-bold">${field.label} ${field.required ? '<span class="text-danger">*</span>' : ''}</label>
                <input type="${field.type || 'text'}" 
                       name="${field.name}" 
                       id="${field.name}" 
                       class="form-control" 
                       value="${value}"
                       ${field.required ? 'required' : ''}>
            </div>
        `);
                });
            }


            new bootstrap.Offcanvas($('#settingOffcanvas')[0]).show();
        });

        $('#settingForm').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let url = $(this).attr('action');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        toastMagic.success(res.message || 'Saved!');
                        $('#settingOffcanvas').offcanvas('hide');
// Remember active tab before reload
let activeTab = $('.nav-link.active').attr('data-bs-target');
localStorage.setItem('activeSettingsTab', activeTab);
location.reload();
                    } else {
                        toastMagic.error(res.message || 'Failed');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function(key, val) {
                            toastMagic.error(val[0]);
                        });
                    } else {
                        toastMagic.error('Server error');
                    }
                }
            });
        });

        // 4. Delete
        $(document).on('click', '.delete-btn', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let model = $(this).data('model');

            Swal.fire({
                title: 'Are you sure?',
                text: `This data also delete from host side info ?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.settings.delete") }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE',
                            id: id,
                            model: model
                        },
                        success: function(res) {
                            if (res.success) {
                                Swal.fire('Deleted!', res.message, 'success');
// Remember active tab before reload
let activeTab = $('.nav-link.active').attr('data-bs-target');
localStorage.setItem('activeSettingsTab', activeTab);
location.reload();
                            } else {
                                Swal.fire('Error!', res.message, 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error!', 'Failed to delete', 'error');
                        }
                    });
                }
            });
        });

        // 5. Status Toggle
        $(document).on('change', '.status-toggle', function() {
            let id = $(this).data('id');
            let model = $(this).data('model');
            let status = this.checked ? 1 : 0;

            $.ajax({
                url: '{{ route("admin.settings.toggle-status") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    model: model,
                    status: status
                },
                success: function(res) {
                    if (res.success) {
                        toastMagic.success(res.message);
                    } else {
                        toastMagic.error(res.message);
                        $(this).prop('checked', !this.checked);
                    }
                },
                error: function() {
                    toastMagic.error('Failed to update');
                    $(this).prop('checked', !this.checked);
                }
            });
        });
    });
</script>
@endpush