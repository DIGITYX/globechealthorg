@include('admindashboard._session-toasts')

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
<x-Adminmodals modalId="update-notice-modal" firstInputlabel="Notice content" secondInputlabel="notice file" accept=".pdf" thirdInputlabel="New Badge Until (date)" />
<div class="modal fade" id="update-course-modal" tabindex="-1" aria-labelledby="update-course-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fze main-font font-500">Update Course</h1>
                <button type="button" class="btn-close shadow-none fze" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-course-modal-form" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="update-course-modal-result"></div>
                    <div class="mb-3">
                        <label for="update-course-modal-title" class="form-label main-font fze text-capitalize">card title <small class="text-muted">(shown on the card and the detail page)</small></label>
                        <input type="text" class="form-control shadow-none main-font" id="update-course-modal-title" name="update-course-modal-title" maxlength="255">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="update-course-modal-link" class="form-label main-font fze text-capitalize">link to course <small class="text-muted">(fills duration, eligibility, syllabus)</small></label>
                            <select class="form-select shadow-none main-font" id="update-course-modal-link" name="update-course-modal-link">
                                <option value="">Not linked</option>
                                @foreach(($courseView ?? collect())->sortBy('academic_course_name') as $linkableCourse)
                                    <option value="{{ $linkableCourse->id }}">{{ $linkableCourse->academic_course_name }}@if($linkableCourse->academic_course_short_name) ({{ $linkableCourse->academic_course_short_name }})@endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="update-course-modal-order" class="form-label main-font fze text-capitalize">order</label>
                            <input type="number" class="form-control shadow-none main-font" id="update-course-modal-order" name="update-course-modal-order" min="0" max="9999">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="update-course-modal-visible" class="form-label main-font fze text-capitalize">show on site</label>
                            <select class="form-select shadow-none main-font" id="update-course-modal-visible" name="update-course-modal-visible">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="update-course-modal-firstinput" class="form-label main-font fze text-capitalize">about course <small class="text-muted">(Header)</small></label>
                        <input type="text" class="form-control shadow-none main-font" id="update-course-modal-firstinput" name="update-course-modal-firstinput">
                    </div>
                    <div class="mb-3">
                        <label for="update-course-modal-description" class="form-label main-font fze text-capitalize">course description <small class="text-muted">(Detailed)</small></label>
                        <div id="update-course-description-editor" style="min-height: 150px;"></div>
                        <input type="hidden" id="update-course-modal-description" name="update-course-modal-description">
                    </div>
                    <div class="mb-3">
                        <label for="update-course-modal-thirdinput" class="form-label main-font fze text-capitalize">course image tags</label>
                        <input type="text" class="form-control shadow-none main-font" id="update-course-modal-thirdinput" name="update-course-modal-thirdinput">
                    </div>
                    <div class="mb-3">
                        <label for="update-course-modal-secondinput" class="form-label main-font fze text-capitalize">course image</label>
                        <input type="file" class="form-control shadow-none main-font" id="update-course-modal-secondinput" name="update-course-modal-secondinput" accept=".png,.jpg,.jpeg">
                        <small class="text-muted fze">Recommended: 800x400 px | Max size: 2 MB | Formats: PNG, JPG, JPEG</small>
                    </div>
                    <button type="submit" class="btn btn-outline-success float-end shadow-none">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<x-Adminmodals modalId="update-youtube-modal" firstInputlabel="Youtube image tags" secondInputlabel="Videos image" thirdInputlabel="videos url" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-placement-modal" firstInputlabel="Partner name" secondInputlabel="partner image" accept=".png,.jpg,.jpeg" />
<x-Adminmodals modalId="update-member-modal" firstInputlabel="Member name" secondInputlabel="Member image" accept=".png,.jpg,.jpeg" />
{{-- Career Path Update Modal --}}
<div class="modal fade" id="update-career-path-modal" tabindex="-1" aria-labelledby="update-career-path-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fze main-font font-500">Update Career Path</h1>
                <button type="button" class="btn-close shadow-none fze" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-career-path-modal-form" enctype="multipart/form-data">
                    @csrf
                    <div class="update-career-path-modal-result"></div>
                    <div class="mb-3">
                        <label for="update-career-path-title" class="form-label main-font fze text-capitalize">career path title</label>
                        <input type="text" class="form-control shadow-none main-font" id="update-career-path-title" name="update-career-path-title">
                    </div>
                    <div class="mb-3">
                        <label for="update-career-path-content-editor" class="form-label main-font fze text-capitalize">full content</label>
                        <div id="update-career-path-content-editor" style="min-height: 150px;"></div>
                        <input type="hidden" id="update-career-path-content" name="update-career-path-content">
                    </div>
                    <button type="submit" class="btn btn-outline-success float-end shadow-none">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- AHA Edge Update Modal --}}
