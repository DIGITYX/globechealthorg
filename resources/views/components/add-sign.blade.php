<div class="nav-add-sign-view h-100">
    @php
        $signatureBaseUrl = url('storage');
    @endphp
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <form id="controller-signature" enctype="multipart/form-data">
                @csrf
                <div class="controller-signature-result-view"></div>
                <div class="mb-3">
                    <label for="examination-controller" class="form-label text-capitalize main-font fze">examination controller</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="examination-controller" name="examination-controller">
                    <small class="text-muted fze mt-1 d-block"><i class="bi bi-info-circle me-1"></i>PNG only, max 200KB</small>
                </div>
                <div class="mb-3">
                    <label for="prepared-by" class="form-label text-capitalize main-font fze">prepared by</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="prepared-by" name="prepared-by">
                    <small class="text-muted fze mt-1 d-block"><i class="bi bi-info-circle me-1"></i>PNG only, max 200KB</small>
                </div>
                <div class="mb-3">
                    <label for="checked-by" class="form-label text-capitalize main-font fze">checked by</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="checked-by" name="checked-by">
                    <small class="text-muted fze mt-1 d-block"><i class="bi bi-info-circle me-1"></i>PNG only, max 200KB</small>
                </div>
                <div class="mb-3">
                    <label for="verified-by" class="form-label text-capitalize main-font fze">verified by</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="verified-by" name="verified-by">
                    <small class="text-muted fze mt-1 d-block"><i class="bi bi-info-circle me-1"></i>PNG only, max 200KB</small>
                </div>
                <div class="mb-3">
                    <label for="director-academics" class="form-label text-capitalize main-font fze">director (academics)</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="director-academics" name="director-academics">
                    <small class="text-muted fze mt-1 d-block"><i class="bi bi-info-circle me-1"></i>PNG only, max 200KB</small>
                </div>
                <div class="mb-3">
                    <label for="stamp-pic" class="form-label text-capitalize main-font fze">stamp pic</label>
                    <input type="file" accept=".png" class="form-control shadow-none fze" id="stamp-pic" name="stamp-pic">
                    <small class="text-muted fze mt-1 d-block"><i class="bi bi-info-circle me-1"></i>PNG only, max 500KB</small>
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
                        <th scope="col" class="text-capitalize main-font fze text-center">verified by</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">director (academics)</th>
                        <th scope="col" class="text-capitalize main-font fze text-center">stamp pic</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($signData as $sign)
                    <tr>
                        <td class="text-center">
                            @if($sign->examination_controller)
                                <a href="{{ $signatureBaseUrl . '/' . $sign->examination_controller }}" target="_blank">
                                    <img src="{{ $signatureBaseUrl . '/' . $sign->examination_controller }}" alt="examination controller signature" style="height: 45px; max-width: 120px;">
                                </a>
                            @else
                                <span class="text-muted main-font fze">Not uploaded</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($sign->prepared_by)
                                <a href="{{ $signatureBaseUrl . '/' . $sign->prepared_by }}" target="_blank">
                                    <img src="{{ $signatureBaseUrl . '/' . $sign->prepared_by }}" alt="prepared by signature" style="height: 45px; max-width: 120px;">
                                </a>
                            @else
                                <span class="text-muted main-font fze">Not uploaded</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($sign->checked_by)
                                <a href="{{ $signatureBaseUrl . '/' . $sign->checked_by }}" target="_blank">
                                    <img src="{{ $signatureBaseUrl . '/' . $sign->checked_by }}" alt="checked by signature" style="height: 45px; max-width: 120px;">
                                </a>
                            @else
                                <span class="text-muted main-font fze">Not uploaded</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($sign->verified_by)
                                <a href="{{ $signatureBaseUrl . '/' . $sign->verified_by }}" target="_blank">
                                    <img src="{{ $signatureBaseUrl . '/' . $sign->verified_by }}" alt="verified by signature" style="height: 45px; max-width: 120px;">
                                </a>
                            @else
                                <span class="text-muted main-font fze">Not uploaded</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($sign->director_academics)
                                <a href="{{ $signatureBaseUrl . '/' . $sign->director_academics }}" target="_blank">
                                    <img src="{{ $signatureBaseUrl . '/' . $sign->director_academics }}" alt="director academics signature" style="height: 45px; max-width: 120px;">
                                </a>
                            @else
                                <span class="text-muted main-font fze">Not uploaded</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($sign->stamp_pic)
                                <a href="{{ $signatureBaseUrl . '/' . $sign->stamp_pic }}" target="_blank">
                                    <img src="{{ $signatureBaseUrl . '/' . $sign->stamp_pic }}" alt="stamp pic" style="height: 60px; max-width: 120px; border-radius: 4px;">
                                </a>
                            @else
                                <span class="text-muted main-font fze">Not uploaded</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>