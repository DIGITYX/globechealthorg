@if(session('adminLoginSuccess'))
<div class="toast-container position-fixed bottom-0 end-0 p-3 shadow-sm">
    <div id="login-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fa-solid fa-circle-check me-2 main-font"></i>
            <strong class="me-auto main-font">Login</strong>
            <small>0 mins ago</small>
            <button type="button" class="btn-close border-0 shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <p class="main-font fze text-capitalize">{{ session('adminLoginSuccess') }}</p>
        </div>
    </div>
</div>
@endif