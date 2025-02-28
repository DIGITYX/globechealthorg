@if(session('adminLoginSuccess'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="login-toast" class="toast shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #Fff9f9;">
    <div class="toast-header" style="background-color: #ffcbc8;">
      <i class="fa-solid fa-circle-check me-2 main-font"></i>
      <strong class="me-auto main-font fze">Login</strong>
      <p class="main-font"><small>0 mins ago</small></p>
      <button type="button" class="btn-close border-0 shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
      <p class="main-font text-capitalize font-500">{{ session('adminLoginSuccess') }}</p>
    </div>
  </div>
</div>
@endif

@if(session('adminLogout'))
<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="logout-toast" class="toast shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #Fff9f9;">
    <div class="toast-header" style="background-color: #ffcbc8;">
      <i class="fa-solid fa-circle-check me-2 main-font"></i>
      <strong class="me-auto main-font fze">Logout</strong>
      <p class="main-font"><small>0 mins ago</small></p>
      <button type="button" class="btn-close border-0 shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body">
      <p class="main-font text-capitalize font-500">{{ session('adminLogout') }}</p>
    </div>
  </div>
</div>
@endif

<x-Adminmodals modalId="update-campus-modal" firstInputlabel="Campus image tagline" secondInputlabel="Campus image" />
<x-Adminmodals modalId="update-notice-modal" firstInputlabel="Notice content" secondInputlabel="notice file" accept=".pdf" />

<div class="modal fade" id="show-modal" tabindex="-1" aria-labelledby="show-modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="show-modalLabel">Show</h1>
        <button type="button" class="btn-close shadow-none fze" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-dark shadow-none fze" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i></button>
        <button type="button" class="btn btn-outline-primary shadow-none fze">Save changes</button>
      </div>
    </div>
  </div>
</div>