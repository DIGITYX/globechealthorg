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
    <div class="card border-0 shadow bg-light mt-3">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col" class="text-capitalize main-font fze text-center">examination controller</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">prepared by</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">checked by</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($signData as $sign)
                    <tr>
                        <td class="text-center"><a href="{{ $sign->examination_controller }}" target="_blank" class="text-capitalize main-font fze"><i class="bi bi-file-earmark-break"></i></a></td>
                        <td class="text-center"><a href="{{ $sign->prepared_by }}" target="_blank" class="text-capitalize main-font fze"><i class="bi bi-file-earmark-break"></i></a></td>
                        <td class="text-center"><a href="{{ $sign->checked_by }}" target="_blank" class="text-capitalize main-font fze"><i class="bi bi-file-earmark-break"></i></a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>