<div class="modal fade" id="update-aha-edge-modal" tabindex="-1" aria-labelledby="update-aha-edge-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fze main-font font-500">Update AHA Edge</h1>
                <button type="button" class="btn-close shadow-none fze" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-aha-edge-modal-form">
                    @csrf
                    <div class="update-aha-edge-modal-result"></div>
                    <div class="mb-3">
                        <label for="update-aha-edge-title" class="form-label main-font fze text-capitalize">aha edge title</label>
                        <input type="text" class="form-control shadow-none main-font" id="update-aha-edge-title" name="update-aha-edge-title">
                    </div>
                    <div class="mb-3">
                        <label for="update-aha-edge-short-desc" class="form-label main-font fze text-capitalize">short description</label>
                        <textarea class="form-control shadow-none main-font fze" id="update-aha-edge-short-desc" name="update-aha-edge-short-desc" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="update-aha-edge-content-editor" class="form-label main-font fze text-capitalize">full content</label>
                        <div id="update-aha-edge-content-editor" style="min-height: 150px;"></div>
                        <input type="hidden" id="update-aha-edge-content" name="update-aha-edge-content">
                    </div>
                    <button type="submit" class="btn btn-outline-success float-end shadow-none">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="update-blog-modal" tabindex="-1" aria-labelledby="update-blog-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fze main-font font-500">Update Blog</h1>
                <button type="button" class="btn-close shadow-none fze" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-blog-modal-form" enctype="multipart/form-data">
                    @csrf
                    <div class="update-blog-modal-result"></div>
                    <div class="mb-3">
                        <label for="update-blog-modal-firstinput" class="form-label main-font fze text-capitalize">blog title</label>
                        <input type="text" class="form-control shadow-none main-font" id="update-blog-modal-firstinput" name="update-blog-modal-firstinput">
                    </div>
                    <div class="mb-3">
                        <label for="update-blog-modal-content-editor" class="form-label main-font fze text-capitalize">blog content</label>
                        <div id="update-blog-modal-content-editor" style="min-height: 150px;"></div>
                        <input type="hidden" id="update-blog-modal-thirdinput" name="update-blog-modal-thirdinput">
                    </div>
                    <div class="mb-3">
                        <label for="update-blog-modal-secondinput" class="form-label main-font fze text-capitalize">blog image</label>
                        <input type="file" class="form-control shadow-none main-font" id="update-blog-modal-secondinput" name="update-blog-modal-secondinput" accept=".png,.jpg,.jpeg">
                    </div>
                    <button type="submit" class="btn btn-outline-success float-end shadow-none">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
{{-- Testimonial update modal --}}
<div class="modal fade" id="update-testimonial-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fze main-font font-500">Update Testimonial</h1>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update-testimonial-modal-form" enctype="multipart/form-data">
                    @csrf
                    <div class="update-testimonial-modal-result mb-2"></div>
                    <div class="mb-3">
                        <label class="form-label main-font fze text-capitalize">Name</label>
                        <input type="text" class="form-control shadow-none main-font fze" id="update-testimonial-name" name="update-testimonial-name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label main-font fze text-capitalize">Designation</label>
                        <input type="text" class="form-control shadow-none main-font fze" id="update-testimonial-designation" name="update-testimonial-designation">
                    </div>
                    <div class="mb-3">
                        <label class="form-label main-font fze text-capitalize">Review</label>
                        <textarea class="form-control shadow-none main-font fze" id="update-testimonial-review" name="update-testimonial-review" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label main-font fze text-capitalize">Rating (1&ndash;5)</label>
                        <select class="form-select shadow-none main-font fze" id="update-testimonial-rating" name="update-testimonial-rating">
                            <option value="5">5 &#9733;&#9733;&#9733;&#9733;&#9733;</option>
                            <option value="4">4 &#9733;&#9733;&#9733;&#9733;&#9734;</option>
                            <option value="3">3 &#9733;&#9733;&#9733;&#9734;&#9734;</option>
                            <option value="2">2 &#9733;&#9733;&#9734;&#9734;&#9734;</option>
                            <option value="1">1 &#9733;&#9734;&#9734;&#9734;&#9734;</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label main-font fze text-capitalize">Photo <small class="text-muted">(optional, PNG/JPG, max 2 MB)</small></label>
                        <input type="file" class="form-control shadow-none main-font fze" name="update-testimonial-image" accept=".png,.jpg,.jpeg">
                    </div>
                    <button type="submit" class="btn btn-outline-success float-end shadow-none">Save changes</button>
                </form>
  </div>
</div>

<div class="modal fade" id="rejectPassoutModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title main-font fze text-capitalize">reject passout</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="reject-passout-result mb-2"></div>
        <input type="hidden" id="reject-passout-id">
        <div class="mb-3">
          <label class="form-label main-font fze text-capitalize">reason (min 10 chars)</label>
          <textarea class="form-control main-font fze shadow-none" id="reject-passout-reason" rows="3" minlength="10" required></textarea>
        </div>
        <button class="btn btn-danger w-100 fze" id="confirm-reject-passout">confirm reject</button>
      </div>
    </div>
  </div>
</div>
    </div>
