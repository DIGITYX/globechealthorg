<div class="nav-old-students-admission-view h-100">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <form>
                        <div class="row">
                            <h3 class="text-uppercase fze main-font fw-semibold mb-3">personal details</h3>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="old-name" class="form-label text-capitalize main-font fze">name</label>
                                <input type="text" class="form-control shadow-none fze" id="old-name" name="old-name">
                            </div>
                            <div class="col-md-6 ps-1 mb-2">
                                <label for="old-fathername" class="form-label text-capitalize main-font fze">father's name</label>
                                <input type="text" class="form-control shadow-none fze" id="old-fathername" name="old-fathername">
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="old-mothername" class="form-label text-capitalize main-font fze">mother's name</label>
                                <input type="text" class="form-control shadow-none fze" id="old-mothername" name="old-mothername">
                            </div>
                            <div class="col-md-6 ps-1 mb-2">
                                <label for="old-email" class="form-label text-capitalize main-font fze">email id</label>
                                <input type="email" class="form-control shadow-none fze" id="old-email" name="old-email">
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <label for="old-aadhaar-no" class="form-label text-capitalize main-font fze">aadhaar no</label>
                                <input type="number" class="form-control shadow-none fze" id="old-aadhaar-no" name="old-aadhaar-no">
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-caste" name="old-caste" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Category</option>
                                    <option value="Unreversed" class="main-font fze">Unreversed</option>
                                    <option value="SC" class="main-font fze">SC</option>
                                    <option value="ST" class="main-font fze">ST</option>
                                    <option value="OBC" class="main-font fze">OBC</option>
                                    <option value="Economically Weaker Section" class="main-font fze">Economically Weaker Section</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-gender" name="old-gender" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Gender</option>
                                    <option value="Male" class="main-font fze">Male</option>
                                    <option value="Female" class="main-font fze">Female</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-religion" name="old-religion" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Religion</option>
                                    <option value="Hindu" class="main-font fze">Hindu</option>
                                    <option value="Muslim" class="main-font fze">Muslim</option>
                                    <option value="Chirstan" class="main-font fze">Chirstan</option>
                                    <option value="Sikh" class="main-font fze">Sikh</option>
                                    <option value="Jain" class="main-font fze">Jain</option>
                                    <option value="Buddhist" class="main-font fze">Buddhist</option>
                                    <option value="Parsi" class="main-font fze">Parsi</option>
                                    <option value="Jews" class="main-font fze">Jews</option>
                                    <option value="Others" class="main-font fze">Others</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-physicallychallenged" name="old-physicallychallenged" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Physically Challenged?</option>
                                    <option value="Yes" class="main-font fze">Yes</option>
                                    <option value="No" class="main-font fze">No</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-blood-grp" name="old-blood-grp" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Blood Group</option>
                                    <option value="A+" class="main-font fze">A+</option>
                                    <option value="A-" class="main-font fze">A-</option>
                                    <option value="B+" class="main-font fze">B+</option>
                                    <option value="B-" class="main-font fze">B-</option>
                                    <option value="AB+" class="main-font fze">AB+</option>
                                    <option value="AB-" class="main-font fze">AB-</option>
                                    <option value="O+" class="main-font fze">O+</option>
                                    <option value="O-" class="main-font fze">O-</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-course-department" name="old-course-department" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department</option>
                                    @forelse($departmentView as $department)
                                    <option value="{{ $department->academic_department_name }}" class="text-capitalize main-font fze">{{ $department->academic_department_name }}</option>
                                    @empty
                                    <option value="" class="text-capitalize main-font fze">no department found</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-course" name="old-course" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                </select>
                            </div>
                            <div class="col-md-6 pe-1 mb-2">
                                <select id="old-session" name="old-session" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Session</option>

                                    @php
                                    $currentYear = \Carbon\Carbon::now()->year - 4;
                                    $years = [];

                                    for ($year = 2014; $year <= $currentYear; $year++) {
                                        $years[]=$year;
                                        }
                                        @endphp

                                        @foreach($years as $year)
                                        <option value="{{ $year }}" class="main-font fze text-capitalize">{{ $year }}</option>
                                        @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 ps-1">
                                <select id="old-course" name="old-course" class="form-select shadow-none main-font fze">
                                    <option value="" class="main-font fze text-capitalize">Choose Department First</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success px-4 py-2 mt-3">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>