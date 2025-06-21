<div class="nav-institute-add-view">
    <div class="card border-0 shadow bg-light">
        <div class="card-body">
            <form id="add-institute">
                @csrf
                <div class="result-institute-add"></div>
                <div class="mb-3">
                    <label for="institute-name" class="form-label text-capitalize fze main-font">institute name</label>
                    <input type="text" class="form-control shadow-none fze main-font" id="institute-name" name="institute-name">
                </div>
                <div class="mb-3">
                    <label for="institute-code" class="form-label text-capitalize fze main-font">institute code</label>
                    <input type="text" class="form-control shadow-none fze main-font" id="institute-code" name="institute-code">
                </div>
                <div class="mb-3">
                    <label for="institute-email" class="form-label text-capitalize fze main-font">email</label>
                    <input type="email" class="form-control shadow-none fze main-font" id="institute-email" name="institute-email">
                </div>
                <div class="mb-3">
                    <label for="institute-date" class="form-label text-capitalize fze main-font">start date</label>
                    <input type="date" class="form-control shadow-none fze main-font" id="institute-date" name="institute-date">
                </div>
                <div class="mb-3">
                    <label for="institute-end-date" class="form-label text-capitalize fze main-font">end date</label>
                    <input type="date" class="form-control shadow-none fze main-font" id="institute-end-date" name="institute-end-date">
                </div>
                <button type="submit" class="btn btn-success ps-4 py-2 fze">Submit</button>
            </form>
        </div>
    </div>
    <div class="card border-0 shadow bg-light mt-3">
        <div class="card-body">
            <table class="table table-hover table-striped table-bordered table-responsive institute-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center fze main-font text-capitalize">sl. no.</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">institute name</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">institute code</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">institute email</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">start date</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">end date</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">password</th>
                        <th scope="col" class="text-center fze main-font text-capitalize">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instituteView as $institute)
                    <tr>
                        <th scope="row" class="text-center fze main-font text-capitalize">{{ $loop->iteration }}</th>
                        <td class="fze main-font text-capitalize">{{ $institute->institute_name }}</td>
                        <td class="fze main-font text-capitalize">{{ $institute->institute_code }}</td>
                        <td class="fze main-font">{{ $institute->institute_email }}</td>
                        <td class="fze main-font text-capitalize">{{ $institute->institute_date }}</td>
                        <td class="fze main-font text-capitalize">{{ $institute->institute_end_date }}</td>
                        <td class="fze main-font text-capitalize">{{ $institute->password_show }}</td>
                        <td class="fze main-font text-capitalize"></td>
                    </tr>
                    @empty
                    <tr>
                        <th scope="row" class="text-center fze main-font text-capitalize">Null</th>
                        <td class="fze main-font text-capitalize">Null</td>
                        <td class="fze main-font text-capitalize">Null</td>
                        <td class="fze main-font text-capitalize">Null</td>
                        <td class="fze main-font text-capitalize">Null</td>
                        <td class="fze main-font text-capitalize">Null</td>
                        <td class="fze main-font text-capitalize">Null</td>
                        <td class="fze main-font text-capitalize">Null</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>