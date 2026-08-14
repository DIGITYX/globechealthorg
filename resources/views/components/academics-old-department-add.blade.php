<div class="academics-old-department-add-view h-100">
    <form id="academics-old-add-department-form" class="p-3 shadow-sm bg-light rounded-2">
        @csrf
        <div class="academics-old-add-department-result-inner mb-3"></div>
        <div class="mb-3">
            <label for="academics-old-department-name" class="form-label text-capitalize main-font fze">department name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academics-old-department-name" name="department" placeholder="Enter department name">
        </div>
        <div class="mb-3">
            <label for="academics-old-department-content" class="form-label text-capitalize main-font fze">department description</label>
            <textarea class="form-control main-font fze shadow-none" id="academics-old-department-content" name="department_content" style="height: 150px;" placeholder="Enter department description"></textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="academics-old-department-visibility" name="is_visible" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="academics-old-department-visibility">
                <i class="bi bi-eye me-1"></i> Show to Institutes
            </label>
        </div>
        <button type="submit" class="btn btn-success px-4 py-2 shadow-none border-0 fze">Submit</button>
    </form>
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body">
            <x-old-departments-view />
        </div>
    </div>
</div>