</div>
<div class="modal fade" id="onlineViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#ffcbc8;">
        <h5 class="modal-title main-font fw-bold fze">Student Application Details</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-3 text-center">
            <img id="online-view-profile-img" src="" alt="Profile" class="border rounded" style="width:100px;height:100px;object-fit:cover;display:none;">
          </div>
          <div class="col-md-9">
            <h5 class="main-font fw-bold fze" id="online-view-name">—</h5>
            <p class="fze main-font mb-1"><strong>Payment Status:</strong> <span id="online-view-payment-status">—</span></p>
            <p class="fze main-font mb-1"><strong>Payment Mode:</strong> <span id="online-view-payment-mode">—</span></p>
            <p class="fze main-font mb-1"><strong>Transaction ID:</strong> <span id="online-view-payment-txid">—</span></p>
            <p class="fze main-font mb-1"><strong>Paid on / Bank / Amount:</strong> <span id="online-view-payment-extra">—</span></p>
            <p class="fze main-font mb-1"><a id="online-view-payment-doc-link" href="" target="_blank" class="btn btn-sm btn-outline-primary" style="display:none;"><i class="bi bi-file-earmark-image me-1"></i>View Payment Document</a>
              <a id="online-view-form-pdf" href="" target="_blank" class="btn btn-sm web-btn-2 ms-1"><i class="bi bi-file-earmark-pdf me-1"></i>Filled Admission Form (PDF)</a></p>
          </div>
        </div>
        <hr>
        <div class="row">
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Admission Type:</strong> <span id="online-view-admission-type">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Semester / Year:</strong> <span id="online-view-semester">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Marital Status:</strong> <span id="online-view-marital">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>WhatsApp:</strong> <span id="online-view-whatsapp">—</span></p></div>
          <div class="col-md-8"><p class="fze main-font mb-1"><strong>Experience:</strong> <span id="online-view-experience">—</span></p></div>
          <div class="col-12"><p class="fze main-font mb-1"><strong>Reference Through:</strong> <span id="online-view-reference">—</span></p></div>
        </div>
        <hr>
        <div class="row">
          <div class="col-md-6"><p class="fze main-font mb-1"><strong>Father's Name:</strong> <span id="online-view-father">—</span></p></div>
          <div class="col-md-6"><p class="fze main-font mb-1"><strong>Mother's Name:</strong> <span id="online-view-mother">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>DOB:</strong> <span id="online-view-dob">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Gender:</strong> <span id="online-view-gender">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Caste:</strong> <span id="online-view-caste">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Religion:</strong> <span id="online-view-religion">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Blood Group:</strong> <span id="online-view-blood">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Mobile:</strong> <span id="online-view-mobile">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Email:</strong> <span id="online-view-email">—</span></p></div>
          <div class="col-md-6"><p class="fze main-font mb-1"><strong>Aadhaar:</strong> <span id="online-view-aadhaar">—</span></p></div>
          <div class="col-md-6"><p class="fze main-font mb-1"><strong>Address:</strong> <span id="online-view-address">—</span></p></div>
        </div>
        <hr>
        <div class="row">
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Department:</strong> <span id="online-view-department">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Course:</strong> <span id="online-view-course">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Session:</strong> <span id="online-view-session">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Batch:</strong> <span id="online-view-batch">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Year:</strong> <span id="online-view-year">—</span></p></div>
          <div class="col-md-4"><p class="fze main-font mb-1"><strong>Institute:</strong> <span id="online-view-institute">—</span></p></div>
        </div>
        <hr>
        {{-- Academic qualification and the certificates the applicant uploaded:
             the office could not see these at all before, so an application was
             approved without anybody looking at the marksheets. --}}
        <h3 class="fze main-font fw-bold text-uppercase mb-2">Academic qualification &amp; documents</h3>
        <div id="online-view-academic" class="fze main-font"><p class="text-muted mb-0">Loading…</p></div>
        <hr>
        <div class="d-flex gap-2 flex-wrap">
          <a id="online-view-aadhaar-link" href="" target="_blank" class="btn btn-sm btn-outline-primary fze" style="display:none;"><i class="bi bi-file-earmark me-1"></i>Aadhaar Doc</a>
          <a id="online-view-signature-link" href="" target="_blank" class="btn btn-sm btn-outline-primary fze" style="display:none;"><i class="bi bi-pencil me-1"></i>Signature</a>
        </div>
      </div>
    </div>
  </div>
