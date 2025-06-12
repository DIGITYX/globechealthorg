<div class="nav-institute-add-view">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <form id="add-institute">
                @csrf
                <div class="result-institute-add"></div>
                <div class="mb-3">
                    <label for="institute-name" class="form-label text-capitalize fze main-font">institute name</label>
                    <input type="text" class="form-control shadow-none fze main-font" id="institute-name" name="institute-name">
                </div>
                <div class="mb-3">
                    <label for="institute-email" class="form-label text-capitalize fze main-font">email</label>
                    <input type="email" class="form-control shadow-none fze main-font" id="institute-email" name="institute-email">
                </div>
                <div class="mb-3">
                    <label for="institute-date" class="form-label text-capitalize fze main-font">start date</label>
                    <input type="date" class="form-control shadow-none fze main-font" id="institute-date" name="institute-date">
                </div>
                <div class="mb-3">
                    <label for="institute-end-date" class="form-label text-capitalize fze main-font">end date</label>
                    <input type="date" class="form-control shadow-none fze main-font" id="institute-end-date" name="institute-end-date">
                </div>
                <button type="submit" class="btn btn-success ps-4 py-2 fze">Submit</button>
            </form>
        </div>
    </div>
</div>