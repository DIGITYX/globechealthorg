<div class="nav-institute-view-view">
    <div class="card border-0 shadow bg-light">
        <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #7a0202;">
            <h5 class="main-font fw-bold mb-0 fze text-white text-capitalize">
                <i class="bi bi-building me-2"></i>view institutes
            </h5>
            <span class="badge bg-light text-dark fze">{{ count($instituteView) }} Institutes</span>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive px-3">
                <table class="table table-hover table-striped table-bordered institute-view-table mb-0 w-100">
                    <thead class="text-white" style="background-color: #7a0202;">
                        <tr>
                            <th class="text-center fze text-capitalize" style="width:3%;">#</th>
                            <th class="text-center fze text-capitalize" style="width:4%;">logo</th>
                            <th class="fze text-capitalize" style="width:10%;">institute name</th>
                            <th class="fze text-capitalize" style="width:8%;">code</th>
                            <th class="fze text-capitalize" style="width:10%;">email</th>
                            <th class="fze text-capitalize" style="width:7%;">phone</th>
                            <th class="fze text-capitalize text-center" style="width:6%;">center fee</th>
                            <th class="fze text-capitalize" style="width:7%;">start date</th>
                            <th class="fze text-capitalize" style="width:7%;">end date</th>
                            <th class="text-center fze text-capitalize" style="width:4%;">years</th>
                            <th class="text-center fze text-capitalize" style="width:5%;">head name</th>
                            <th class="text-center fze text-capitalize" style="width:5%;">head position</th>
                            <th class="text-center fze text-capitalize" style="width:5%;">status</th>
                            <th class="text-center fze text-capitalize" style="width:8%;">action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instituteView as $institute)
                        <tr data-institute-id="{{ $institute->id }}">
                            <th scope="row" class="text-center fze main-font">{{ $loop->iteration }}</th>
                            <td class="text-center">
                                @if($institute->institute_logo)
                                <img src="/storage/{{ $institute->institute_logo }}" alt="logo" width="45" height="45" class="rounded" style="object-fit:cover; border:2px solid #ffcbc8;">
                                @else
                                    <span class="fze main-font text-muted small">No Logo</span>
                                @endif
                            </td>
                            <td class="fze main-font text-capitalize fw-semibold">{{ $institute->institute_name }}</td>
                            <td class="fze main-font fw-bold" style="color:#7a0202;">{{ $institute->institute_code }}</td>
                            <td class="fze main-font">{{ $institute->institute_email }}</td>
                            <td class="fze main-font">{{ $institute->institute_phone ?? '—' }}</td>
                            <td class="fze main-font text-center">
                                @php
                                    $feeLabel = match($institute->center_fee_type ?? '') {
                                        'center1' => 'Fee 1',
                                        'center2' => 'Fee 2',
                                        'center3' => 'Fee 3',
                                        default => '—',
                                    };
                                @endphp
                                <span class="badge {{ $feeLabel !== '—' ? 'bg-info text-white' : 'bg-secondary' }} fze">
                                    {{ $feeLabel }}
                                </span>
                            </td>
                            <td class="fze main-font text-capitalize">{{ $institute->institute_date ? date('d/m/Y', strtotime($institute->institute_date)) : '—' }}</td>
                            <td class="fze main-font text-capitalize">{{ $institute->institute_end_date ? date('d/m/Y', strtotime($institute->institute_end_date)) : '—' }}</td>
                            <td class="fze main-font text-center">
                                @if($institute->institute_years)
                                    <span class="badge bg-info text-white fze">{{ $institute->institute_years }} Yr</span>
                                @else
                                    <span class="fze main-font text-muted">—</span>
                                @endif
                            </td>
                            <td class="fze main-font text-capitalize text-center">{{ $institute->head_name ?? '—' }}</td>
                            <td class="fze main-font text-capitalize text-center">{{ $institute->head_position ?? '—' }}</td>
                            <td class="text-center">
                                @if(($institute->institute_status ?? 'active') === 'active')
                                    <span class="badge bg-success fze text-capitalize status-badge">active</span>
                                @else
                                    <span class="badge bg-danger fze text-capitalize status-badge">inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                    <!-- View Button -->
                                    <button class="btn btn-sm fze view-institute-btn" 
                                        data-id="{{ $institute->id }}"
                                        data-name="{{ $institute->institute_name }}"
                                        data-code="{{ $institute->institute_code }}"
                                        data-email="{{ $institute->institute_email }}"
                                        data-phone="{{ $institute->institute_phone ?? '—' }}"
                                        data-address="{{ $institute->institute_address ?? '—' }}"
                                        data-start="{{ $institute->institute_date }}"
                                        data-end="{{ $institute->institute_end_date ?? '—' }}"
                                        data-years="{{ $institute->institute_years ?? '—' }}"
                                        data-status="{{ $institute->institute_status ?? 'active' }}"
                                        data-fee="{{ $feeLabel }}"
                                        data-logo="{{ $institute->institute_logo ? '/storage/' . $institute->institute_logo : '' }}"
                                        data-head-name="{{ $institute->head_name ?? '—' }}"
                                        data-head-position="{{ $institute->head_position ?? '—' }}"
                                        data-head-aadhaar="{{ $institute->head_aadhaar ? '/storage/' . $institute->head_aadhaar : '' }}"
                                        data-head-pan="{{ $institute->head_pan ? '/storage/' . $institute->head_pan : '' }}"
                                        data-head-doc="{{ $institute->head_document ? '/storage/' . $institute->head_document : '' }}"
                                        data-head-pic="{{ $institute->head_pic ? '/storage/' . $institute->head_pic : '' }}"
                                        title="View Details"
                                        style="background-color:#7a0202; color:white;"
                                        onmouseover="this.style.backgroundColor='#5a0101'"
                                        onmouseout="this.style.backgroundColor='#7a0202'">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <!-- Edit Button -->
                                    <button class="btn btn-sm btn-primary fze edit-institute-btn" data-id="{{ $institute->id }}" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <!-- Status Toggle -->
                                    @if(($institute->institute_status ?? 'active') === 'active')
                                        <button class="btn btn-sm btn-warning fze toggle-institute-status-btn" data-id="{{ $institute->id }}" title="Deactivate">
                                            <i class="fa-solid fa-toggle-on"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-success fze toggle-institute-status-btn" data-id="{{ $institute->id }}" title="Activate">
                                            <i class="fa-solid fa-toggle-off"></i>
                                        </button>
                                    @endif
                                    <!-- Affiliation Certificate Button -->
                                    <button class="btn btn-sm fze affiliation-cert-btn"
                                        data-id="{{ $institute->id }}"
                                        data-name="{{ $institute->institute_name }}"
                                        data-code="{{ $institute->institute_code }}"
                                        title="Affiliation Certificate"
                                        style="background-color:#F59B29; color:white;"
                                        onmouseover="this.style.backgroundColor='#d4801f'"
                                        onmouseout="this.style.backgroundColor='#F59B29'">
                                        <i class="bi bi-award"></i>
                                    </button>
                                    <!-- Institute ID Card Button -->
                                    <a href="{{ route('admin-institute-id-card', $institute->id) }}" target="_blank" class="btn btn-sm fze"
                                        title="Institute ID Card"
                                        style="background-color:#2E8B57; color:white;"
                                        onmouseover="this.style.backgroundColor='#1f6e3d'"
                                        onmouseout="this.style.backgroundColor='#2E8B57'">
                                        <i class="bi bi-person-vcard"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center fze main-font py-4" colspan="14">
                                <i class="bi bi-inbox me-2" style="font-size:1.5rem;"></i><br>
                                No institutes found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