</div>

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
<div class="modal fade" id="edit-eligibility" tabindex="-1" aria-labelledby="edit-eligibilityLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5 text-capitalize main-font" id="edit-eligibilityLabel">edit eligibility</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="edit-eligibility-form">
          @csrf
          <div class="result-eligibility-edit mb-2"></div>
          <input type="hidden" name="id" id="eligibility-id">
          <div class="mb-3">
            <label for="eligibility-edit-name" class="form-label text-capitalize main-font fze">eligibility name</label>
            <input type="text" class="form-control shadow-none fze main-font" id="eligibility-edit-name" name="name">
          </div>
          <div class="mb-3">
            <label for="eligibility-edit-level" class="form-label text-capitalize main-font fze">qualification level <small class="text-danger">*</small></label>
            <select class="form-select shadow-none main-font fze" id="eligibility-edit-level" name="qualification_level" required>
              <option value="">Choose Level</option>
              <option value="1">Level 1 — 10th Only</option>
              <option value="2">Level 2 — 10th + 12th</option>
              <option value="3">Level 3 — 10th + 12th + Diploma/Graduate</option>
              <option value="4">Level 4 — 10th + Diploma (skip 12th)</option>
              <option value="5">Level 5 — 10th + 12th + Graduation + Master</option>
            </select>
            <small class="text-muted fze">Determines which academic fields appear in admission forms.</small>
          </div>
          <button type="submit" class="btn btn-success shadow-none border-0 px-4 py-2 fze">Save Changes</button>
        </form>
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
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="department-has-syllabus" name="department-has-syllabus" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="department-has-syllabus">
              <i class="bi bi-journal-bookmark me-1"></i> Will have Syllabus
            </label>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="department-is-visible" name="department-is-visible" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="department-is-visible">
              <i class="bi bi-eye me-1"></i> Show to Institutes
            </label>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="department-requires-centre" name="department-requires-centre" value="1" checked>
            <label class="form-check-label main-font fze text-capitalize" for="department-requires-centre">
              <i class="bi bi-geo-alt me-1"></i> Needs a Study Centre
            </label>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="department-full-payment" name="department-full-payment" value="1">
            <label class="form-check-label main-font fze text-capitalize" for="department-full-payment">
              <i class="bi bi-cash-coin me-1"></i> Full Payment Only
            </label>
          </div>
          <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input shadow-none" id="department-no-marksheet" name="department-no-marksheet" value="1">
            <label class="form-check-label main-font fze text-capitalize" for="department-no-marksheet">
              <i class="bi bi-file-earmark-x me-1"></i> No Marksheet — different certificate
            </label>
          </div>
          <button type="submit" class="btn btn-success shadow-none border-0 px-4 py-2">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-academic-course-modal" tabindex="-1" aria-labelledby="edit-academic-course-modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable rounded">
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
            <select class="form-select shadow-none fze main-font text-capitalize" id="department-name" name="department-name">
              <option value="">Choose Department</option>
              @isset($allDepartments)
              @forelse($allDepartments as $department)
              <option value="{{ $department->academic_department_name }}">{{ $department->academic_department_name }}</option>
              @empty
              <option value="">No Department Added</option>
              @endforelse
              @endisset
            </select>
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
              <option class="text-capitalize main-font fze" value="">Choose Eligibility</option>
              @forelse(\App\Models\Eligibility::orderBy('name')->get() as $eligibility)
              <option value="{{ $eligibility->name }}" class="text-capitalize main-font fze">{{ $eligibility->name }}</option>
              @empty
              <option value="" class="text-capitalize main-font fze">No eligibility added</option>
              @endforelse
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
            <label for="course-hours" class="form-label main-font fze text-capitalize">duration (hours) <small class="text-muted">(e.g. 360)</small></label>
            <input type="text" class="form-control shadow-none text-capitalize main-font fze" id="course-hours" name="course-hours" placeholder="e.g. 360">
          </div>
          <div class="mb-3">
            <label for="course-level" class="form-label main-font fze text-capitalize">level <small class="text-muted">(optional, e.g. Level 4.5 — shown on the website instead of the duration)</small></label>
            <input type="text" class="form-control shadow-none main-font fze" id="course-level" name="course-level" maxlength="50" placeholder="e.g. Level 4.5">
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
              <input type="text" class="form-control main-font fze shadow-none" id="academic-total-fees" name="academic-total-fees" readonly>
            </div>
          </div>

          {{-- Programme Details --}}
          <hr class="my-4">
          <h5 class="main-font fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }};">Programme Details</h5>
          <div class="mb-3">
            <label class="form-label main-font fze text-capitalize">Programme Overview</label>
            <div id="edit-programme-overview-editor" style="min-height:120px;background:#fff;"></div>
            <input type="hidden" id="edit-programme-overview" name="programme_overview">
          </div>
          <div class="mb-3">
            <label class="form-label main-font fze text-capitalize">Programme Objectives</label>
            <div id="edit-programme-objectives-editor" style="min-height:120px;background:#fff;"></div>
            <input type="hidden" id="edit-programme-objectives" name="programme_objectives">
          </div>
          <div class="mb-3">
            <label class="form-label main-font fze text-capitalize">Learning Outcomes</label>
            <div id="edit-learning-outcomes-editor" style="min-height:120px;background:#fff;"></div>
            <input type="hidden" id="edit-learning-outcomes" name="learning_outcomes">
          </div>
          <div class="mb-3">
            <label class="form-label main-font fze text-capitalize">Career Opportunities</label>
            <div id="edit-career-opportunities-editor" style="min-height:120px;background:#fff;"></div>
            <input type="hidden" id="edit-career-opportunities" name="career_opportunities">
          </div>
          <div class="mb-3">
            <label class="form-label main-font fze text-capitalize">Employment Sectors</label>
            <div id="edit-employment-sectors-editor" style="min-height:120px;background:#fff;"></div>
            <input type="hidden" id="edit-employment-sectors" name="employment_sectors">
          </div>
          <button type="submit" class="btn btn-success fze px-4 py-2 mt-3">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="edit-syllabus" tabindex="-1" aria-labelledby="edit-syllabusLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fze text-capitalize main-font" id="edit-syllabusLabel">edit syllabus</h1>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="result-syllabus-edit mb-2"></div>
        <form id="syllabus-edit-form">
          @csrf
          <input type="hidden" name="syllabus-id" id="syllabus-id">
          <button type="submit" hidden></button>
          <div class="row">
            <div class="mb-3 col-md-6 pe-1">
              <label class="form-label text-capitalize main-font fze">department</label>
              <select class="form-select shadow-none fze main-font text-capitalize" id="syllabus-department" name="syllabus-department" disabled>
                <option value="">Choose Department</option>
                @isset($allDepartments)
                @forelse($allDepartments as $dept)
                <option value="{{ $dept->academic_department_name }}">{{ $dept->academic_department_name }}</option>
                @empty
                <option value="">No Department Found</option>
                @endforelse
                @endisset
              </select>
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label class="form-label text-capitalize main-font fze">course</label>
              <select class="form-select shadow-none fze main-font text-capitalize bg-light" id="syllabus-course" name="syllabus-course" disabled>
                <option value="">Choose Course</option>
              </select>
            </div>
            <div class="mb-3 col-md-6 pe-1">
              <label class="form-label text-capitalize main-font fze">year</label>
              <select class="form-select shadow-none fze main-font text-capitalize bg-light" id="syllabus-year" name="syllabus-year" disabled>
                <option value="">Choose Year</option>
              </select>
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label class="form-label text-capitalize main-font fze">semester</label>
              <select class="form-select shadow-none fze main-font text-capitalize bg-light" id="syllabus-semester" name="syllabus-semester" disabled>
                <option value="">Choose Semester</option>
              </select>
            </div>
            <div class="mb-3 col-md-12">
              <label class="form-label text-capitalize main-font fze">subject name</label>
              <input type="text" class="form-control shadow-none fze main-font" id="syllabus-subject" name="syllabus-subject" required>
            </div>
            <div class="mb-3 col-md-12">
              <label class="form-label text-capitalize main-font fze">subject code</label>
              <input type="text" class="form-control shadow-none fze main-font bg-light" id="syllabus-subject-code" name="syllabus-subject-code" placeholder="Auto-generated" readonly>
            </div>
            <div class="mb-3 col-md-6 pe-1">
              <label class="form-label text-capitalize main-font fze">theory maximum marks</label>
              <input type="text" class="form-control shadow-none fze main-font bg-light" id="syllabus-tmmarks" name="syllabus-tmmarks" placeholder="e.g. 100 or Pass/Fail" readonly>
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label class="form-label text-capitalize main-font fze">theory maximum hours</label>
              <input type="text" class="form-control shadow-none fze main-font bg-light" id="syllabus-tmhours" name="syllabus-tmhours" placeholder="e.g. 100 or As per norms" readonly>
            </div>
            <div class="mb-3 col-md-6 pe-1">
              <label class="form-label text-capitalize main-font fze">practical maximum marks</label>
              <input type="text" class="form-control shadow-none fze main-font bg-light" id="syllabus-pmmarks" name="syllabus-pmmarks" placeholder="e.g. 100 or Pass/Fail" readonly>
            </div>
            <div class="mb-3 col-md-6 ps-1">
              <label class="form-label text-capitalize main-font fze">practical maximum hours</label>
              <input type="text" class="form-control shadow-none fze main-font bg-light" id="syllabus-pmhours" name="syllabus-pmhours" placeholder="e.g. 100 or As per norms" readonly>
            </div>
            <div class="mb-3 col-md-12">
              <label class="form-label text-capitalize main-font fze">topic</label>
              <div id="syllabus-topic-editor" style="min-height:150px;background:#fff;"></div>
              <input type="hidden" id="syllabus-topic" name="syllabus-topic">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" form="syllabus-edit-form" class="btn btn-success px-4 py-2 fze shadow-none border-0">
          <i class="bi bi-check-circle me-1"></i> Save Changes
        </button>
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


