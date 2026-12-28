{{--
  The login / logout confirmation toasts.

  Kept apart from the rest of admin-popups so the login pages can show them
  without also carrying ~77 KB of dashboard modal markup that nobody who is
  still logging in can use.
--}}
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
