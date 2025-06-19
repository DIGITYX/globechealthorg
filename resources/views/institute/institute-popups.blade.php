<div class="modal fade" id="reject-online-studentmodal" tabindex="-1" aria-labelledby="rejectmodalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 text-capitalize main-font" id="rejectmodalLabel">Reject reson</h1>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="show-result-online-application"></div>
                <input type="hidden" id="student-online-id" name="student-online-id">
                <div class="form-floating">
                    <textarea class="form-control shadow-none fze main-font" style="height: 100px;" placeholder="Leave a comment here" id="reject-online-studentreason" name="reject-online-studentreason"></textarea>
                    <label for="reject-reason">Write down the reason here</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success fze text-capitalize px-4 py-2 save-online-reject-reason">Save changes</button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="heading-toast me-auto fze main-font text-capitalize"></strong>
            <small class="fze main-font text-capitalize">0 mins ago</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body fze main-font text-capitalize">
        </div>
    </div>
</div>