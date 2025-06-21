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
<div class="modal fade" id="edit-academic-course-modal" tabindex="-1" aria-labelledby="edit-academic-course-modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered rounded">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 main-font" id="edit-academic-course-modal">Edit Course</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="update-academic-course-form">
          @csrf
          <div class="result-update-academic-course-form"></div>
          <input type="hidden" name="id" id="id">
          <div class="mb-3">
            <label for="department-name" class="form-label main-font fze text-capitalize">department name</label>
            <input type="text" class="form-control shadow-none fze main-font" id="department-name" name="department-name">
          </div>
          <div class="mb-3">
            <label for="course-name" class="form-label main-font fze text-capitalize">course name</label>
            <input type="text" class="form-control shadow-none fze main-font" id="course-name" name="course-name">
          </div>
          <div class="mb-3">
            <label for="short-name" class="form-label main-font fze text-capitalize">Short name</label>
            <input type="text" class="form-control shadow-none fze main-font" id="short-name" name="short-name">
          </div>
          <div class="mb-3">
            <label for="choose-eligibility" class="form-label main-font fze text-capitalize">eligibility</label>
            <select class="form-select shadow-none text-capitalize main-font fze" id="choose-eligibility" name="choose-eligibility">
              <option class="text-capitalize main-font fze">Choose Eligibility</option>
              <option value="10th Plus or Equivalent" class="text-capitalize main-font fze">10th Plus or Equivalent</option>
              <option value="12th Plus or Equivalent" class="text-capitalize main-font fze">12th Plus or Equivalent</option>
              <option value="Diploma in a Relevant Field" class="text-capitalize main-font fze">Diploma in a Relevant Field</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="choose-duration" class="form-label main-font fze text-capitalize">choose duration</label>
            <select class="form-select shadow-none text-capitalize main-font fze" id="choose-duration" name="choose-duration">
              <option value="" class="text-capitalize main-font fze">Choose Duration</option>
              <option value="1 Month" class="text-capitalize fze web-font-2">1 Month</option>
              <option value="3 Months" class="text-capitalize fze web-font-2">3 Months</option>
              <option value="6 Months" class="text-capitalize fze web-font-2">6 Months</option>
              <option value="1 Year" class="text-capitalize fze web-font-2">1 Year</option>
              <option value="2 Years" class="text-capitalize fze web-font-2">2 Years</option>
              <option value="3 Years" class="text-capitalize fze web-font-2">3 Years</option>
              <option value="4 Years" class="text-capitalize fze web-font-2">4 Years</option>
              <option value="5 Years" class="text-capitalize fze web-font-2">5 Years</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="choose-sem-or-year" class="form-label main-font fze text-capitalize">choose semester/year</label>
            <select class="form-select shadow-none text-capitalize main-font fze" id="choose-sem-or-year" name="choose-sem-or-year">
              <option value="" class="text-capitalize main-font fze">Choose Semester or Year</option>
              <option value="Semester" class="web-font-2 font-500 fze">Semester</option>
              <option value="Year" class="web-font-2 font-500 fze">Year</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="choose-sem-or-year-count" class="form-label main-font fze text-capitalize">semester/year count</label>
            <select class="form-select shadow-none text-capitalize main-font fze" id="choose-sem-or-year-count" name="choose-sem-or-year-count">
              <option value="" class="text-capitalize main-font fze">Semester/Year Count</option>
              <option value="1" class="web-font-2 font-500 fze">One</option>
              <option value="2" class="web-font-2 font-500 fze">Two</option>
              <option value="3" class="web-font-2 font-500 fze">Three</option>
              <option value="4" class="web-font-2 font-500 fze">Four</option>
              <option value="5" class="web-font-2 font-500 fze">Five</option>
              <option value="6" class="web-font-2 font-500 fze">Six</option>
              <option value="7" class="web-font-2 font-500 fze">Seven</option>
              <option value="8" class="web-font-2 font-500 fze">Eight</option>
              <option value="9" class="web-font-2 font-500 fze">Nine</option>
              <option value="10" class="web-font-2 font-500 fze">Ten</option>
            </select>
          </div>
          <div class="row">
            <div class="col-md-6">
              <label for="academic-admission-fees" class="form-label text-capitalize main-font fze">admission fees</label>
              <input type="text" class="form-control main-font fze shadow-none" id="academic-admission-fees" name="academic-admission-fees">
            </div>
            <div class="col-md-6">
              <label for="academic-registration-fees" class="form-label text-capitalize main-font fze">registration fees</label>
              <input type="text" class="form-control main-font fze shadow-none" id="academic-registration-fees" name="academic-registration-fees">
            </div>
            <div class="col-md-6">
              <label for="academic-semoryearly-fees" class="form-label text-capitalize main-font fze">semester/yearly fees</label>
              <input type="text" class="form-control main-font fze shadow-none" id="academic-semoryearly-fees" name="academic-semoryearly-fees">
            </div>
            <div class="col-md-6">
              <label for="academic-total-fees" class="form-label text-capitalize main-font fze">total fees</label>
              <input type="text" class="form-control main-font fze shadow-none" id="academic-total-fees" name="academic-total-fees">
            </div>
          </div>
          <button type="submit" class="btn btn-success fze px-4 py-2 mt-3">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-syllabus" tabindex="-1" aria-labelledby="edit-syllabusLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fze text-capitalize main-font" id="edit-syllabusLabel">edit syllabus</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="syllabus-edit-form">
          @csrf
          <input type="hidden" name="syllabus-id" id="syllabus-id">
          <div class="row">
            <div class="mb-3 col-md-6 pe-1">
              <label for="syllabus-department" class="form-label text-capitalize main-font fze">department</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-department" name="syllabus-department">
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label for="syllabus-course" class="form-label text-capitalize main-font fze">course</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-course" name="syllabus-course">
            </div>
            <div class="mb-3 col-md-6 pe-1">
              <label for="syllabus-year" class="form-label text-capitalize main-font fze">year</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-year" name="syllabus-year">
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label for="syllabus-semester" class="form-label text-capitalize main-font fze">semester</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-semester" name="syllabus-semester">
            </div>
            <div class="mb-3 col-md-6 pe-1">
              <label for="syllabus-subject" class="form-label text-capitalize main-font fze">subject</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-subject" name="syllabus-subject">
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label for="syllabus-tmmarks" class="form-label text-capitalize main-font fze">theory maximum marks</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-tmmarks" name="syllabus-tmmarks">
            </div>
            <div class="mb-3 col-md-6 pe-1">
              <label for="syllabus-tmhours" class="form-label text-capitalize main-font fze">theory maximum hours</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-tmhours" name="syllabus-tmhours">
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label for="syllabus-pmmarks" class="form-label text-capitalize main-font fze">practical maximum marks</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-pmmarks" name="syllabus-pmmarks">
            </div>
            <div class="mb-3 col-md-12">
              <label for="syllabus-pmhours" class="form-label text-capitalize main-font fze">practical maximum hours</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-pmhours" name="syllabus-pmhours">
            </div>
            <div class="mb-3 col-md-12">
              <label for="syllabus-topic" class="form-label text-capitalize main-font fze">topic</label>
              <textarea name="syllabus-topic" id="syllabus-topic" class="form-control shadow-none fze main-font" style="height: 100px;"></textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-success px-4 py-2 fze shadow-none border-0">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="reject-institute-studentmodal" tabindex="-1" aria-labelledby="rejectmodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-capitalize main-font" id="rejectmodalLabel">Reject reson</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="show-result-institute-application"></div>
        <input type="hidden" id="student-institute-id" name="student-institute-id">
        <div class="form-floating">
          <textarea class="form-control shadow-none fze main-font" style="height: 100px;" placeholder="Leave a comment here" id="reject-institute-studentreason" name="reject-institute-studentreason"></textarea>
          <label for="reject-reason">Write down the reason here</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success fze text-capitalize px-4 py-2 save-institute-reject-reason">Save changes</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="reject-institute-old-studentmodal" tabindex="-1" aria-labelledby="rejectmodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-capitalize main-font" id="rejectmodalLabel">Reject reson</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="show-result-institute-old-application"></div>
        <input type="hidden" id="student-institute-old-id" name="student-institute-old-id">
        <div class="form-floating">
          <textarea class="form-control shadow-none fze main-font" style="height: 100px;" placeholder="Leave a comment here" id="reject-institute-old-studentreason" name="reject-institute-old-studentreason"></textarea>
          <label for="reject-reason">Write down the reason here</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success fze text-capitalize px-4 py-2 save-institute-old-reject-reason">Save changes</button>
      </div>
    </div>
  </div>
</div>