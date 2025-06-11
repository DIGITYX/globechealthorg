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
<x-Adminmodals modalId="update-blog-modal" firstInputlabel="blog title" secondInputlabel="blog image" thirdInputlabel="blog content" accept=".png,.jpg,.jpeg" />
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
<div class="modal fade" id="edit-department" tabindex="-1" aria-labelledby="edit-departmentLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="edit-departmentLabel">Edit Department</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="edit-department-form">
          @csrf
          <div class="view-result-edit-department"></div>
          <input type="hidden" name="id" id="id">
          <div class="mb-3">
            <label for="department-name" class="form-label text-capitalize main-font">Department name</label>
            <input type="text" class="form-control shadow-none fze main-font" id="department-name" name="department-name">
          </div>
          <div class="mb-3">
            <label for="department-description" class="form-label text-capitalize main-font">department description</label>
            <input type="text" class="form-control shadow-none fze main-font" id="department-description" name="department-description">
          </div>
          <button type="submit" class="btn btn-success shadow-none border-0 px-4 py-2">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>