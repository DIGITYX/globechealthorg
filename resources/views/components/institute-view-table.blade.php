<style>
    /* Keep the DataTables toolbar (search/length/pagination) breathing room — no x-scroll is added */
    .nav-institute-view-view .dataTables_wrapper { padding: 0 1rem 1rem; }
    .nav-institute-view-view .dataTables_wrapper .dt-layout-row:first-child { padding-top: .9rem; }
</style>

<div class="nav-institute-view-view">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex align-items-center justify-content-between" style="background-color:#ffcbc8;">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-building me-2"></i>view institutes</h5>
            <span class="badge fze px-3 py-1" style="background-color:{{ brand('primary', '#7a0202') }}; color:white;">{{ count($instituteView) }} Institutes</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-striped table-hover mb-0 institute-view-table align-middle w-100" style="table-layout: fixed;">
                <thead style="background-color:#ffcbc8;">
                    <tr>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:4%;">Sr. No.</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:6%;">logo</th>
                        <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }}; width:18%;">institute name</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:9%;">center fee</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:11%;">start date</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:11%;">end date</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:7%;">years</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:11%;">head name</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:8%;">status</th>
                        <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:15%;">action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($instituteView as $institute)
                    <tr data-institute-id="{{ $institute->id }}">
                        <th scope="row" class="text-center fze main-font">{{ $loop->iteration }}</th>
                        <td class="text-center">
                            @if($institute->institute_logo)
                            <img src="/storage/{{ $institute->institute_logo }}" alt="logo" width="42" height="42" class="rounded-circle" style="object-fit:cover; border:2px solid #ffcbc8;">
                            @else
                                <span class="fze main-font text-muted small">No Logo</span>
                            @endif
                        </td>
                        <td class="fze main-font text-capitalize fw-semibold" style="word-break: break-word;">{{ $institute->institute_name }}</td>
                        <td class="fze main-font text-center">
                            @php
                                $feeLabel = match($institute->center_fee_type ?? '') {
                                    'center1' => 'Fee 1',
                                    'center2' => 'Fee 2',
                                    'center3' => 'Fee 3',
                                    default => '—',
                                };
                            @endphp
                            <span class="badge rounded-pill {{ $feeLabel !== '—' ? 'bg-info text-white' : 'bg-secondary' }} fze px-3 py-1">
                                {{ $feeLabel }}
                            </span>
                        </td>
                        @php
                            $legacyInfo = $institute->getLegacyAffiliationInfo();
                            $displayStart = $legacyInfo && $legacyInfo['affiliation_date'] ? $legacyInfo['affiliation_date'] : $institute->institute_date;
                            $displayExpiry = $legacyInfo && $legacyInfo['expiry_date'] ? $legacyInfo['expiry_date'] : $institute->institute_end_date;
                            $displayCode = $legacyInfo && $legacyInfo['latest_center_code'] ? $legacyInfo['latest_center_code'] : $institute->institute_code;
                            // Head documents: own column first, then the affiliation application
                            // the institute came from (approved applications keep the PAN there).
                            $headAadhaarUrl = $institute->headDocumentUrl('head_aadhaar');
                            $headPanUrl = $institute->headDocumentUrl('head_pan');
                            $headDocUrl = $institute->headDocumentUrl('head_document');
                            $headPicUrl = $institute->headDocumentUrl('head_pic');
                        @endphp
                        <td class="fze main-font text-center">{{ $displayStart ? date('d/m/Y', strtotime($displayStart)) : '—' }}</td>
                        <td class="fze main-font text-center">{{ $displayExpiry ? date('d/m/Y', strtotime($displayExpiry)) : '—' }}</td>
                        <td class="fze main-font text-center">
                            @if($institute->institute_years)
                                <span class="badge rounded-pill bg-info text-white fze px-3 py-1">{{ $institute->institute_years }} Yr</span>
                            @else
                                <span class="fze main-font text-muted">—</span>
                            @endif
                        </td>
                        <td class="fze main-font text-capitalize text-center" style="word-break: break-word;">{{ $institute->head_name ?? '—' }}</td>
                        <td class="text-center">
                            @if(($institute->institute_status ?? 'active') === 'active')
                                <span class="badge rounded-pill bg-success fze text-capitalize status-badge px-3 py-1">active</span>
                            @else
                                <span class="badge rounded-pill bg-danger fze text-capitalize status-badge px-3 py-1">inactive</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                <!-- View Button -->
                                <button class="btn btn-sm fze view-institute-btn"
                                    data-id="{{ $institute->id }}"
                                    data-name="{{ $institute->institute_name }}"
                                    data-code="{{ $displayCode }}"
                                    data-email="{{ $institute->institute_email }}"
                                    data-phone="{{ $institute->institute_phone ?? '—' }}"
                                    data-address="{{ $institute->institute_address ?? '—' }}"
                                    data-start="{{ $displayStart }}"
                                    data-end="{{ $displayExpiry ?? '—' }}"
                                    data-years="{{ $institute->institute_years ?? '—' }}"
                                    data-status="{{ $institute->institute_status ?? 'active' }}"
                                    data-fee="{{ $feeLabel }}"
                                    data-logo="{{ $institute->institute_logo ? '/storage/' . $institute->institute_logo : '' }}"
                                    data-head-name="{{ $institute->head_name ?? '—' }}"
                                    data-head-position="{{ $institute->head_position ?? '—' }}"
                                    data-head-aadhaar="{{ $headAadhaarUrl ?? '' }}"
                                    data-head-pan="{{ $headPanUrl ?? '' }}"
                                    data-head-doc="{{ $headDocUrl ?? '' }}"
                                    data-head-pic="{{ $headPicUrl ?? '' }}"
                                    data-aff-type="{{ $institute->affiliations->where('field_type','affiliation_type')->pluck('value')->implode(', ') }}"
                                    data-aff-scope="{{ $institute->affiliations->where('field_type','scope_of_affiliation')->pluck('value')->implode(', ') }}"
                                    data-aff-level="{{ $institute->affiliations->where('field_type','level_of_courses')->pluck('value')->implode(', ') }}"
                                    title="View Details"
                                    style="background-color:{{ brand('primary', '#7a0202') }}; color:white;"
                                    onmouseover="this.style.backgroundColor='#5a0101'"
                                    onmouseout="this.style.backgroundColor='{{ brand('primary', '#7a0202') }}'">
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
                        <td class="text-center fze main-font py-5" colspan="10">
                            <i class="bi bi-inbox me-2" style="font-size:2rem; color:#ccc;"></i><br>
                            <span class="text-muted">No institutes found</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
