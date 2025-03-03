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

<x-Adminmodals modalId="update-campus-modal" firstInputlabel="Campus image tagline" secondInputlabel="Campus image" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-notice-modal" firstInputlabel="Notice content" secondInputlabel="notice file" accept=".pdf" />
<x-Adminmodals modalId="update-course-modal" firstInputlabel="about course" secondInputlabel="course image tags" thirdInputlabel="course image" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-youtube-modal" firstInputlabel="Youtube image tags" secondInputlabel="Videos image" thirdInputlabel="videos url" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-placement-modal" firstInputlabel="Partner name" secondInputlabel="partner image" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-member-modal" firstInputlabel="Member name" secondInputlabel="Member image" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-blog-modal" firstInputlabel="blog title" secondInputlabel="blog image"  thirdInputlabel="blog content" accept=".png,.jpg,.jpeg" />
