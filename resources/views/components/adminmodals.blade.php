@props(['modalId' => '', 'firstInputlabel' => '', 'secondInputlabel' => '', 'showResults' => ''])
<div class="modal fade" @if($modalId)id="{{ $modalId }}" @endif tabindex="-1" aria-labelledby="update-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fze main-font font-500" id="update-modalLabel">Update Details</h1>
                <button type="button" class="btn-close shadow-none fze" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form @if($modalId)id="{{ $modalId }}-form" @endif>
                    <div @if($modalId)class="{{ $modalId }}-result" @endif></div>
                    <div class="mb-3">
                        <label @if($firstInputlabel)for="{{ $modalId }}-firstinput" @endif class="form-label main-font fze text-capitalize">@if($firstInputlabel){{ $firstInputlabel }}@endif</label>
                        <input type="text" class="form-control shadow-none main-font" @if($firstInputlabel)id="{{ $modalId }}-firstinput" @endif @if($firstInputlabel)name="{{ $modalId }}-firstinput" @endif>
                    </div>
                    <div class="mb-3">
                        <label @if($secondInputlabel)for="{{ $modalId }}-secondinput" @endif class="form-label main-font fze text-capitalize">@if($secondInputlabel){{ $secondInputlabel }}@endif</label>
                        <input type="file" class="form-control shadow-none main-font" @if($secondInputlabel)id="{{ $modalId }}-secondinput" @endif @if($secondInputlabel)name="{{ $modalId }}-secondinput" @endif>
                    </div>
                    <div class="modal-footer border-top-0">
                        <button type="button" class="btn btn-outline-dark shadow-none" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
                        <button type="button" class="btn btn-outline-primary shadow-none">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>