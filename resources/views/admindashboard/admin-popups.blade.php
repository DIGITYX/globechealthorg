@if(session('adminLoginSuccess'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="login-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="fa-solid fa-circle-check"></i>
            <strong class="me-auto">Login</strong>
            <small>0 mins ago</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            {{ session('adminLoginSuccess') }}
        </div>
    </div>
</div>
@endif

