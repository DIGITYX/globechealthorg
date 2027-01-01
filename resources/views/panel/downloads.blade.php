<x-panel-page title="Downloads — files published for students and centres" :back="route('admindashboard')" back-label="Admin panel">
    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger py-2"><ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="pp-card mb-3">
        <h2>{{ $edit ? 'Edit this file' : 'Publish a file' }}</h2>
        <p class="small text-muted">
            Whatever you put here appears on the public <a href="{{ route('downloads') }}" target="_blank" rel="noopener">downloads page</a>,
            grouped under its category. A file is never deleted &mdash; switch it off and it comes off the
            page while the record of what was published stays.
        </p>
        <form method="POST" action="{{ $edit ? route('admin-downloads-save-one', $edit->id) : route('admin-downloads-save') }}"
              enctype="multipart/form-data" class="row g-2">
            @csrf
            <div class="col-md-6">
                <label for="dl-title" class="form-label small mb-0">Title</label>
                <input id="dl-title" name="title" class="form-control" maxlength="200" required
                       value="{{ old('title', $edit->title ?? '') }}" placeholder="e.g. Admission form 2027">
            </div>
            <div class="col-md-4">
                <label for="dl-category" class="form-label small mb-0">Category</label>
                <select id="dl-category" name="category" class="form-select" required>
                    @foreach ($categories as $c)
                        <option value="{{ $c }}" @selected(old('category', $edit->category ?? '') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="dl-position" class="form-label small mb-0">Order</label>
                <input id="dl-position" type="number" name="position" class="form-control" min="0" max="9999"
                       value="{{ old('position', $edit->position ?? 0) }}">
            </div>
            <div class="col-md-8">
                <label for="dl-description" class="form-label small mb-0">One line of description (optional)</label>
                <input id="dl-description" name="description" class="form-control" maxlength="500"
                       value="{{ old('description', $edit->description ?? '') }}">
            </div>
            <div class="col-md-4">
                <label for="dl-file" class="form-label small mb-0">File{{ $edit ? ' (empty = keep the current one)' : '' }}</label>
                <input id="dl-file" type="file" name="file" class="form-control" @if(!$edit) required @endif
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                <div class="form-text">PDF, Word, Excel, JPG or PNG. Up to 10 MB.</div>
            </div>
            <div class="col-12 mt-2">
                <button class="btn" style="background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-weight:600">
                    {{ $edit ? 'Save changes' : 'Publish' }}
                </button>
                @if($edit)
                    <a href="{{ route('admin-downloads') }}" class="btn btn-sm btn-outline-secondary ms-2">Cancel</a>
                @endif
            </div>
        </form>
    </div>

    <div class="pp-card">
        <h2>Published files <span class="text-muted fw-normal">({{ $rows->count() }})</span></h2>
        @if($rows->isEmpty())
            <p class="small text-muted mb-0">Nothing published yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr>
                        <th>Title</th><th>Category</th><th>File</th><th class="text-center">Order</th>
                        <th class="text-center">Downloads</th><th class="text-center">On the page</th><th></th>
                    </tr></thead>
                    <tbody>
                        @foreach($rows as $row)
                            <tr class="{{ $row->is_active ? '' : 'text-muted' }}">
                                <td>
                                    {{ $row->title }}
                                    @if($row->description)<br><span class="small text-muted">{{ $row->description }}</span>@endif
                                </td>
                                <td class="small">{{ $row->category }}</td>
                                <td class="small text-nowrap">
                                    <a href="{{ route('download-file', $row->id) }}" target="_blank" rel="noopener">{{ $row->kind() }}</a>
                                    @if($row->sizeText()) &middot; {{ $row->sizeText() }}@endif
                                </td>
                                <td class="text-center small">{{ $row->position }}</td>
                                <td class="text-center small">{{ $row->hits }}</td>
                                <td class="text-center">
                                    @if($row->is_active)
                                        <span class="badge bg-success-subtle text-success">Shown</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Hidden</span>
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin-downloads', ['edit' => $row->id]) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('admin-downloads-toggle', $row->id) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-{{ $row->is_active ? 'danger' : 'success' }}">
                                            {{ $row->is_active ? 'Take off' : 'Put back' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-panel-page>
