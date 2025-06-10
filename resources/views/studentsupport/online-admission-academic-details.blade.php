<x-online-admission pgheading="Online Admission - Academic Details">
    @if(session('success'))
    <div class="alert alert-success fze alert-dismissible fade show" role="alert">
        <strong>{{ session('success') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <form action="{{ route('upload-academic-details') }}" method="POST">
        @csrf
        <input type="hidden" name="application_no" value="{{ session('applicationo') }}">
        <div class="mb-3">
            <select class="text-capitalize form-select shadow-none fze main-font" id="last-qualification" name="last-qualification">
                <option class="text-capitalize main-font fze">Choose Your Last Qualification</option>
                <option value="10th Plus or Equivalent" class="text-capitalize main-font fze">10th Plus or Equivalent</option>
                <option value="12th Plus or Equivalent" class="text-capitalize main-font fze">12th Plus or Equivalent</option>
                <option value="Diploma in a Relevant Field" class="text-capitalize main-font fze">Diploma in a Relevant Field</option>
            </select>
            @error('last-qualification')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>
        <div class="field-upload">
            <div class="row for-diploma">
                <div class="col-md-6 pe-1 mb-2">
                    <label for="class-tenth-document-1" class="form-label text-capitalize main-font fze">10th document (max: 30KB)</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-tenth-document-1" name="class-tenth-document[]">
                    @error('class-tenth-document.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-md-6 ps-1 mb-2">
                    <label for="class-twelveth-document" class="form-label text-capitalize main-font fze">12th document (max: 30KB)</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-twelveth-document" name="class-twelveth-document[]">
                    @error('class-twelveth-document.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col">
                    <label for="diploma-document" class="form-label text-capitalize main-font fze">Diploma document (max: 30KB)</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="diploma-document" name="diploma-document[]">
                    @error('diploma-document.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row for-twelveth gap-2">
                <div class="col">
                    <label for="class-tenth-document-2" class="form-label text-capitalize main-font fze">10th document (max: 30KB)</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-tenth-document-2" name="class-tenth-document[]">
                    @error('class-tenth-document.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col">
                    <label for="class-twelveth-document" class="form-label text-capitalize main-font fze">12th document (max: 30KB)</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-twelveth-document" name="class-twelveth-document[]">
                    @error('class-twelveth-document.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="row for-tenth">
                <div class="col">
                    <label for="class-tenth-document-3" class="form-label text-capitalize main-font fze">10th document (max: 30KB)</label>
                    <input type="file" accept=".pdf" class="form-control main-font fze shadow-none" id="class-tenth-document-3" name="class-tenth-document[]">
                    @error('class-tenth-document.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-outline-success w-100 fze mt-3">Submit</button>
    </form>
    @section('page-js')
    <script>
        $(document).ready(function() {
            $('.for-diploma, .for-twelveth, .for-tenth').hide();

            $('#last-qualification').on('change', function() {
                const lq = $(this).val();

                if (lq === '10th Plus or Equivalent') {
                    $('.for-tenth').show() && $('.for-twelveth, .for-diploma').hide();
                } else if (lq === '12th Plus or Equivalent') {
                    $('.for-twelveth').show() && $('.for-tenth, .for-diploma').hide();
                } else if (lq === 'Diploma in a Relevant Field') {
                    $('.for-diploma').show() && $('.for-tenth, .for-twelveth').hide();
                }
            });
        });
    </script>
    @endsection
</x-online-admission>