{{-- Edit Batch Schedule Modal --}}
<div class="modal fade" id="edit-session-modal" tabindex="-1" aria-labelledby="edit-session-modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze main-font text-white text-capitalize" id="edit-session-modalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Session</h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit-session-form">
                    @csrf
                    <input type="hidden" id="edit-session-id" name="edit-session-id" value="">
                    <div class="edit-session-modal-result mb-3"></div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fze main-font text-capitalize">session name</label>
                            <input type="text" class="form-control shadow-none fze main-font" id="edit-session-name" name="edit-session-name" placeholder="e.g. 2024-25" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fze main-font text-capitalize">status</label>
                            <select class="form-select shadow-none fze main-font" id="edit-session-status" name="edit-session-status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fze main-font text-capitalize">start date</label>
                            <input type="text" class="form-control shadow-none fze main-font datepicker" id="edit-session-start-date" name="edit-session-start-date" placeholder="dd/mm/yyyy" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fze main-font text-capitalize">end date</label>
                            <input type="text" class="form-control shadow-none fze main-font datepicker" id="edit-session-end-date" name="edit-session-end-date" placeholder="dd/mm/yyyy" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn fze text-white px-4" id="edit-session-save-btn" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <i class="bi bi-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="edit-batch-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze main-font text-white text-capitalize"><i class="bi bi-calendar2-week me-2"></i>edit batch schedule</h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="edit-batch-modal-result mb-2"></div>
                <input type="hidden" id="edit-batch-course">
                <input type="hidden" id="edit-batch-session">
                <input type="hidden" id="edit-batch-department">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label fze main-font text-capitalize">department</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-department-display" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fze main-font text-capitalize">course</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-course-display" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fze main-font text-capitalize">session</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-session-display" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fze main-font text-capitalize">batch type</label>
                        <input type="text" class="form-control shadow-none fze main-font" id="edit-batch-type-display" readonly>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fze main-font text-capitalize">batch months <small class="text-muted">(check to include)</small></label>
                    <div id="edit-batch-months-selector" class="border rounded p-2" style="background:#f8f9fa;">
                        <p class="fze main-font text-muted mb-0">Loading allowed batch months...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn fze text-white px-4" id="edit-batch-save-btn" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <i class="bi bi-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editCenterFeeModal" tabindex="-1" aria-labelledby="editCenterFeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
                <h5 class="modal-title fze main-font text-white text-capitalize" id="editCenterFeeModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Center Fee
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="result-cf-edit mb-2"></div>
                <input type="hidden" id="cf-edit-id">
                <input type="hidden" id="cf-edit-duration">
                <div class="mb-3">
                    <label class="form-label fze main-font text-capitalize fw-bold">Course</label>
                    <p class="fze main-font mb-0 text-capitalize" id="cf-edit-course-name" style="font-size:1rem; color:{{ brand('primary', '#7a0202') }};"></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fze main-font text-capitalize fw-bold">Course Duration</label>
                    <p class="fze main-font mb-0" id="cf-edit-course-duration" style="font-size:1rem; color:{{ brand('primary', '#7a0202') }};"></p>
                </div>
                <hr>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Center Fee 1 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-fee1" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Center Fee 2 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-fee2" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Center Fee 3 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-fee3" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Old Fee 1 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-old-fee1" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Old Fee 2 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-old-fee2" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Old Fee 3 (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-old-fee3" min="0" step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fze main-font text-capitalize">Consultant Fee (₹)</label>
                        <input type="number" class="form-control shadow-none fze main-font" id="cf-edit-consultant-fee" min="0" step="0.01">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn fze text-white px-4" id="cf-edit-save-btn" style="background-color:{{ brand('primary', '#7a0202') }};">
                    <i class="bi bi-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>


