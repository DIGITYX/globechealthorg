<script>
    $(document).ready(function() {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
        let logoutMessage = "{{ session('adminLoginSuccess') }}";
        if (logoutMessage) {
            let toastElement = new bootstrap.Toast(document.getElementById('login-toast'));
            toastElement.show();
        }

        $('.admin-navigation').on('click', '.nav-item', function() {
            $(this).removeClass('admin-nav-item').addClass('admin-nav-item-active');
            $(this).siblings().removeClass('admin-nav-item-active').addClass('admin-nav-item');
        });

        $('#home-navsubmenu, #about-navsubmenu, #academics-navsubmenu, #students-navsubmenu, #institutes-navsubmenu, #old-students-navsubmenu').hide();

        function Shownavsubmenubar(navMenu, navsubmenuBar) {
            $(navMenu).on('click', function() {
                $(navsubmenuBar).toggle("slide", {
                    direction: "right"
                }).siblings().hide();
            });
        }

        Shownavsubmenubar('#home-nav', '#home-navsubmenu');
        Shownavsubmenubar('#about-nav', '#about-navsubmenu');
        Shownavsubmenubar('#academics-nav', '#academics-navsubmenu');
        Shownavsubmenubar('#students-nav', '#students-navsubmenu');
        Shownavsubmenubar('#old-students-nav', '#old-students-navsubmenu');
        Shownavsubmenubar('#institutes-nav', '#institutes-navsubmenu');

        function Hideonclick(navsubmenuName) {
            $(navsubmenuName).on('click', '.list-group-item', function() {
                $(navsubmenuName).hide();
            });
        }

        Hideonclick('#home-navsubmenu');

        $('#dashboard #admin-submenus .list-group-item').on('mouseover', function() {
            $(this).css({
                'margin-left': '4px',
                'transition': '0.5s ease'
            });
        });
        $('#dashboard #admin-submenus .list-group-item').on('mouseleave', function() {
            $(this).css({
                'margin-left': '0px',
                'transition': '0.5s ease'
            });
        });

        $('#dashboard .col-md-10 .all-details .dashboard-view-data').siblings().hide();

        function Viewdashboarddata(AdminNavsubmenuclass, Admincontentview) {
            $(AdminNavsubmenuclass).on('click', function() {
                $('#dashboard .col-md-10 .all-details').find(Admincontentview).siblings().hide();
                $('#dashboard .col-md-10 .all-details').find(Admincontentview).show();
            });
        }

        const navItems = [{
                nav: '#dasboard-nav',
                view: '.dashboard-view-data'
            },
            {
                nav: '.nav-landing-content',
                view: '.landing-content-view-data'
            },
            {
                nav: '.nav-campus-images-content',
                view: '.campus-images-content-view-data'
            },
            {
                nav: '.nav-notices-content',
                view: '.notices-content-view-data'
            },
            {
                nav: '.nav-courses-content',
                view: '.courses-content-view-data'
            },
            {
                nav: '.nav-youtube-videos-content',
                view: '.youtube-videos-content-view-data'
            },
            {
                nav: '.nav-placement-partners-content',
                view: '.placement-partners-content-view-data'
            },
            {
                nav: '.nav-membership-images-content',
                view: '.membership-images-content-view-data'
            },
            {
                nav: '.nav-testimonials-content',
                view: '.testimonials-content-view-data'
            },
            {
                nav: '.nav-blogs-content',
                view: '.blogs-content-view-data'
            },
            {
                nav: '.nav-online-application',
                view: '.online-application-view-data'
            },
            {
                nav: '.nav-id-card',
                view: '.id-card-view-data'
            },
            {
                nav: '.nav-online-application-from-website',
                view: '.online-application-from-website-view'
            },
            {
                nav: '.nav-academics-add-course',
                view: '.course-add-view'
            },
            {
                nav: '.nav-academics-add-department',
                view: '.department-add-view'
            },
            {
                nav: '.nav-academics-add-syllabus',
                view: '.add-syllabus-view'
            },
            {
                nav: '.nav-institute-add',
                view: '.nav-institute-add-view'
            },
            {
                nav: '.nav-academics-view-course',
                view: '.view-admin-courses'
            },
            {
                nav: '.nav-academics-view-syllabus',
                view: '.view-admin-syllabus'
            },
            {
                nav: '.nav-admin-marksentry',
                view: '.nav-admin-marksentry-view'
            },
            {
                nav: '.nav-admin-all-download',
                view: '.nav-admin-all-download-view'
            },
            {
                nav: '.nav-add-sign',
                view: '.nav-add-sign-view'
            },
            {
                nav: '.nav-online-application-marks-entry',
                view: '.nav-online-application-marks-entry-view'
            },
            {
                nav: '.nav-online-application-all-download',
                view: '.nav-online-application-all-download-view'
            },
            {
                nav: '.nav-old-students',
                view: '.nav-old-students-view'
            },
            {
                nav: '.nav-old-students-admission',
                view: '.nav-old-students-admission-view'
            },
            {
                nav: '.nav-new-old-students',
                view: '.nav-new-old-students-view'
            },
            {
                nav: '.nav-new-old-students-marks-entry',
                view: '.nav-new-old-students-marks-entry-view'
            },
            {
                nav: '.nav-new-old-students-old-download',
                view: '.nav-new-old-students-old-download-view'
            },
            {
                nav: '.nav-institute-addmission',
                view: '.nav-institute-addmission-view'
            },
            {
                nav: '.nav-institute-approve',
                view: '.nav-institute-approve-view'
            },
            {
                nav: '.nav-institute-all-download',
                view: '.nav-institute-all-download-view'
            },
            {
                nav: '.nav-institute-old-student',
                view: '.nav-institute-old-student-view'
            },
            {
                nav: '.nav-institute-old-student-date-entry',
                view: '.nav-institute-old-student-date-entry-view'
            },
            {
                nav: '.nav-institute-old-student-all-download',
                view: '.nav-institute-old-student-all-download-view'
            }
        ];
        navItems.forEach(item => {
            Viewdashboarddata(item.nav, item.view);
        });

        $('#landing-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Headline = $(this).find('#website-headline').val();
            const VideoTagline = $(this).find('#website-video-tagline').val();
            const Video = $(this).find('#website-video')[0].files[0];
            if (Headline == '' || VideoTagline == '' || !Video) {
                $(this).find('.landing-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Video.size > 1000000) {
                $(this).find('.landing-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Video size should be less than 1MB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('update-landing-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#landing-content-view-data-form').find('.landing-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#landing-content-view-data-form').find('.landing-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#campus-images-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const campusimgTagline = $(this).find('#website-campus-images-tagline').val();
            const campusImg = $(this).find('#website-campus-images')[0].files[0];
            if (campusimgTagline == '' || !campusImg) {
                $(this).find('.campus-images-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (campusImg.size > 307200) {
                $(this).find('.campus-images-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Campus image size should be less than 300KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-campus-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#campus-images-content-view-data-form').find('.campus-images-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchCampusContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#campus-images-content-view-data-form').find('.campus-images-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#notices-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Noticecontent = $(this).find('#website-notices-content').val();
            const Noticefile = $(this).find('#website-notices-file')[0].files[0];
            if (Noticecontent == '' || !Noticefile) {
                $(this).find('.notices-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            $.post({
                url: "{{ route('create-notice-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#notices-content-view-data-form').find('.notices-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchNoticesContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#notices-content-view-data-form').find('.notices-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#courses-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Coursecontent = $(this).find('#website-course-about').val();
            const CourseImgTags = $(this).find('#website-course-image-tags').val();
            const CourseImg = $(this).find('#website-course-image')[0].files[0];
            if (Coursecontent == '' || CourseImgTags == '' || !CourseImg) {
                $(this).find('.courses-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (CourseImg.size > 256000) {
                $(this).find('.courses-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Course image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-course-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#courses-content-view-data-form').find('.courses-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchCoursesContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#courses-content-view-data-form').find('.courses-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#youtube-videos-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Videostags = $(this).find('#website-youtube-videos-images-tags').val();
            const VideosUrl = $(this).find('#website-youtube-videos-url').val();
            const Videosimg = $(this).find('#website-video-image')[0].files[0];
            if (Videostags == '' || VideosUrl == '' || !Videosimg) {
                $(this).find('.youtube-videos-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Videosimg.size > 307200) {
                $(this).find('.youtube-videos-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Video image file size should be less than 300KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-video-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#youtube-videos-content-view-data-form').find('.youtube-videos-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchVideoContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#youtube-videos-content-view-data-form').find('.youtube-videos-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#placement-partners-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Partnername = $(this).find('#website-partner-name').val();
            const Partnerimg = $(this).find('#website-partner-image')[0].files[0];
            if (Partnername == '' || !Partnerimg) {
                $(this).find('.placement-partners-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Partnerimg.size > 256000) {
                $(this).find('.placement-partners-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Partner image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-partner-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#placement-partners-content-view-data-form').find('.placement-partners-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchPlacementPartnerContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#placement-partners-content-view-data-form').find('.placement-partners-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#membership-images-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Membername = $(this).find('#website-member-name').val();
            const Memberimg = $(this).find('#website-member-image')[0].files[0];
            if (Membername == '' || !Memberimg) {
                $(this).find('.membership-images-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Memberimg.size > 256000) {
                $(this).find('.membership-images-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Member image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-member-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#membership-images-content-view-data-form').find('.membership-images-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchMemberContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#membership-images-content-view-data-form').find('.membership-images-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        $('#blogs-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Blogtitle = $(this).find('#website-blog-title').val();
            const Blogcontent = $(this).find('#website-blog-content').val();
            const Blogimg = $(this).find('#website-blog-image')[0].files[0];
            if (Blogtitle == '' || Blogcontent == '' || !Blogimg) {
                $(this).find('.blogs-content-view-data-form-result').html(`
                    
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Blogimg.size > 256000) {
                $(this).find('.blogs-content-view-data-form-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Blog image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-blog-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#blogs-content-view-data-form').find('.blogs-content-view-data-form-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        fetchBlogsContent();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#blogs-content-view-data-form').find('.blogs-content-view-data-form-result').html(`
                        
                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                }
            });
        });

        function fetchCampusContent() {
            $.get('{{ route("fetch-campus-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const campusImgUrl = '{{ url("storage/app/public") }}/' + item.campus_img;
                        const deleteUrl = '{{ route("delete-campus-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.img_tag}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${campusImgUrl}" alt="${item.img_tag}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-campus-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-campus-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="campus-img-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#campus-images-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchNoticesContent() {
            $.get('{{ route("fetch-notice-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const NoticeFileUrl = '{{ url("storage/app/public") }}/' + item.notice_file;
                        const deleteUrl = '{{ route("delete-notice-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.notice_content}</td>
                                    <td class="text-capitalize fze col-md-3 text-center" style="color: #7a0202 !important;">
                                         <a href="${NoticeFileUrl}" target="_blank" class="fze main-font"><i class="bi bi-filetype-pdf"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-notice-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-notice-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="notice-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#notices-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchCoursesContent() {
            $.get('{{ route("fetch-course-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const CourseImg = '{{ url("storage/app/public") }}/' + item.course_img;
                        const deleteUrl = '{{ route("delete-course-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-4 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.about_course}</td>
                                    <td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">
                                         <a href="${CourseImg}" target="_blank" class="fze main-font"><i class="bi bi-images"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                         ${item.course_img_tags}
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-course-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-course-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="course-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#courses-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchVideoContent() {
            $.get('{{ route("fetch-video-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const VideoImg = '{{ url("storage/app/public") }}/' + item.video_img;
                        const deleteUrl = '{{ route("delete-video-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-2 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.video_img_tag}</td>
                                    <td class="fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.video_url}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${VideoImg}" alt="${item.video_img_tag}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-youtube-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-youtube-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="youtube-video-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#youtube-videos-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchPlacementPartnerContent() {
            $.get('{{ route("fetch-partner-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const PartnerImg = '{{ url("storage/app/public") }}/' + item.partner_img;
                        const deleteUrl = '{{ route("delete-placement-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.partner_name}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${PartnerImg}" alt="${item.partner_name}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-placement-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-placement-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="placement-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#placement-partners-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchMemberContent() {
            $.get('{{ route("fetch-member-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const MemberImg = '{{ url("storage/app/public") }}/' + item.member_img;
                        const deleteUrl = '{{ route("delete-member-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.member_name}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${MemberImg}" alt="${item.member_name}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-member-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-member-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="member-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#membership-images-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchBlogsContent() {
            $.get('{{ route("fetch-blog-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const BlogImg = '{{ url("storage/app/public") }}/' + item.blog_image;
                        const deleteUrl = '{{ route("delete-blogs-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.blog_title}</td>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.blog_content}</td>
                                    <td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">
                                         <a href="${BlogImg}" target="_blank" class="fze main-font"><i class="bi bi-images"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-blogs-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-blog-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="blogs-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#blogs-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        setTimeout(() => {
            fetchCampusContent();
            fetchNoticesContent();
            fetchCoursesContent();
            fetchVideoContent();
            fetchPlacementPartnerContent();
            fetchMemberContent();
            fetchBlogsContent();
        }, 1000);

        $(document).on('submit', '.campus-img-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-result-images-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchCampusContent();
                },
                error: function(response) {
                    $('.show-result-images-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-campus-tr', function() {
            const Imgtagline = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-campus-modal-firstinput').val(Imgtagline);
            const campusId = $(this).data('id');
            $('#update-campus-modal').data('id', campusId);
        });

        $('#update-campus-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const campusId = $('#update-campus-modal').data('id');
            $.ajax({
                url: "{{ route('update-campus-content', ['id' => '__ID__']) }}".replace('__ID__', campusId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-campus-modal-form').find('.update-campus-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchCampusContent();
                        setTimeout(() => {
                            $('#update-campus-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-campus-modal-form').find('.update-campus-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-campus-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.notice-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-result-notice-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchNoticesContent();
                },
                error: function(response) {
                    $('.show-result-notice-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-notice-tr', function() {
            const noticeContent = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-notice-modal-firstinput').val(noticeContent);
            const noticeId = $(this).data('id');
            $('#update-notice-modal').data('id', noticeId);
        });

        $('#update-notice-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const noticeId = $('#update-notice-modal').data('id');
            $.ajax({
                url: "{{ route('update-notice-content', ['id' => '__ID__']) }}".replace('__ID__', noticeId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-notice-modal').find('.update-notice-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchNoticesContent();
                        setTimeout(() => {
                            $('#update-notice-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-notice-modal').find('.update-notice-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-notice-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.course-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-result-courses-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchCoursesContent();
                },
                error: function(response) {
                    $('.show-result-courses-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-course-tr', function() {
            const CourseContent = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-course-modal-firstinput').val(CourseContent);
            const CourseImgtags = $(this).closest('tr').find('td').eq(2).text().trim();
            $('#update-course-modal-thirdinput').val(CourseImgtags);
            const courseId = $(this).data('id');
            $('#update-course-modal').data('id', courseId);
        });

        $('#update-course-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const courseId = $('#update-course-modal').data('id');
            $.ajax({
                url: "{{ route('update-course-content', ['id' => '__ID__']) }}".replace('__ID__', courseId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-course-modal').find('.update-course-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchCoursesContent();
                        setTimeout(() => {
                            $('#update-course-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-course-modal').find('.update-course-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-course-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.youtube-video-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-youtube-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchVideoContent();
                },
                error: function(response) {
                    $('.show-youtube-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-youtube-tr', function() {
            const VideoimgTags = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-youtube-modal-firstinput').val(VideoimgTags);
            const VideoUrl = $(this).closest('tr').find('td').eq(1).text().trim();
            $('#update-youtube-modal-thirdinput').val(VideoUrl);
            const videoId = $(this).data('id');
            $('#update-youtube-modal').data('id', videoId);
        });

        $('#update-youtube-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const videoId = $('#update-youtube-modal').data('id');
            $.ajax({
                url: "{{ route('update-youtube-content', ['id' => '__ID__']) }}".replace('__ID__', videoId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-youtube-modal').find('.update-youtube-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchVideoContent();
                        setTimeout(() => {
                            $('#update-youtube-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-youtube-modal').find('.update-youtube-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-youtube-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.placement-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-placement-partners-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchPlacementPartnerContent();
                },
                error: function(response) {
                    $('.show-placement-partners-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-placement-tr', function() {
            const partnerName = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-placement-modal-firstinput').val(partnerName);
            const PartnerId = $(this).data('id');
            $('#update-placement-modal').data('id', PartnerId);
        });

        $('#update-placement-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const partnerId = $('#update-placement-modal').data('id');
            $.ajax({
                url: "{{ route('update-partner-content', ['id' => '__ID__']) }}".replace('__ID__', partnerId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-placement-modal').find('.update-placement-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchPlacementPartnerContent();
                        setTimeout(() => {
                            $('#update-placement-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-placement-modal').find('.update-placement-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-placement-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.member-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-member-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchMemberContent();
                },
                error: function(response) {
                    $('.show-member-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-member-tr', function() {
            const memberName = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-member-modal-firstinput').val(memberName);
            const MemberId = $(this).data('id');
            $('#update-member-modal').data('id', MemberId);
        });

        $('#update-member-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const MemberId = $('#update-member-modal').data('id');
            $.ajax({
                url: "{{ route('update-member-content', ['id' => '__ID__']) }}".replace('__ID__', MemberId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-member-modal').find('.update-member-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchMemberContent();
                        setTimeout(() => {
                            $('#update-member-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-member-modal').find('.update-member-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-member-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.blogs-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-blogs-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    fetchBlogsContent();
                },
                error: function(response) {
                    $('.show-blogs-content-view-data').html(`                        
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                }
            });
        });

        $(document).on('click', '.update-blogs-tr', function() {
            const BlogTitle = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-blog-modal-firstinput').val(BlogTitle);
            const BlogContent = $(this).closest('tr').find('td').eq(1).text().trim();
            $('#update-blog-modal-thirdinput').val(BlogContent);
            const BlogImg = $(this).data('id');
            $('#update-blog-modal').data('id', BlogImg);
        });

        $('#update-blog-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const MemberId = $('#update-blog-modal').data('id');
            $.ajax({
                url: "{{ route('update-blog-content', ['id' => '__ID__']) }}".replace('__ID__', MemberId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-blog-modal').find('.update-blog-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchBlogsContent();
                        setTimeout(() => {
                            $('#update-blog-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-blog-modal').find('.update-blog-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-blog-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $('#students-navsubmenu').on('click', '.list-group-item', function() {
            $('#students-navsubmenu').hide();
        });
        $('#old-students-navsubmenu').on('click', '.list-group-item', function() {
            $('#old-students-navsubmenu').hide();
        });
        $('#academics-navsubmenu').on('click', '.list-group-item', function() {
            $('#academics-navsubmenu').hide();
        });
        $('#institutes-navsubmenu').on('click', '.list-group-item', function() {
            $('#institutes-navsubmenu').hide();
        });

        $('.online-application-view-data .list-group').find('.list-group-item').on('click', function() {
            $(this).siblings().removeClass('student-application-list').addClass('bg-transparent');
            $(this).removeClass('bg-transparent').addClass('student-application-list');
        });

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

        $('.online-application-view-data .payment-details-form .applicant-payment-mode').hide();
        $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').hide();
        $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').hide();
        $(document).on('click', '.applicant-payment-done', function() {
            $('.online-application-view-data .payment-details-form .applicant-payment-mode').slideToggle();
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').hide();
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').hide();
        });
        $(document).on('click', '.applicant-payment-mode-online-form', function() {
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').hide();
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').slideToggle();
        });
        $(document).on('click', '.applicant-payment-mode-offline-form', function() {
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-online').hide();
            $('.online-application-view-data .payment-details-form .applicant-payment-mode-offline').slideToggle();
        });
        $(document).on('submit', '#academic-pg-details-form-view', function(e) {
            e.preventDefault();
            let PgCollegeorInstitution = $('#academic-pg-details-form-view #applicant-class-professionalinstitution').val();
            let PgUniversityorBoardorCouncil = $('#academic-pg-details-form-view #applicant-class-professionalboard').val();
            let PgFullmarks = $('#academic-pg-details-form-view #applicant-class-professionalfullmarks').val();
            let PgMarksObtained = $('#academic-pg-details-form-view #applicant-class-professionalmarksobtained').val();
            let PgSupportedDocument = $('#academic-pg-details-form-view #applicant-class-professionalsupporteddocument')[0].files[0];
            let formData = new FormData(this);

            if (PgCollegeorInstitution == '' || PgUniversityorBoardorCouncil == "" || PgFullmarks == '' || PgMarksObtained == '' || !PgSupportedDocument) {
                $('#academic-pg-details-form-view .academic-pg-details-form-view-result').html(`
                    
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    
                    `);

                setTimeout(() => {
                    $('#academic-pg-details-form-view .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-student-academic-pg-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#academic-pg-details-form-view').find('.academic-pg-details-form-view-result').html(`
                            
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);

                        setTimeout(() => {
                            $('#academic-pg-details-form-view .btn-close').click();
                        }, 2000);
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#academic-pg-details-form-view').find('.academic-pg-details-form-view-result').html(`
                        
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        
                        `);

                    setTimeout(() => {
                        $('#academic-pg-details-form-view .btn-close').click();
                    }, 2000);
                }
            });
        });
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
                url: "{{ route('add-student-personal-details') }}",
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
                        $(document).find('#student-enrollment-no, #student-enrollment-no-two, #student-enrollment-no-three, #student-enrollment-no-four').val(response.enrollment_no);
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

        $(this).on('click', '.approved-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('approved-online-admission') }}",
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == 200) {
                        $(document).find('.result-online-application-from-website-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                        `);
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
        $(this).on('click', '.reject-btn', function() {
            let id = $(this).data('id');
            $(document).find('#student-online-id').val(id);
        });
        $(this).on('click', '.delete-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('delete-online-admission') }}",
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

        $(this).find('.online-application-student-table').DataTable();
        $(this).find('.department-view-table').DataTable();

        $('#reject-online-studentmodal .save-online-reject-reason').on('click', function() {
            const val = $('#reject-online-studentmodal #reject-online-studentreason').val();
            const id = $('#reject-online-studentmodal #student-online-id').val();

            $.ajax({
                url: "{{ route('reject-online-admission') }}",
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

        $(this).on('submit', '#add-course-admin', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('add-course-admin') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('.course-add-view .result-course-add').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('.course-add-view .result-course-add').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.course-add-view .result-course-add').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });
        $('input').on('input', function() {
            let admissionFees = parseFloat($('#academic-admission-fees').val()) || 0;
            let semesterFees = parseFloat($('#academic-semoryearly-fees').val()) || 0;
            let registrationFees = parseFloat($('#academic-registration-fees').val()) || 0;
            let SemorYearCount = parseFloat($('#choose-sem-or-year-count').val()) || 0;
            let totalFees = (admissionFees + (semesterFees * SemorYearCount) + registrationFees);
            $('#academic-total-fees').val(totalFees);
        });

        $(this).on('submit', '#add-department-admin', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('add-course-department') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('.department-add-view .department-result-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        form.trigger('reset');
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('click', '.edit-department', function() {
            let departmentName = $(this).closest('tr').find('td').eq(0).text();
            let departmentDes = $(this).closest('tr').find('td').eq(1).text();
            let id = $(this).data('id');

            $(document).find('#edit-department-form #department-name').val(departmentName);
            $(document).find('#edit-department-form #department-description').val(departmentDes);
            $(document).find('#edit-department-form #id').val(id);
        });

        $(this).on('submit', '#edit-department-form', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('update-department') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('#edit-department-form .view-result-edit-department').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        form.trigger('reset');
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('#edit-department-form .view-result-edit-department').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('#edit-department-form .view-result-edit-department').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('click', '.delete-department', function() {
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('delete-department') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('.department-add-view .department-result-view').html(`
                            
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            
                            `);
                        form.trigger('reset');
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('change', '#choose-syllabus-department', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('course-fetch') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: val
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('#choose-syllabus-course').html('<option value="">Choose Course</option>');
                        $.each(response.course, function(index, value) {
                            $('#choose-syllabus-course').append(`
                                    <option value="${value.academic_course_name}" class="text-capitalize main-font fze">${value.academic_course_name}</option>
                                `);
                        });
                    }
                }
            });
        });

        $(this).on('change', '#choose-syllabus-course', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('duration-fetch') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: val
                },
                success: function(response) {
                    if (response.status == 200) {
                        $.each(response.course, function(index, value) {
                            $(document).find('#choose-course-duration').val(value.choose_duration);
                            $(document).find('#choose-course-yearorsemester').val(value.choose_sem_or_year);

                            $('#add-syllabus-admin .choose-syllabus-details').empty();

                            addSubjectForm(value);
                        });

                        $(document).on('click', '.add-subject-btn', function() {
                            const courseValue = response.course[0];
                            const $currentForm = $(this).closest('.subject-form');
                            const $clone = $currentForm.clone(true, true);

                            $clone.find('input').val('');
                            $clone.find('textarea').val('');

                            $currentForm.after($clone);
                        });

                        $(document).on('click', '.remove-subject-btn', function() {
                            const $currentForm = $(this).closest('.subject-form');
                            if ($('.subject-form').length > 1) {
                                $currentForm.remove();
                            } else {
                                alert('At least one subject form should remain.');
                            }
                        });

                        function addSubjectForm(value) {
                            const type = value.choose_sem_or_year;
                            const durationStr = value.choose_duration;
                            const isDurationInMonths = typeof durationStr === 'string' && durationStr.toLowerCase().includes('months');
                            const duration = isDurationInMonths ? null : parseInt(durationStr.match(/\d+/)?.[0] || "0", 10);

                            const semCount = parseInt(value.choose_sem_or_year_count || "0", 10);
                            const formCount = type === 'Semester' ? semCount : (type === 'Year' ? duration : 1);

                            for (let formIndex = 1; formIndex <= formCount; formIndex++) {
                                const buttonsHTML = `
                                    <div class="col-md-6 pe-1">
                                        <button type="button" class="btn btn-success shadow-none border-0 fze text-capitalize w-100 add-subject-btn">Add Subject</button>
                                    </div>
                                    <div class="col-md-6 ps-1">
                                        <button type="button" class="btn btn-danger shadow-none border-0 fze text-capitalize w-100 remove-subject-btn">Remove Subject</button>
                                    </div>
                                `;

                                const formHTML = `
                                            <div class="card border-0 shadow-sm mb-3 subject-form">
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="row mb-2">
                                                            <div class="col pe-2">
                                                                <select class="form-select shadow-none text-capitalize main-font fze choose-year" name="syllbus-choose-year[]">
                                                                    <option value="">Choose Year</option>
                                                                </select>
                                                            </div>
                                                            <div class="col">
                                                                <select class="form-select shadow-none text-capitalize main-font fze choose-semester" name="syllabus-choose-semester[]">
                                                                    <option value="">Choose Semester</option>
                                                                </select>
                                                            </div>                                                 
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label class="form-label text-capitalize main-font fze">Subject Name</label>
                                                            <input type="text" class="form-control main-font fze shadow-none" name="syllabus-subject-name[]" placeholder="Enter Subject Name">
                                                        </div>
                                                        <div class="col-md-6 mb-2 pe-1">
                                                            <label class="form-label text-capitalize main-font fze">Theory Max Marks</label>
                                                            <input type="text" class="form-control main-font fze shadow-none" name="syllabus-theory-max-marks[]" placeholder="Enter Theory Max Marks">
                                                        </div>
                                                        <div class="col-md-6 mb-2 ps-1">
                                                            <label class="form-label text-capitalize main-font fze">Theory Max Hours</label>
                                                            <input type="text" class="form-control main-font fze shadow-none" name="syllabus-theory-max-hours[]" placeholder="Enter Theory Max Hours">
                                                        </div>
                                                        <div class="col-md-6 mb-2 pe-1">
                                                            <label class="form-label text-capitalize main-font fze">Practical Max Marks</label>
                                                            <input type="text" class="form-control main-font fze shadow-none" name="syllabus-practical-max-marks[]" placeholder="Enter Practical Max Marks">
                                                        </div>
                                                        <div class="col-md-6 mb-2 ps-1">
                                                            <label class="form-label text-capitalize main-font fze">Practical Max Hours</label>
                                                            <input type="text" class="form-control main-font fze shadow-none" name="syllabus-practical-max-hours[]" placeholder="Enter Practical Max Hours">
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label class="form-label text-capitalize main-font fze">Topic</label>
                                                            <textarea class="form-control main-font fze shadow-none" style="height: 150px;" name="syllabus-topic[]" placeholder="Enter Syllabus Topic"></textarea>
                                                        </div>
                                                        ${buttonsHTML}
                                                    </div>
                                                </div>
                                            </div>
                                        `;

                                const $form = $(formHTML);
                                const $yearSelect = $form.find('.choose-year');
                                const $semesterSelect = $form.find('.choose-semester');

                                if (type === 'Year' && !isNaN(duration) && duration > 0) {
                                    for (let i = 1; i <= duration; i++) {
                                        const label = `${i}${getOrdinalSuffix(i)} Year`;
                                        $yearSelect.append(`<option value="${label}">${label}</option>`);
                                    }
                                }

                                if (type === 'Semester' && !isNaN(semCount) && semCount > 0) {
                                    for (let i = 1; i <= semCount; i++) {
                                        const label = `${i}${getOrdinalSuffix(i)} Semester`;
                                        $semesterSelect.append(`<option value="${label}">${label}</option>`);
                                    }
                                    for (let i = 1; i <= duration; i++) {
                                        const label = `${i}${getOrdinalSuffix(i)} Year`;
                                        $yearSelect.append(`<option value="${label}">${label}</option>`);
                                    }
                                }

                                if (isDurationInMonths) {
                                    $yearSelect.closest('.col').hide();
                                } else if (type === 'Year') {
                                    $semesterSelect.closest('.col').hide();
                                } else if (type !== 'Semester') {
                                    $semesterSelect.closest('.col').hide();
                                    $yearSelect.closest('.col').hide();
                                }

                                $('#add-syllabus-admin .choose-syllabus-details').append($form);
                            }
                        }

                        function getOrdinalSuffix(i) {
                            const j = i % 10,
                                k = i % 100;
                            if (j === 1 && k !== 11) return "st";
                            if (j === 2 && k !== 12) return "nd";
                            if (j === 3 && k !== 13) return "rd";
                            return "th";
                        }
                    }
                }
            });
        });

        $(this).on('submit', '#add-syllabus-admin', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('add-syllabus') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    $(document).find('.show-result-of-syllabus').html(`
                        <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                            <strong>${response.message}</strong>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        `);
                }

            });
        });

        $(this).on('submit', '#add-institute', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('add-institute') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    $('.result-institute-add').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message || 'Institute added successfully!'}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    form.trigger('reset');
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

                    $('.result-institute-add').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                ${message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });

        });

        $(document).find('.institute-table').DataTable();

        function FetchCourses() {
            $(document).on('change', '.department-choose-for-course-view', function() {
                let val = $(this).val();
                $.ajax({
                    url: "{{ route('fetchcourse-by-department') }}",
                    method: 'POST',
                    data: {
                        department: val,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.status == 200) {
                            $('#view-courses-table').empty();
                            $.each(response.data, function(index, value) {
                                $('#view-courses-table').append(`                    
                                    <tr>
                                        <th scope="row" class="text-capitalize main-font fze text-start">${index + 1}</th>
                                        <td class="text-capitalize main-font fze">${value.choose_course}</td>
                                        <td class="text-capitalize main-font fze">${value.academic_course_name}</td>
                                        <td class="text-capitalize main-font fze">${value.academic_course_short_name}</td>
                                        <td class="text-capitalize main-font fze">${value.choose_eligibility}</td>
                                        <td class="text-capitalize main-font fze">${value.choose_duration}</td>
                                        <td class="text-capitalize main-font fze">${value.choose_sem_or_year}</td>
                                        <td class="text-capitalize main-font fze">${value.choose_sem_or_year_count}</td>
                                        <td class="text-capitalize main-font fze">${value.academic_admission_fees}</td>
                                        <td class="text-capitalize main-font fze">${value.academic_registration_fees}</td>
                                        <td class="text-capitalize main-font fze">${value.academic_semoryearly_fees}</td>
                                        <td class="text-capitalize main-font fze">${value.academic_total_fees}</td>
                                        <td class="text-capitalize main-font fze">
                                        <button type="button" class="btn btn-primary shadow-none border-0 fze update-academic-course" data-bs-toggle="modal" data-bs-target="#edit-academic-course-modal" data-id="${value.id}"><i class="fa-solid fa-pen-to-square"></i></button>
                                        <button type="button" class="btn btn-danger shadow-none border-0 fze delete-academic-course" data-id="${value.id}"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>                                
                                `);
                            });
                        } else {
                            $('#view-courses-table').html(`<tr><td colspan="13">No Course Available for choosen department!</td></tr>`);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'An error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        $('#view-courses-table').html(`<tr><td colspan="13">${errorMessage}</td></tr>`);
                    }
                });
            });
        }

        FetchCourses();

        $(document).on('click', '.delete-academic-course', function() {
            let id = $(this).data('id');

            $.ajax({
                url: "{{ route('delete-academic-course') }}",
                method: 'DELETE',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status === 200) {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                        $('.department-choose-for-course-view').trigger('change');
                        FetchCourses();
                    } else {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>Something went wrong: ${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>${xhr.responseJSON.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    } else if (xhr.status === 404) {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>Course Not Found!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    } else {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>An Unexpected Error Occured!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                        
                        `);
                    }
                }
            });
        });
        $(document).on('click', '.update-academic-course', function() {
            let id = $(this).data('id');
            let department = $(this).closest('tr').find('td').eq(0).text();
            let coursename = $(this).closest('tr').find('td').eq(1).text();
            let shortname = $(this).closest('tr').find('td').eq(2).text();
            let eligibility = $(this).closest('tr').find('td').eq(3).text();
            let duration = $(this).closest('tr').find('td').eq(4).text();
            let semoryear = $(this).closest('tr').find('td').eq(5).text();
            let semyearcount = $(this).closest('tr').find('td').eq(6).text();
            let admissionfee = $(this).closest('tr').find('td').eq(7).text();
            let registrationfee = $(this).closest('tr').find('td').eq(8).text();
            let semyearltfee = $(this).closest('tr').find('td').eq(9).text();
            let totalfee = $(this).closest('tr').find('td').eq(10).text();

            $(document).find('#update-academic-course-form #id').val(id);
            $(document).find('#update-academic-course-form #department-name').val(department);
            $(document).find('#update-academic-course-form #course-name').val(coursename);
            $(document).find('#update-academic-course-form #short-name').val(shortname);
            $(document).find('#update-academic-course-form #choose-eligibility').val(eligibility);
            $(document).find('#update-academic-course-form #choose-duration').val(duration);
            $(document).find('#update-academic-course-form #choose-sem-or-year').val(semoryear);
            $(document).find('#update-academic-course-form #choose-sem-or-year-count').val(semyearcount);
            $(document).find('#update-academic-course-form #academic-admission-fees').val(admissionfee);
            $(document).find('#update-academic-course-form #academic-registration-fees').val(registrationfee);
            $(document).find('#update-academic-course-form #academic-semoryearly-fees').val(semyearltfee);
            $(document).find('#update-academic-course-form #academic-total-fees').val(totalfee);
        });

        $(document).on('submit', '#update-academic-course-form', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('update-academic-course') }}",
                method: 'PATCH',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $(document).find('.result-update-academic-course-form').html(`
                              <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                  
                        `);
                    }
                }
            });
        });

        $(document).find('.admin-application-table').DataTable();

        $(this).on('change', '#applicant-course-department', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('course-fetch') }}",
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

        $(this).on('submit', '#controller-signature', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('add-signature') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        form.find('.controller-signature-result-view').html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>${response.message}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        `);
                    }
                },
                error: function(xhr) {
                    let responsemessage = xhr.responseText;
                    form.find('.controller-signature-result-view').html(`
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>${responsemessage}</strong>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    `);
                }
            });
        });

        $(this).find('.syllabus-view-table').DataTable();

        $(this).find('.old-application-student-table').DataTable();

        $(this).on('submit', '#old-student-admission', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('old-student-admission') }}",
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

        $(this).on('change', '#old-course-department', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('course-fetch') }}",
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

        $(this).on('click', '.edit-syllabus-content', function() {
            let id = $(this).data('id');
            let department = $(this).closest('tr').find('td').eq(0).text();
            let course = $(this).closest('tr').find('td').eq(1).text();
            let year = $(this).closest('tr').find('td').eq(2).text();
            let semester = $(this).closest('tr').find('td').eq(3).text();
            let subject = $(this).closest('tr').find('td').eq(4).text();
            let tmmarks = $(this).closest('tr').find('td').eq(5).text();
            let tmmhrs = $(this).closest('tr').find('td').eq(6).text();
            let pmmarks = $(this).closest('tr').find('td').eq(7).text();
            let pmhrs = $(this).closest('tr').find('td').eq(8).text();
            let description = $(this).closest('tr').find('td').eq(9).text();

            $('#syllabus-edit-form #syllabus-id').val(id);
            $('#syllabus-edit-form #syllabus-department').val(department);
            $('#syllabus-edit-form #syllabus-course').val(course);
            $('#syllabus-edit-form #syllabus-year').val(year);
            $('#syllabus-edit-form #syllabus-semester').val(semester);
            $('#syllabus-edit-form #syllabus-subject').val(subject);
            $('#syllabus-edit-form #syllabus-tmmarks').val(tmmarks);
            $('#syllabus-edit-form #syllabus-tmhours').val(tmmhrs);
            $('#syllabus-edit-form #syllabus-pmmarks').val(pmmarks);
            $('#syllabus-edit-form #syllabus-pmhours').val(pmhrs);
            $('#syllabus-edit-form #syllabus-topic').val(description);
        });

        $(this).find('.online-marks-entry-table').DataTable();
        $(this).find('.online-all-download-table').DataTable();

        $(this).on('click', '.institute-approved-btn', function() {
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

        $(this).on('click', '.institute-reject-btn', function() {
            let id = $(this).data('id');
            $(document).find('#student-institute-id').val(id);
        });

        $('#reject-institute-studentmodal .save-institute-reject-reason').on('click', function() {
            const val = $('#reject-institute-studentmodal #reject-institute-studentreason').val();
            const id = $('#reject-institute-studentmodal #student-institute-id').val();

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
                        $('.show-result-institute-application').html(`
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
                        $('.show-result-institute-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message ?? response.error}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.show-result-institute-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('click', '.institute-delete-btn', function() {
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

        $(this).on('click', '.approve-institute-old-students', function() {
            let enroll = $(this).data('enrollmentno');

            $.post({
                url: "{{ route('approve-centre-old-student') }}",
                data: {
                    enroll: enroll,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response){
                    if(response.status == 200){
                        $(document).find('.view-result-old-students-from-centre').html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>${response.message}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        
                        `);
                    }
                }
            });
        });

        $(this).on('click', '.reject-institute-old-students', function() {
            let id = $(this).data('id');
            $(document).find('#student-institute-old-id').val(id);
        });

        $('#reject-institute-old-studentmodal .save-institute-old-reject-reason').on('click', function() {
            const val = $('#reject-institute-old-studentmodal #reject-institute-old-studentreason').val();
            const id = $('#reject-institute-old-studentmodal #student-institute-old-id').val();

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
                        $('.show-result-institute-old-application').html(`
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
                        $('.show-result-institute-old-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message ?? response.error}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.show-result-institute-old-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });
    });
</script>