<!-- resources/views/admin/settings/partials/offcanvas-form.blade.php -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="settingOffcanvas" aria-labelledby="offcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasLabel">Add / Edit Setting</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="settingForm" method="POST" action="">
            @csrf
            <input type="hidden" name="id" id="idField">
            <input type="hidden" name="model" id="modelField">



            <!-- Dynamic Extra Fields (will be filled via JS) -->
            <div id="extraFieldsContainer"></div>

            <!-- Status (only shown in edit mode) -->
            <div class="mb-3" id="statusField" style="display: none;">
                <label class="form-label fw-bold">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
            </div>
        </form>
    </div>
</div>