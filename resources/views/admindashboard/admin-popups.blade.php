@if(session('adminLoginSuccess'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="login-toast" class="toast shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #7a0202;">
        <div class="toast-header" style="background-color: #FBDD71;">
            <i class="fa-solid fa-circle-check me-2 main-font"></i>
            <strong class="me-auto main-font fze">Login</strong>
            <p class="main-font"><small>0 mins ago</small></p>
            <button type="button" class="btn-close border-0 shadow-none text-danger" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <p class="second-font text-capitalize">{{ session('adminLoginSuccess') }}</p>
        </div>
    </div>
</div>
@endif

@if(session('adminLogout'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="logout-toast" class="toast shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #7a0202;">
        <div class="toast-header" style="background-color: #FBDD71;">
            <i class="fa-solid fa-circle-check me-2 main-font"></i>
            <strong class="me-auto main-font fze">Logout</strong>
            <p class="main-font"><small>0 mins ago</small></p>
            <button type="button" class="btn-close border-0 shadow-none text-danger" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <p class="second-font text-capitalize">{{ session('adminLogout') }}</p>
        </div>
    </div>
</div>
@endif