{{-- Approve Semester Marksheet Modal (with Exam Held selection) --}}
<div class="modal fade" id="approveSemesterModal" tabindex="-1" aria-labelledby="approveSemesterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
        <h5 class="modal-title fze main-font text-white text-capitalize" id="approveSemesterModalLabel">
          <i class="bi bi-check-circle me-2"></i>Approve Semester Marksheet
        </h5>
        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="approve-semester-modal-msg" class="mb-3"></div>
        <input type="hidden" id="approve-semester-id">
        <div class="alert alert-info fze">
          <i class="bi bi-info-circle me-2"></i>
          <span id="approve-semester-label" class="fw-bold"></span>
          Select the Exam Held record to apply to this semester's marksheet. The exam held date, publication date, and issue date will be applied to all marks in this semester.
        </div>
        <div class="mb-3">
          <label class="form-label fze main-font text-capitalize fw-bold">Select Exam Held Record</label>
          <select class="form-select shadow-none fze main-font" id="approve-exam-held-select">
            <option value="">Loading...</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn fze text-white px-4" id="approve-confirm-btn" style="background-color:#28a745;">
          <i class="bi bi-check-circle me-2"></i>Confirm Approval
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Reject Semester Marksheet Modal --}}
<div class="modal fade" id="rejectSemesterModal" tabindex="-1" aria-labelledby="rejectSemesterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color:{{ brand('primary', '#7a0202') }};">
        <h5 class="modal-title fze main-font text-white text-capitalize" id="rejectSemesterModalLabel">
          <i class="bi bi-x-circle me-2"></i>Reject Semester Marksheet
        </h5>
        <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="reject-semester-modal-result mb-3"></div>
        <input type="hidden" id="reject-semester-id">
        <div class="mb-3">
          <label class="form-label fze main-font text-capitalize">Rejection Reason <small class="text-muted">(minimum 5 characters)</small></label>
          <textarea class="form-control shadow-none fze main-font" id="reject-semester-reason" rows="4" placeholder="Enter the reason for rejection..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary fze" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn fze text-white px-4" id="confirm-reject-sem-btn" style="background-color:{{ brand('primary', '#7a0202') }};">
          <i class="bi bi-x-circle me-2"></i>Confirm Rejection
        </button>
      </div>
    </div>
  </div>
</div>

<style>
    #pledgeViewModal .modal-content { border-radius: 1rem; overflow: hidden; border: 0; }
    #pledgeViewModal .modal-header { border-radius: 0; }
    #pledgeViewModal .modal-footer { border-top: 0; padding-top: 0; }
    #pledgeViewModal hr { opacity: 0.1; }
    #pledgeViewModal .pledge-field-label {
        display: block;
        font-size: 0.72rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #9a8f8f;
        margin-bottom: 3px;
    }
    #pledgeViewModal .pledge-field-value {
        font-weight: 600;
        color: #2f2a2a;
        word-break: break-word;
        line-height: 1.45;
    }
    #pledgeViewModal .pledge-section-title {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: {{ brand('primary', '#7a0202') }};
        margin-bottom: 1rem;
    }
</style>

