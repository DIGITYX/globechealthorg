<div class="nav-add-sign-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <form id="controller-signature" enctype="multipart/form-data">
                @csrf
                <div class="controller-signature-result-view"></div>
                <div class="mb-3">
                    <label for="examination-controller" class="form-label text-capitalize main-font fze">examination controller</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="examination-controller" name="examination-controller">
                </div>
                <div class="mb-3">
                    <label for="prepared-by" class="form-label text-capitalize main-font fze">prepared by</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="prepared-by" name="prepared-by">
                </div>
                <div class="mb-3">
                    <label for="checked-by" class="form-label text-capitalize main-font fze">checked by</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="checked-by" name="checked-by">
                </div>
                <button type="submit" class="btn btn-success px-4 py-2 fze">Submit</button>
            </form>
        </div>
    </div>
</div>