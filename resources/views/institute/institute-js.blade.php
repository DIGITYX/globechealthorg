<script>
    $(document).ready(function() {
        $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();

        function studentapplicationBody(StudentListLi, StudentListViewForm) {
            $(StudentListLi).on('click', function() {
                $(StudentListViewForm).siblings().hide();
                $(StudentListViewForm).show();
            });
        }

        studentapplicationBody('.online-application-view-data .list-group .personal-details-li', '.online-application-view-data .personal-details-form');
        studentapplicationBody('.online-application-view-data .list-group .academic-details-li', '.online-application-view-data .academic-details-form');
        studentapplicationBody('.online-application-view-data .list-group .payment-details-li', '.online-application-view-data .payment-details-form');

        $(document).on('submit', '#personal-details-form-show', function(e) {
            e.preventDefault();
            let applicantName = $('#personal-details-form-show #applicant-first-name').val();
            let applicantFatherName = $('#personal-details-form-show #applicant-father-name').val();
            let applicantMotherName = $('#personal-details-form-show #applicant-mother-name').val();
            let applicantMobileno = $('#personal-details-form-show #applicant-mobile-no').val();
            let applicantEmail = $('#personal-details-form-show #applicant-email-id').val();
            let applicantAAdhaarno = $('#personal-details-form-show #applicant-aadhaar-no').val();
            let applicantCaste = $('#personal-details-form-show #applicant-caste').val();
            let applicantGender = $('#personal-details-form-show #applicant-gender').val();
            let applicantReligion = $('#personal-details-form-show #applicant-religion').val();
            let applicantPhysical = $('#personal-details-form-show #applicant-physicallychallenged').val();
            let applicantBloodGrp = $('#personal-details-form-show #applicant-blood-grp').val();
            let applicantCourseDepartment = $('#personal-details-form-show #applicant-course-department').val();
            let applicantCourse = $('#personal-details-form-show #applicant-course').val();
            let applicantMonth = $('#personal-details-form-show #applicant-months').val();
            let applicantSession = $('#personal-details-form-show #applicant-session').val();
            let applicantNationality = $('#personal-details-form-show #applicant-nationality').val();
            let applicantDistrict = $('#personal-details-form-show #applicant-district').val();
            let applicantVillage = $('#personal-details-form-show #applicant-village').val();
            let applicantCity = $('#personal-details-form-show #applicant-city').val();
            let applicantZip = $('#personal-details-form-show #applicant-zip').val();
            let applicantPost = $('#personal-details-form-show #applicant-post').val();
            let applicantState = $('#personal-details-form-show #applicant-state').val();
            let applicantDob = $('#personal-details-form-show #applicant-dob').val();
            let applicantProfile = $('#personal-details-form-show #applicant-profile-img')[0].files[0];
            let applicantAADHAR = $('#personal-details-form-show #applicant-aadhaar-img')[0].files[0];
            let formData = new FormData(this);

            if (applicantName == "" || applicantFatherName == "" || applicantMotherName == "" || applicantMobileno == "" || applicantEmail == "" || applicantAAdhaarno == "" || applicantCaste == "" || applicantGender == "" || applicantReligion == "" || applicantPhysical == "" || applicantBloodGrp == "" || applicantCourseDepartment == "" || applicantCourse == "" || applicantMonth == "" || applicantSession == "" || applicantNationality == "" || applicantDistrict == "" || applicantVillage == "" || applicantCity == "" || applicantZip == "" || applicantDob == "" || applicantPost == "" || applicantState == "" || !applicantProfile || !applicantAADHAR) {
                $('#personal-details-form-show .personal-details-form-show-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                return;
            }

            $.post({
                url: "{{ route('add-institute-student-personal-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#personal-details-form-show').find('.personal-details-form-show-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                    }

                    fetchIdCard();

                    setTimeout(() => {
                        $('#personal-details-form-show .btn-close').click();
                    }, 2000);

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#personal-details-form-show').find('.personal-details-form-show-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);

                    setTimeout(() => {
                        $('#personal-details-form-show .btn-close').click();
                    }, 2000);
                }
            });
        });
        $(document).on('submit', '#academic-basic-details-form-view', function(e) {
            e.preventDefault();
            let applicantClassTenschoolorinstitution = $('#academic-basic-details-form-view #applicant-class-tenschoolorinstitution').val();
            let applicantClassTenBoardCouncil = $('#academic-basic-details-form-view #applicant-class-tenboardorcouncil').val();
            let applicantClassTenFullMarks = $('#academic-basic-details-form-view #applicant-class-tenfullmarks').val();
            let applicantClassTenMarksObtained = $('#academic-basic-details-form-view #applicant-class-tenmarksobtained').val();
            let applicantClasstenSupportedDocument = $('#academic-basic-details-form-view #applicant-class-tensupporteddocument')[0].files[0];
            let applicantClassTwSchoolorInstitution = $('#academic-basic-details-form-view #applicant-class-twschoolinstitution').val();
            let applicantClasstwBoardorCouncil = $('#academic-basic-details-form-view #applicant-class-twboardorcouncil').val();
            let applicantTwFullmarks = $('#academic-basic-details-form-view #applicant-class-twfullmarks').val();
            let applicantTwMarksObtained = $('#academic-basic-details-form-view #applicant-class-twmarksobtained').val();
            let applicantTwSupporteddocument = $('#academic-basic-details-form-view #applicant-class-twsupporteddocument')[0].files[0];
            let formData = new FormData(this);

            if (applicantClassTenschoolorinstitution == "" || applicantClassTenBoardCouncil == "" || applicantClassTenFullMarks == "" || applicantClassTenMarksObtained == "" || !applicantClasstenSupportedDocument || applicantClassTwSchoolorInstitution == "" || applicantClasstwBoardorCouncil == "" || applicantTwFullmarks == "" || applicantTwMarksObtained == "" || !applicantTwSupporteddocument) {
                $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                return;

                setTimeout(() => {
                    $('#academic-basic-details-form-view .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-student-academic-basic-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                    }

                    setTimeout(() => {
                        $('#academic-basic-details-form-view .btn-close').click();
                    }, 2000);

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });
        $(document).on('submit', '#applicant-payment-online', function(e) {
            e.preventDefault();
            let applicantTransactionId = $('#applicant-payment-online #applicant-transaction-id').val();
            let applicantTwSupporteddocument = $('#applicant-payment-online #applicant-transaction-supported-document')[0].files[0];
            let formData = new FormData(this);

            if (applicantTransactionId == "" || !applicantTwSupporteddocument) {
                $('#applicant-payment-online .applicant-transaction-online-show-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                return;

                setTimeout(() => {
                    $('#applicant-payment-online .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-applicant-online-payment-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#applicant-payment-online').find('.applicant-transaction-online-show-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                    }

                    setTimeout(() => {
                        $('#applicant-payment-online .btn-close').click();
                    }, 2000);

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#applicant-payment-online').find('.applicant-transaction-online-show-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });
        $(document).on('submit', '#applicant-payment-offline', function(e) {
            e.preventDefault();
            let applicantTwSupporteddocument = $('#applicant-payment-offline #applicant-transaction-supported-document-offline')[0].files[0];
            let formData = new FormData(this);
            if (!applicantTwSupporteddocument) {
                $('#applicant-payment-offline .applicant-payment-offline-show-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);
                return;

                setTimeout(() => {
                    $('#applicant-payment-offline .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-applicant-offline-payment-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#applicant-payment-offline').find('.applicant-payment-offline-show-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                    }

                    setTimeout(() => {
                        $('#applicant-payment-offline .btn-close').click();
                    }, 2000);

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#applicant-payment-offline').find('.applicant-payment-offline-show-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $(this).on('change', '#applicant-course-department', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('course-fetch-institute') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: val
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('#applicant-course').empty();
                        $('#applicant-course').html('<option value="">Choose Course</option>');
                        $.each(response.course, function(index, value) {
                            $('#applicant-course').append(`
                                    <option value="${value.academic_course_name}" class="text-capitalize main-font fze">${value.academic_course_name}</option>
                                `);
                        });
                    } else {
                        $('#applicant-course').append(`
                                    <option value="" class="text-capitalize main-font fze">Choose Department first!</option>
                                `);
                    }
                }
            });
        });

        $(this).on('click', '.approved-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('approved-center-admission') }}",
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == 200) {
                        $(document).find('.result-centre-admission-table').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                        `);
                    }
                }

            });
        });

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

        $(this).on('click', '.reject-btn', function() {
            let id = $(this).data('id');
            $(document).find('#student-online-id').val(id);
        });

        $('#reject-online-studentmodal .save-online-reject-reason').on('click', function() {
            const val = $('#reject-online-studentmodal #reject-online-studentreason').val();
            const id = $('#reject-online-studentmodal #student-online-id').val();

            $.ajax({
                url: "{{ route('reject-institute-admission') }}",
                method: "POST",
                data: {
                    id: id,
                    val: val,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('.show-result-online-application').html(`
                                <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                },
                error: function(xhr) {
                    try {
                        let response = JSON.parse(xhr.responseText);
                        $('.show-result-online-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message ?? response.error}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.show-result-online-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('click', '.delete-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('delete-institute-admission') }}",
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == 200) {
                        const toastEl = document.getElementById('liveToast');
                        if (toastEl) {
                            toastEl.querySelector('.heading-toast').textContent = 'Success';
                            toastEl.querySelector('.toast-body').textContent = response.message;
                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }
                    }
                }

            });
        });

        $(this).find('.old-application-student-table').DataTable();
        $(this).find('.admin-application-table').DataTable();

        $('.old-applicant-payment-mode').hide();
        $('.old-applicant-payment-mode-online').hide();
        $('.old-applicant-payment-mode-offline').hide();
        $(document).on('click', '.old-applicant-payment-done', function() {
            $('.old-applicant-payment-mode').slideToggle();
        });
        $(document).on('click', '.old-applicant-payment-mode-online-form', function() {
            $('.old-applicant-payment-mode-offline').hide();
            $('.old-applicant-payment-mode-online').slideToggle();
        });
        $(document).on('click', '.old-applicant-payment-mode-offline-form', function() {
            $('.old-applicant-payment-mode-online').hide();
            $('.old-applicant-payment-mode-offline').slideToggle();
        });

        $(document).find('.class-tenthdetails-form, .class-twelvethdetails-form, .professional-course-form').hide();
        $(document).on('click', '.class-tenthdetails', function() {
            $('.class-tenthdetails-form').slideToggle();
        });
        $(document).on('click', '.class-twelvethdetails', function() {
            $('.class-twelvethdetails-form').slideToggle();
        });
        $(document).on('click', '.professional-course', function() {
            $('.professional-course-form').slideToggle();
        });

        $(this).on('change', '#old-course-department', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('course-fetch-institute') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: val
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('#old-course').empty();
                        $('#old-course').html('<option value="">Choose Course</option>');
                        $.each(response.course, function(index, value) {
                            $('#old-course').append(`
                                    <option value="${value.academic_course_name}" class="text-capitalize main-font fze">${value.academic_course_name}</option>
                                `);
                        });
                    } else {
                        $('#old-course').append(`
                                    <option value="" class="text-capitalize main-font fze">Choose Department first!</option>
                                `);
                    }
                }
            });
        });

        $(this).on('submit', '#old-student-admission', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('institute-old-student-admission') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        form.find('.result-old-student-admission').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                ${response.message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                },
                error: function(xhr) {
                    let message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        message = '<ul>';
                        for (const key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                message += `<li>${errors[key][0]}</li>`;
                            }
                        }
                        message += '</ul>';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    form.find('.result-old-student-admission').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            ${message}
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                }
            });
        });
    });
</script>