{{-- ─────────────── Pledge View Details Modal ─────────────── --}}
<div class="modal fade" id="pledgeViewModal" tabindex="-1" aria-labelledby="pledgeViewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#ffcbc8;">
        <h5 class="modal-title main-font fw-bold fze" id="pledgeViewModalLabel"><i class="bi bi-hand-thumbs-up me-2"></i>Pledge Details — <span id="pledge-view-pledge-no">—</span></h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        {{-- Identity + payment summary --}}
        <div class="row g-4 align-items-center">
          <div class="col-md-3 text-center">
            <img id="pledge-view-profile-img" src="" alt="Profile" class="img-fluid shadow-sm" style="max-height:140px; display:none; object-fit:cover; border-radius:0.9rem;">
          </div>
          <div class="col-md-9">
            <h5 class="main-font fw-bold fze mb-3" id="pledge-view-name">—</h5>
            <div class="row g-4">
              <div class="col-sm-6 col-md-3">
                <span class="pledge-field-label fze main-font">Status</span>
                <div><span class="badge rounded-pill fw-semibold px-3 py-2" id="pledge-view-status">—</span></div>
              </div>
              <div class="col-sm-6 col-md-3">
                <span class="pledge-field-label fze main-font">Payment Status</span>
                <div class="pledge-field-value fze main-font" id="pledge-view-payment-status">—</div>
              </div>
              <div class="col-sm-6 col-md-3">
                <span class="pledge-field-label fze main-font">Payment Mode</span>
                <div class="pledge-field-value fze main-font" id="pledge-view-payment-mode">—</div>
              </div>
              <div class="col-sm-6 col-md-3">
                <span class="pledge-field-label fze main-font">Transaction ID</span>
                <div class="pledge-field-value fze main-font" id="pledge-view-payment-txid">—</div>
              </div>
            </div>
            <p class="fze main-font mb-0 mt-3"><a id="pledge-view-payment-doc-link" href="" target="_blank" class="btn btn-sm btn-outline-primary" style="display:none;"><i class="bi bi-file-earmark-image me-1"></i>View Payment Document</a></p>
          </div>
        </div>

        <hr class="my-4">

        {{-- Personal details --}}
        <h6 class="pledge-section-title main-font"><i class="bi bi-person me-2"></i>Personal Details</h6>
        <div class="row g-4">
          <div class="col-md-6">
            <span class="pledge-field-label fze main-font">Father's Name</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-father">—</div>
          </div>
          <div class="col-md-6">
            <span class="pledge-field-label fze main-font">Mother's Name</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-mother">—</div>
          </div>
          <div class="col-md-4">
            <span class="pledge-field-label fze main-font">Mobile</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-mobile">—</div>
          </div>
          <div class="col-md-4">
            <span class="pledge-field-label fze main-font">Email</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-email">—</div>
          </div>
          <div class="col-md-4">
            <span class="pledge-field-label fze main-font">DOB</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-dob">—</div>
          </div>
          <div class="col-md-4">
            <span class="pledge-field-label fze main-font">Gender</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-gender">—</div>
          </div>
          <div class="col-md-4">
            <span class="pledge-field-label fze main-font">Religion</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-religion">—</div>
          </div>
          <div class="col-md-4">
            <span class="pledge-field-label fze main-font">Nationality</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-nationality">—</div>
          </div>
          <div class="col-md-6">
            <span class="pledge-field-label fze main-font">Professional Qualification</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-qualification">—</div>
          </div>
          <div class="col-md-6">
            <span class="pledge-field-label fze main-font">Pledge Field</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-field">—</div>
          </div>
          <div class="col-md-12">
            <span class="pledge-field-label fze main-font">Address</span>
            <div class="pledge-field-value fze main-font" id="pledge-view-address">—</div>
          </div>
        </div>

        <div id="pledge-view-rejection-block" style="display:none;">
          <hr class="my-4">
          <div class="p-3 rounded-3" style="background-color:#fff5f5; border:1px solid #ffd9d9;">
            <span class="pledge-field-label fze main-font" style="color:#b02a37;"><i class="bi bi-x-circle me-1"></i>Rejection Reason</span>
            <div class="fze main-font fw-semibold mt-1" id="pledge-view-rejection-reason">—</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <a id="pledge-view-cert-btn" href="" target="_blank" class="btn btn-success fze px-4" style="display:none;"><i class="bi bi-file-earmark-pdf me-1"></i>Certificate</a>
        <button type="button" class="btn btn-secondary fze px-4" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success fze px-4" id="pledge-view-approve-btn" style="display:none;"><i class="fa-solid fa-check me-1"></i> Approve</button>
        <button type="button" class="btn btn-warning fze px-4" id="pledge-view-reject-btn" style="display:none;"><i class="fa-solid fa-xmark me-1"></i> Reject</button>
      </div>
    </div>
  </div>
</div>

{{-- ─────────────── Pledge Reject Reason Modal ─────────────── --}}
<div class="modal fade" id="reject-pledge-modal" tabindex="-1" aria-labelledby="rejectPledgeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5 text-capitalize main-font" id="rejectPledgeLabel">Reject pledge</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="show-result-pledge-reject"></div>
        <input type="hidden" id="reject-pledge-id">
        <div class="form-floating">
          <textarea class="form-control shadow-none fze main-font" style="height: 100px;" placeholder="Leave a comment here" id="reject-pledge-reason"></textarea>
          <label for="reject-pledge-reason">Write down the reason here</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success fze text-capitalize px-4 py-2 save-pledge-reject-reason">Save changes</button>
      </div>
    </div>
  </div>
</div>

{{-- ─────────────── Enrollment Verification View Details Modal ─────────────── --}}
<style>
    #verificationViewModal .modal-content { border-radius: 1rem; overflow: hidden; border: 0; }
    #verificationViewModal .modal-header { border-radius: 0; }
    #verificationViewModal .modal-footer { border-top: 0; padding-top: 0; }
    #verificationViewModal .verification-field-label {
        display: block;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #7a7a7a;
        font-weight: 600;
        margin-bottom: 3px;
    }
    #verificationViewModal .verification-field-value {
        font-weight: 600;
        color: #2f2a2a;
        font-size: 0.95rem;
        line-height: 1.45;
        word-break: break-word;
    }
    #verificationViewModal .verification-section-title {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: {{ brand('primary', '#7a0202') }};
        margin-bottom: 14px;
    }
