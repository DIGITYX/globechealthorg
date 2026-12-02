<x-DefaultLayout subheading="Edit Student Application">
    <div class="container-fluid py-3">
        <div class="card shadow border-0">
            <div class="card-header" style="background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }} 0%, #5a0101 100%);">
                <h5 class="main-font fw-bold mb-0 fze text-white text-capitalize">
                    <i class="bi bi-pencil-square me-2"></i>Edit Student Application
                </h5>
                <small class="text-white-50 fze">Enrollment: {{ $student->applicant_enrollment_no }}</small>
            </div>
            <div class="card-body">
                <div class="edit-student-result mb-3"></div>
                <form id="edit-student-form" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="edit-student-id" value="{{ $student->id }}">
                    
                    <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-person me-2"></i>personal details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">first name</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-first-name" value="{{ $student->applicant_first_name }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">last name</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-last-name" value="{{ $student->applicant_last_name }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">father's name</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-father-name" value="{{ $student->applicant_father_name }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">mother's name</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-mother-name" value="{{ $student->applicant_mother_name }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">mobile no</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-mobile" value="{{ $student->applicant_mobile_no }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">email</label>
                            <input type="email" class="form-control shadow-none fze main-font" name="edit-email" value="{{ $student->applicant_email_id }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">date of birth</label>
                            <input type="date" class="form-control shadow-none fze main-font" name="edit-dob" value="{{ $student->applicant_dob }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">caste</label>
                            <select class="form-select shadow-none fze main-font" name="edit-caste">
                                <option value="">Select</option>
                                <option value="Unreversed" {{ $student->applicant_caste == 'Unreversed' ? 'selected' : '' }}>Unreversed</option>
                                <option value="SC" {{ $student->applicant_caste == 'SC' ? 'selected' : '' }}>SC</option>
                                <option value="ST" {{ $student->applicant_caste == 'ST' ? 'selected' : '' }}>ST</option>
                                <option value="OBC" {{ $student->applicant_caste == 'OBC' ? 'selected' : '' }}>OBC</option>
                                <option value="Economically Weaker Section" {{ $student->applicant_caste == 'Economically Weaker Section' ? 'selected' : '' }}>EWS</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">gender</label>
                            <select class="form-select shadow-none fze main-font" name="edit-gender">
                                <option value="">Select</option>
                                <option value="Male" {{ $student->applicant_gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $student->applicant_gender == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Others" {{ $student->applicant_gender == 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#F59B29;"><i class="bi bi-geo-alt me-2"></i>address details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">village</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-village" value="{{ $student->applicant_village }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">post</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-post" value="{{ $student->applicant_post }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">city</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-city" value="{{ $student->applicant_city }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fze main-font text-capitalize">district</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-district" value="{{ $student->applicant_district }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">state</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-state" value="{{ $student->applicant_state }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">zip code</label>
                            <input type="text" class="form-control shadow-none fze main-font" name="edit-zip" value="{{ $student->applicant_zip }}">
                        </div>
                    </div>

                    <h6 class="fze main-font fw-bold mb-3 text-capitalize" style="color:#28a745;"><i class="bi bi-file-earmark me-2"></i>upload new documents (optional)</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">profile photo</label>
                            <input type="file" class="form-control shadow-none fze main-font" name="edit-profile-img" accept="image/*">
                            @if($student->applicant_profile)
                                <small class="text-muted fze">Current: <a href="/storage/{{ $student->applicant_profile }}" target="_blank">View</a></small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">aadhaar (PDF)</label>
                            <input type="file" class="form-control shadow-none fze main-font" name="edit-aadhaar-img" accept=".pdf">
                            @if($student->applicant_aadhaar)
                                <small class="text-muted fze">Current: <a href="/storage/{{ $student->applicant_aadhaar }}" target="_blank">View</a></small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fze main-font text-capitalize">signature</label>
                            <input type="file" class="form-control shadow-none fze main-font" name="edit-signature-img" accept=".jpg,.jpeg,.png">
                            @if($student->applicant_signature)
                                <small class="text-muted fze">Current: <a href="/storage/{{ $student->applicant_signature }}" target="_blank">View</a></small>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn fze main-font shadow-none" style="background-color:#6c757d; color:white; padding:0.5rem 1.5rem;">
                            <i class="bi bi-arrow-left me-1"></i> Back
                        </a>
                        <button type="submit" class="btn fze main-font shadow-none" id="edit-student-submit-btn" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color:white; padding:0.5rem 1.5rem; border: none; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                            <i class="bi bi-check-lg me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('extrajs')
    <script>
        $(document).on('submit', '#edit-student-form', function(e) {
            e.preventDefault();
            var btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Updating...');
            
            $.ajax({
                url: "{{ route('institute-update-student') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('.edit-student-result').html('<div class="alert alert-success fze alert-dismissible fade show text-center" role="alert"><i class="bi bi-check-circle me-2"></i>' + response.message + '</div>');
                        setTimeout(function() {
                            window.location.href = document.referrer || '/institute/dashboard';
                        }, 1500);
                    }
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        if (r.errors) {
                            msg = Object.values(r.errors).flat().join('<br>');
                        } else if (r.message) {
                            msg = r.message;
                        }
                    } catch(e) {}
                    $('.edit-student-result').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>' + msg + '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i> Save Changes');
                }
            });
        });
    </script>
    @endpush
</x-DefaultLayout>
