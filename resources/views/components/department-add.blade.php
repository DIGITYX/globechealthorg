<div class="department-add-view h-100">
    <form>
        @csrf
        <div class="mb-3">
            <label for="academic-department-name" class="form-label text-capitalize main-font fze">department name</label>
            <input type="text" class="form-control main-font fze shadow-none" id="academic-department-name" name="academic-department-name">
        </div>
        <div class="mb-3">
            <label for="academic-department-content" class="form-label text-capitalize main-font fze">course name</label>
            <textarea class="form-control main-font fze shadow-none" id="academic-department-content" name="academic-department-content" style="height: 150px;"></textarea>
        </div>
        <button type="submit" class="btn btn-success px-4 py-2 shadow-none border-0">Submit</button>
    </form>
</div>