</style>
<div class="modal fade" id="verificationViewModal" tabindex="-1" aria-labelledby="verificationViewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#ffcbc8;">
        <h5 class="modal-title main-font fw-bold fze" id="verificationViewModalLabel"><i class="bi bi-patch-check me-2"></i>Enrollment Verification — <span id="verification-view-ref-no">—</span></h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        <div class="row g-4">
          <div class="col-sm-6 col-md-3">
            <span class="verification-field-label fze main-font">Status</span>
            <div><span class="badge rounded-pill fw-semibold px-3 py-2" id="verification-view-status">—</span></div>
          </div>
          <div class="col-sm-6 col-md-3">
            <span class="verification-field-label fze main-font">Fee</span>
            <div class="verification-field-value fze main-font" id="verification-view-fee">—</div>
          </div>
          <div class="col-sm-6 col-md-3">
            <span class="verification-field-label fze main-font">Payment Status</span>
            <div class="verification-field-value fze main-font" id="verification-view-payment-status">—</div>
          </div>
          <div class="col-sm-6 col-md-3">
            <span class="verification-field-label fze main-font">Payment Mode</span>
            <div class="verification-field-value fze main-font" id="verification-view-payment-mode">—</div>
          </div>
        </div>
        <div class="row g-4 mt-0">
          <div class="col-md-6">
            <span class="verification-field-label fze main-font">Transaction ID</span>
            <div class="verification-field-value fze main-font" id="verification-view-payment-txid">—</div>
          </div>
          <div class="col-md-6">
            <span class="verification-field-label fze main-font">Uploaded Documents</span>
            <div>
              <a id="verification-view-verification-doc-link" href="" target="_blank" class="btn btn-sm btn-outline-primary me-1 mb-1" style="display:none;"><i class="bi bi-file-earmark-image me-1"></i>Verification Document</a>
              <a id="verification-view-id-proof-link" href="" target="_blank" class="btn btn-sm btn-outline-primary me-1 mb-1" style="display:none;"><i class="bi bi-file-earmark-person me-1"></i>ID Proof</a>
              <a id="verification-view-payment-doc-link" href="" target="_blank" class="btn btn-sm btn-outline-success mb-1" style="display:none;"><i class="bi bi-file-earmark-money me-1"></i>Payment Proof</a>
            </div>
          </div>
        </div>

        <hr class="my-4">

        <h6 class="verification-section-title main-font"><i class="bi bi-person me-2"></i>Applicant Details</h6>
        <div class="row g-4">
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Applicant Name</span>
            <div class="verification-field-value fze main-font" id="verification-view-applicant">—</div>
          </div>
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Relationship</span>
            <div class="verification-field-value fze main-font" id="verification-view-relationship">—</div>
          </div>
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Mobile</span>
            <div class="verification-field-value fze main-font" id="verification-view-mobile">—</div>
          </div>
          <div class="col-md-6">
            <span class="verification-field-label fze main-font">Email</span>
            <div class="verification-field-value fze main-font" id="verification-view-email">—</div>
          </div>
          <div class="col-md-6">
            <span class="verification-field-label fze main-font">Send Verification By</span>
            <div class="verification-field-value fze main-font" id="verification-view-delivery">—</div>
          </div>
          <div class="col-md-6">
            <span class="verification-field-label fze main-font">Organisation Name</span>
            <div class="verification-field-value fze main-font" id="verification-view-organisation">—</div>
          </div>
          <div class="col-md-6">
            <span class="verification-field-label fze main-font">Designation</span>
            <div class="verification-field-value fze main-font" id="verification-view-designation">—</div>
          </div>
          <div class="col-md-12">
            <span class="verification-field-label fze main-font">Address</span>
            <div class="verification-field-value fze main-font" id="verification-view-address">—</div>
          </div>
        </div>

        <hr class="my-4">

        <h6 class="verification-section-title main-font"><i class="bi bi-search me-2"></i>Verification Details</h6>
        <div class="row g-4">
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Application No.</span>
            <div class="verification-field-value fze main-font" id="verification-view-application-no">—</div>
          </div>
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Candidate Name</span>
            <div class="verification-field-value fze main-font" id="verification-view-candidate">—</div>
          </div>
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Enrollment No.</span>
            <div class="verification-field-value fze main-font" id="verification-view-enrollment">—</div>
          </div>
          <div class="col-md-4">
            <span class="verification-field-label fze main-font">Final Marksheet / Certificate</span>
            <div class="verification-field-value fze main-font" id="verification-view-marksheet">—</div>
          </div>
          <div class="col-md-12">
            <span class="verification-field-label fze main-font">Verification Required For</span>
            <div class="verification-field-value fze main-font" id="verification-view-for">—</div>
          </div>
        </div>

        <div id="verification-view-rejection-block" style="display:none;">
          <hr class="my-4">
          <div class="p-3 rounded-3" style="background-color:#fff5f5; border:1px solid #ffd9d9;">
            <span class="verification-field-label fze main-font" style="color:#b02a37;"><i class="bi bi-x-circle me-1"></i>Rejection Reason</span>
            <div class="fze main-font fw-semibold mt-1" id="verification-view-rejection-reason">—</div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary fze px-4" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success fze px-4" id="verification-view-approve-btn" style="display:none;"><i class="fa-solid fa-check me-1"></i> Approve</button>
        <button type="button" class="btn btn-warning fze px-4" id="verification-view-reject-btn" style="display:none;"><i class="fa-solid fa-xmark me-1"></i> Reject</button>
      </div>
    </div>
  </div>
</div>

{{-- ─────────────── Enrollment Verification Reject Reason Modal ─────────────── --}}
<div class="modal fade" id="reject-verification-modal" tabindex="-1" aria-labelledby="rejectVerificationLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5 text-capitalize main-font" id="rejectVerificationLabel">Reject enrollment verification</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="show-result-verification-reject"></div>
        <input type="hidden" id="reject-verification-id">
        <div class="form-floating">
          <textarea class="form-control shadow-none fze main-font" style="height: 100px;" placeholder="Leave a comment here" id="reject-verification-reason"></textarea>
          <label for="reject-verification-reason">Write down the reason here</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success fze text-capitalize px-4 py-2 save-verification-reject-reason">Save changes</button>
      </div>
    </div>
  </div>
</div>
