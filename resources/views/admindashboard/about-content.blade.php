<div class="about-content-view-data">
    <style>
        /* Video cards editor — light panel matching the rest of the admin. */
        .vg-admin-panel { background: #fff; border: 1px solid #ffcbc8; border-radius: 12px; padding: 18px; margin-bottom: 8px; }
        .vg-admin-title { color: {{ brand('primary', '#7a0202') }}; font-family: "Montserrat", serif; font-weight: 700; font-size: 15px; margin-bottom: 14px; }
        .vg-admin-count { color: #6c757d; font-size: 12px; font-weight: 500; }
        .vg-admin-rows { display: grid; gap: 12px; margin-bottom: 14px; }
        .vg-admin-row { background: #fffaf7; border: 1px solid #f1dcd6; border-radius: 10px; padding: 12px; }
        .vg-admin-row-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; }
        .vg-admin-row-index { color: {{ brand('primary', '#7a0202') }}; font-size: 13px; font-weight: 700; }
        .vg-admin-player { display: block; width: 100%; max-width: 420px; max-height: 240px; border-radius: 8px; background: #000; margin-bottom: 10px; }
        .vg-admin-photo { display: block; width: 100%; max-width: 220px; max-height: 160px; object-fit: cover; border-radius: 8px; border: 1px solid #f1dcd6; margin-bottom: 10px; }
        .vg-admin-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-top: 8px; font-size: 13px; color: #4b4b4b; }
        .vg-admin-empty { border: 1.5px dashed #e0cfc9; border-radius: 8px; padding: 18px; text-align: center; color: #6c757d; font-size: 13px; margin-bottom: 4px; }
        .vg-admin-field { margin-bottom: 12px; }
        .vg-admin-panel .form-label { color: {{ brand('primary', '#7a0202') }}; }
        .vg-admin-hint { display: block; margin-top: 4px; font-size: 11px; color: #6c757d; }
        .vg-admin-fields-2 { display: grid; grid-template-columns: 1fr 130px; gap: 10px; align-items: end; }
        .vg-admin-bar-preview { height: 14px; border-radius: 7px; background: #f4e7d2; margin-top: 10px; overflow: hidden; }
        .vg-admin-bar-preview span { display: block; height: 100%; border-radius: 7px; background: {{ brand('primary', '#7a0202') }}; }
    </style>
    <div class="container-fluid">
        @if(!$page)
        <h5 class="main-font fw-bold fze text-capitalize mb-3"><i class="bi bi-info-circle me-2"></i>select a page from the About Us submenu</h5>
        <p class="fze text-muted">Each page below matches the website's "About Us" menu. Open a page to edit its sections; saved content appears on the website exactly where the static text was, with the same design.</p>
        @else
        <h5 class="main-font fw-bold fze text-capitalize mb-3">{{ $cfg['nav'] }} — content sections</h5>
        @foreach($cfg['sections'] as $sectionKey => $sectionCfg)
        @php($s = $data[$sectionKey] ?? [])
        @php($hasSubtitle = $sectionCfg['type'] === 'single' && array_key_exists('subtitle', $sectionCfg['defaults'] ?? []))
        <div class="card border shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center" style="background-color:#ffcbc8;">
                <h6 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-pencil-square me-2"></i>{{ $sectionCfg['label'] }}</h6>
                @if(isset($saved[$sectionKey]))
                <span class="badge bg-success fze">customized</span>
                @else
                <span class="badge bg-secondary fze">default</span>
                @endif
            </div>
            <div class="card-body">
                <form class="about-content-form" data-page="{{ $page }}" data-section="{{ $sectionKey }}">
                    @csrf
                    <input type="hidden" name="page" value="{{ $page }}">
                    <input type="hidden" name="section" value="{{ $sectionKey }}">


                    @if($sectionCfg['type'] === 'single_with_items')
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Paragraph</label>
                        <textarea class="form-control shadow-none fze main-font" name="body" rows="3">{{ $s['body'] ?? $sectionCfg['defaults']['body'] ?? '' }}</textarea>
                    </div>
                    <div class="about-items-wrap">
                        @foreach(($s['items'] ?? $sectionCfg['defaults']['items'] ?? []) as $item)
                        <div class="about-item-row border rounded p-2 mb-2 bg-light">
                            <div class="fze main-font fw-bold mb-2">Sr.No {{ $loop->iteration }}</div>
                            @foreach($sectionCfg['fields'] as $field)
                            <div class="mb-2">
                                <label class="form-label fze main-font font-500 mb-1 text-capitalize">{{ $field === 'value' ? 'Stat value' : ($field === 'url' ? 'Link URL' : $field) }}</label>
                                <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $loop->parent->index }}][{{ $field }}]" value="{{ $item[$field] ?? '' }}">
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                    @elseif($sectionCfg['type'] === 'single')        @php($hasDescription = array_key_exists('description', $sectionCfg['defaults'] ?? []) || isset($s['description']))
                    {{-- Title/Subtitle/Paragraph are only editable when there's no
                         Description field. A section with a Description is a content
                         page (e.g. a footer link's target page) whose title and link
                         URL are fixed/static — only its Description is meant to change,
                         so those inputs are hidden; the fixed values still flow through
                         from $sectionCfg['defaults'] exactly as before. --}}
                    @unless($hasDescription)
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Title</label>
                        <input type="text" class="form-control shadow-none fze main-font" name="title" value="{{ $s['title'] ?? $sectionCfg['defaults']['title'] ?? '' }}">
                    </div>
                    @if($hasSubtitle)
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Subtitle</label>
                        <input type="text" class="form-control shadow-none fze main-font" name="subtitle" value="{{ $s['subtitle'] ?? $sectionCfg['defaults']['subtitle'] ?? '' }}">
                    </div>
                    @endif
                    {{-- A section whose body is an internal route (e.g. the page's
                         own fixed "link" section) must not have that route edited
                         as if it were copy — only its title (the menu label) is
                         editable. --}}
                    @php($bodyIsRoute = str_starts_with((string) ($s['body'] ?? $sectionCfg['defaults']['body'] ?? ''), '/'))
                    @if(array_key_exists('body', $sectionCfg['defaults'] ?? []) || isset($s['body']))
                    @if($bodyIsRoute)
                    {{-- Keep the fixed route in the posted data so saving the
                         section cannot wipe the page's own link. --}}
                    <input type="hidden" name="body" value="{{ $s['body'] ?? $sectionCfg['defaults']['body'] ?? '' }}">
                    @else
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Paragraph</label>
                        <textarea class="form-control shadow-none fze main-font" name="body" rows="4">{{ $s['body'] ?? $sectionCfg['defaults']['body'] ?? '' }}</textarea>
                    </div>
                    @endif
                    @endif
                    @endunless
                    @if($hasDescription)
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Description</label>
                        <div class="about-description-editor" id="about-description-editor-{{ $sectionKey }}" style="min-height: 250px; background:#fff;"></div>
                        <input type="hidden" class="about-description-input" name="description" id="about-description-input-{{ $sectionKey }}" value="{{ $s['description'] ?? $sectionCfg['defaults']['description'] ?? '' }}">
                    </div>
                    @endif
                    @if(isset($sectionCfg['defaults']['images']))
                    @php($mediaAllowsVideo = !empty($sectionCfg['defaults']['video']))
                    @php($mediaAccept = $sectionCfg['defaults']['accept'] ?? '.png,.jpg,.jpeg')
                    @php($mediaMaxKb = $mediaAllowsVideo ? 20480 : 100)
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Activity Images <small class="text-muted">(1 or multiple, {{ $mediaAllowsVideo ? 'PNG/JPG/JPEG/MP4' : 'PNG/JPG/JPEG' }}, max {{ $mediaMaxKb }} KB each)</small></label>
                        <input type="file" class="form-control shadow-none fze main-font" name="activity_images[]" id="activity-images-{{ $sectionKey }}" accept="{{ $mediaAccept }}" data-max-kb="{{ $mediaMaxKb }}" multiple style="display:none;">
                        @php($existingImages = $s['images'] ?? $sectionCfg['defaults']['images'] ?? [])
                        <input type="hidden" name="existing_images" id="existing-images-{{ $sectionKey }}" value="{{ json_encode($existingImages ?? []) }}">
                        @if(!empty($existingImages))
                        <div class="activity-images-preview mt-2" id="activity-images-preview-{{ $sectionKey }}">
                            @foreach($existingImages as $imgPath)
                            <div class="activity-image-item d-inline-block me-2 mb-2 position-relative">
                                @if(\Illuminate\Support\Str::endsWith(strtolower($imgPath), '.mp4'))
                                <video src="{{ asset('storage/' . $imgPath) }}" class="activity-img-thumb img-thumbnail" style="width:120px;height:100px;object-fit:cover;" muted playsinline preload="metadata" controls></video>
                                @else
                                <img src="{{ asset('storage/' . $imgPath) }}" alt="Activity image" class="activity-img-thumb img-thumbnail" style="width:120px;height:100px;object-fit:cover;">
                                @endif
                                <button type="button" class="btn btn-sm btn-danger btn-circle mt-1 activity-delete-image" data-image-path="{{ urlencode($imgPath) }}" data-section="{{ $sectionKey }}" data-page="{{ $page }}" title="Delete image">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary activity-image-upload-btn" data-section-key="{{ $sectionKey }}">
                                <i class="fa-solid fa-cloud-upload-alt me-1"></i>Upload Images
                            </button>
                            <span class="text-muted ms-2 small" id="activity-image-upload-status-{{ $sectionKey }}"></span>
                        </div>
                    </div>
                    @endif
                    @elseif($sectionCfg['type'] === 'video_crud')
                    {{-- Video cards (Video Gallery): dark cinematic list, one text
                         (the card's title) and one .mp4 per card. Rows can be
                         added, retitled, have their video replaced and be
                         removed — every change is saved with the section. --}}
                    @php($vRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && !empty($i['video']))->values())
                    @php($vRows = $vRows->isNotEmpty()
                        ? $vRows
                        : collect($s['images'] ?? [])
                            ->filter(fn ($p) => is_string($p) && \Illuminate\Support\Str::endsWith(strtolower($p), '.mp4'))
                            ->map(fn ($p) => ['title' => '', 'video' => $p])->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-file-prefix="video_files">
                        <div class="vg-admin-title"><i class="bi bi-camera-video me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $vRows->count() }} video{{ $vRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($vRows as $i => $vRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Video {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][video]" value="{{ $vRow['video'] }}">
                                <video src="{{ asset('storage/' . $vRow['video']) }}" controls playsinline preload="metadata" class="vg-admin-player"></video>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Title</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $vRow['title'] ?? '' }}" placeholder="e.g. Campus tour">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Replace video <small>(.mp4, max 20 MB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="video_files[{{ $i }}]" accept=".mp4">
                                </div>
                            </div>
                            @endforeach
                            @if($vRows->isEmpty())
                            <p class="vg-admin-empty">No video yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add video</button>

                        {{-- Blank row cloned by admin-js for "add video". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Video</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][video]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Title</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Campus tour">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Video file <small>(.mp4, max 20 MB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="video_files[0]" accept=".mp4">
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'photo_crud')
                    {{-- Photo cards (Photo Gallery): same add / edit / remove list
                         as the video page, one caption text and one image per
                         card. --}}
                    @php($pRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && !empty($i['image']))->values())
                    @php($pRows = $pRows->isNotEmpty()
                        ? $pRows
                        : collect($s['images'] ?? [])
                            ->filter(fn ($p) => is_string($p) && !\Illuminate\Support\Str::endsWith(strtolower($p), '.mp4'))
                            ->map(fn ($p) => ['title' => '', 'image' => $p])->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-file-prefix="image_files">
                        <div class="vg-admin-title"><i class="bi bi-images me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $pRows->count() }} photo{{ $pRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($pRows as $i => $pRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Photo {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][image]" value="{{ $pRow['image'] }}">
                                <img src="{{ asset('storage/' . $pRow['image']) }}" alt="" class="vg-admin-photo">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Caption</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $pRow['title'] ?? '' }}" placeholder="e.g. Clinical training">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Replace photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[{{ $i }}]" accept=".png,.jpg,.jpeg">
                                </div>
                            </div>
                            @endforeach
                            @if($pRows->isEmpty())
                            <p class="vg-admin-empty">No photo yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add photo</button>

                        {{-- Blank row cloned by admin-js for "add photo". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Photo</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][image]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Caption</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Clinical training">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Photo file <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[0]" accept=".png,.jpg,.jpeg">
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'spotlight_crud')
                    {{-- Student & Alumni Spotlight cards: same add / edit / remove
                         list as the galleries — one photo, the person's name, a
                         position/company/location line and their message. --}}
                    @php($spRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && (!empty($i['image']) || trim((string) ($i['title'] ?? '')) !== ''))->values())
                    @php($spRows = $spRows->isNotEmpty()
                        ? $spRows
                        : collect($s['images'] ?? [])
                            ->filter(fn ($p) => is_string($p) && !\Illuminate\Support\Str::endsWith(strtolower($p), '.mp4'))
                            ->map(fn ($p) => ['title' => '', 'subtitle' => '', 'body' => '', 'image' => $p])->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-file-prefix="image_files" data-row-label="Profile ">
                        <div class="vg-admin-title"><i class="bi bi-person-star me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $spRows->count() }} profile{{ $spRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($spRows as $i => $spRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Profile {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][image]" value="{{ $spRow['image'] ?? '' }}">
                                @if(!empty($spRow['image']))
                                <img src="{{ asset('storage/' . $spRow['image']) }}" alt="" class="vg-admin-photo">
                                @endif
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[{{ $i }}]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Name</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $spRow['title'] ?? '' }}" placeholder="e.g. Riya S.">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Location / Company / Position</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][subtitle]" value="{{ $spRow['subtitle'] ?? '' }}" placeholder="e.g. Lab Associate, Kolkata">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Message</label>
                                    <textarea class="form-control shadow-none fze main-font" name="items[{{ $i }}][body]" rows="3" placeholder="What this student or alumnus says">{{ $spRow['body'] ?? '' }}</textarea>
                                </div>
                            </div>
                            @endforeach
                            @if($spRows->isEmpty())
                            <p class="vg-admin-empty">No profile yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add profile</button>

                        {{-- Blank row cloned by admin-js for "add profile". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Profile</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][image]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[0]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Name</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Riya S.">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Location / Company / Position</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][subtitle]" value="" placeholder="e.g. Lab Associate, Kolkata">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Message</label>
                                    <textarea class="form-control shadow-none fze main-font" name="items[0][body]" rows="3" placeholder="What this student or alumnus says"></textarea>
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'publication_crud')
                    {{-- Publication cards (Publications & Research Papers): one
                         paper per row — the title printed on its cover, the
                         publishing cell/year line and an optional link to the
                         paper. The cover colour/icon cycle by position. --}}
                    @php($pbRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && trim((string) ($i['title'] ?? '')) !== '')->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-row-label="Publication " data-file-prefix="image_files">
                        <div class="vg-admin-title"><i class="bi bi-journal-text me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $pbRows->count() }} paper{{ $pbRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($pbRows as $i => $pbRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Paper {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][image]" value="{{ $pbRow['image'] ?? '' }}">
                                @if(!empty($pbRow['image']))
                                <img src="{{ asset('storage/' . $pbRow['image']) }}" alt="" class="vg-admin-photo">
                                @endif
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Cover image <small>(PNG/JPG/JPEG, max 100 KB — optional)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[{{ $i }}]" accept=".png,.jpg,.jpeg">
                                    <small class="vg-admin-hint">A 3:4 portrait cover fits best; without one the website draws the generated gradient cover.</small>
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Title</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $pbRow['title'] ?? '' }}" placeholder="e.g. Skill gaps in allied healthcare">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Publishing cell / year</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][subtitle]" value="{{ $pbRow['subtitle'] ?? '' }}" placeholder="e.g. Globe Research Cell, 2025">
                                    <small class="vg-admin-hint">Shown under the cover and included in the copied citation.</small>
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Paper link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[{{ $i }}][url]" value="{{ $pbRow['url'] ?? '' }}" placeholder="https://… (optional)">
                                    <small class="vg-admin-hint">Makes the cover clickable on the website.</small>
                                </div>
                            </div>
                            @endforeach
                            @if($pbRows->isEmpty())
                            <p class="vg-admin-empty">No paper yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add paper</button>

                        {{-- Blank row cloned by admin-js for "add paper". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Paper</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][image]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Cover image <small>(PNG/JPG/JPEG, max 100 KB — optional)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[0]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Title</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Skill gaps in allied healthcare">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Publishing cell / year</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][subtitle]" value="" placeholder="e.g. Globe Research Cell, 2025">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Paper link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[0][url]" value="" placeholder="https://… (optional)">
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'press_crud')
                    {{-- Press cards (Press & Media Coverage): one coverage item per
                         row — headline, publication, date/year, an optional photo
                         and the article link. Rendered as the mock's timeline. --}}
                    @php($prRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && trim((string) ($i['title'] ?? '')) !== '')->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-row-label="Coverage " data-file-prefix="image_files">
                        <div class="vg-admin-title"><i class="bi bi-newspaper me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $prRows->count() }} coverage item{{ $prRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($prRows as $i => $prRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Coverage {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][image]" value="{{ $prRow['image'] ?? '' }}">
                                @if(!empty($prRow['image']))
                                <img src="{{ asset('storage/' . $prRow['image']) }}" alt="" class="vg-admin-photo">
                                @endif
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[{{ $i }}]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Headline</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $prRow['title'] ?? '' }}" placeholder="e.g. Council expands skill training in Bengal">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Publication</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][outlet]" value="{{ $prRow['outlet'] ?? '' }}" placeholder="e.g. The Telegraph">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Date / Year</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][date]" value="{{ $prRow['date'] ?? '' }}" placeholder="e.g. 2026 or 12 Oct 2026">
                                    <small class="vg-admin-hint">Shown next to the publication, exactly as typed.</small>
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Article link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[{{ $i }}][url]" value="{{ $prRow['url'] ?? '' }}" placeholder="https://… (optional)">
                                    <small class="vg-admin-hint">Makes the headline clickable on the website.</small>
                                </div>
                            </div>
                            @endforeach
                            @if($prRows->isEmpty())
                            <p class="vg-admin-empty">No coverage yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add coverage</button>

                        {{-- Blank row cloned by admin-js for "add coverage". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Coverage</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][image]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[0]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Headline</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Council expands skill training in Bengal">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Publication</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][outlet]" value="" placeholder="e.g. The Telegraph">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Date / Year</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][date]" value="" placeholder="e.g. 2026">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Article link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[0][url]" value="" placeholder="https://… (optional)">
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'events_crud')
                    {{-- Live event cards (Live Events & Webinars): one session per
                         row — title, kind (Webinar / Workshop / …), the start
                         date & time and an optional registration link. Rows can
                         be added, edited and removed freely; the page shows the
                         sessions in date order and counts down to each start. --}}
                    @php($evRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && trim((string) ($i['title'] ?? '')) !== '')->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-row-label="Event " data-file-prefix="image_files">
                        <div class="vg-admin-title"><i class="bi bi-calendar-event me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $evRows->count() }} event{{ $evRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($evRows as $i => $evRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Event {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][image]" value="{{ $evRow['image'] ?? '' }}">
                                @if(!empty($evRow['image']))
                                <img src="{{ asset('storage/' . $evRow['image']) }}" alt="" class="vg-admin-photo">
                                @endif
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[{{ $i }}]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Title</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $evRow['title'] ?? '' }}" placeholder="e.g. Allied health career talk">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Type</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][type]" value="{{ $evRow['type'] ?? '' }}" placeholder="e.g. Webinar" list="le-type-suggestions">
                                    <small class="vg-admin-hint">Webinar, Workshop, Placement, Event — shown as the card's tag.</small>
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Starts</label>
                                    <input type="datetime-local" class="form-control shadow-none fze main-font" name="items[{{ $i }}][date]" value="{{ $evRow['date'] ?? '' }}">
                                    <small class="vg-admin-hint">The website counts down to this date and time. Leave blank for "date to be announced".</small>
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Registration link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[{{ $i }}][url]" value="{{ $evRow['url'] ?? '' }}" placeholder="https://… (optional)">
                                </div>
                            </div>
                            @endforeach
                            @if($evRows->isEmpty())
                            <p class="vg-admin-empty">No event yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <datalist id="le-type-suggestions">
                            <option value="Webinar">
                            <option value="Workshop">
                            <option value="Placement">
                            <option value="Event">
                        </datalist>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add event</button>

                        {{-- Blank row cloned by admin-js for "add event". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Event</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][image]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[0]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Title</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Allied health career talk">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Type</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][type]" value="" placeholder="e.g. Webinar" list="le-type-suggestions">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Starts</label>
                                    <input type="datetime-local" class="form-control shadow-none fze main-font" name="items[0][date]" value="">
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Registration link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[0][url]" value="" placeholder="https://… (optional)">
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'social_crud')
                    {{-- Social posts (Social Media Highlights): one photo, one
                         platform tag, one text and the post's link per card,
                         with the same add / edit / remove rows as the galleries. --}}
                    @php($scRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && (!empty($i['image']) || !empty($i['url']) || !empty($i['text'])))->values())
                    @php($scRows = $scRows->isNotEmpty()
                        ? $scRows
                        : collect($s['images'] ?? [])
                            ->filter(fn ($p) => is_string($p) && !\Illuminate\Support\Str::endsWith(strtolower($p), '.mp4'))
                            ->map(fn ($p) => ['platform' => '', 'text' => '', 'url' => '', 'image' => $p])->values())
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-file-prefix="image_files" data-row-label="Post ">
                        <div class="vg-admin-title"><i class="bi bi-share me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $scRows->count() }} post{{ $scRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($scRows as $i => $scRow)
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Post {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[{{ $i }}][image]" value="{{ $scRow['image'] ?? '' }}">
                                @if(!empty($scRow['image']))
                                <img src="{{ asset('storage/' . $scRow['image']) }}" alt="" class="vg-admin-photo">
                                @endif
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[{{ $i }}]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Social Media</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][platform]" value="{{ $scRow['platform'] ?? '' }}" placeholder="e.g. Facebook / Instagram / YouTube / X" list="vg-platform-suggestions">
                                    <datalist id="vg-platform-suggestions">
                                        <option value="Facebook"><option value="Instagram"><option value="YouTube"><option value="X"><option value="LinkedIn">
                                    </datalist>
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Post Text</label>
                                    <textarea class="form-control shadow-none fze main-font" name="items[{{ $i }}][text]" rows="2" placeholder="What this post says">{{ $scRow['text'] ?? '' }}</textarea>
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Post Link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[{{ $i }}][url]" value="{{ $scRow['url'] ?? '' }}" placeholder="https://www.facebook.com/...">
                                    <small class="vg-admin-hint">Clicking the card on the website opens this link.</small>
                                </div>
                            </div>
                            @endforeach
                            @if($scRows->isEmpty())
                            <p class="vg-admin-empty">No post yet — add one below; the website shows an empty state until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add post</button>

                        {{-- Blank row cloned by admin-js for "add post". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Post</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <input type="hidden" name="items[0][image]" value="">
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Photo <small>(PNG/JPG/JPEG, max 100 KB)</small></label>
                                    <input type="file" class="form-control shadow-none fze main-font" name="image_files[0]" accept=".png,.jpg,.jpeg">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Social Media</label>
                                    <input type="text" class="form-control shadow-none fze main-font" name="items[0][platform]" value="" placeholder="e.g. Facebook / Instagram / YouTube / X" list="vg-platform-suggestions">
                                </div>
                                <div class="vg-admin-field">
                                    <label class="form-label fze main-font font-500 mb-1">Post Text</label>
                                    <textarea class="form-control shadow-none fze main-font" name="items[0][text]" rows="2" placeholder="What this post says"></textarea>
                                </div>
                                <div class="vg-admin-field mb-0">
                                    <label class="form-label fze main-font font-500 mb-1">Post Link</label>
                                    <input type="url" class="form-control shadow-none fze main-font" name="items[0][url]" value="" placeholder="https://www.facebook.com/...">
                                    <small class="vg-admin-hint">Clicking the card on the website opens this link.</small>
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'report_crud')
                    {{-- Infographics & Reports: progress bars (label + percent)
                         and the annual report PDF. The stat tiles above them on
                         the website come from the landing statistics managed in
                         the admin home menu, so they are not edited here. --}}
                    @php($rptRows = collect($s['items'] ?? [])
                        ->filter(fn ($i) => is_array($i) && trim((string) ($i['title'] ?? '')) !== '')->values())
                    @php($rptReport = collect($s['images'] ?? [])
                        ->first(fn ($p) => is_string($p) && strtolower(pathinfo($p, PATHINFO_EXTENSION)) === 'pdf'))
                    <div class="vg-admin-panel" data-section="{{ $sectionKey }}" data-file-prefix="report_files" data-row-label="Bar ">
                        <div class="vg-admin-title"><i class="bi bi-bar-chart-line me-2"></i>{{ $cfg['nav'] }} <small class="vg-admin-count">({{ $rptRows->count() }} bar{{ $rptRows->count() === 1 ? '' : 's' }})</small></div>

                        <div class="vg-admin-rows">
                            @foreach($rptRows as $i => $rptRow)
                            <div class="vg-admin-row vg-admin-bar-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Bar {{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <div class="vg-admin-fields-2">
                                    <div class="vg-admin-field mb-0">
                                        <label class="form-label fze main-font font-500 mb-1">Label</label>
                                        <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $i }}][title]" value="{{ $rptRow['title'] ?? '' }}" placeholder="e.g. Placement support">
                                    </div>
                                    <div class="vg-admin-field mb-0">
                                        <label class="form-label fze main-font font-500 mb-1">Percent</label>
                                        <input type="number" min="0" max="100" class="form-control shadow-none fze main-font" name="items[{{ $i }}][value]" value="{{ $rptRow['value'] ?? '' }}" placeholder="0 – 100">
                                    </div>
                                </div>
                                @php($rptPercent = max(0, min(100, (int) ($rptRow['value'] ?? 0))))
                                <div class="vg-admin-bar-preview"><span style="width: {{ $rptPercent }}%"></span></div>
                            </div>
                            @endforeach
                            @if($rptRows->isEmpty())
                            <p class="vg-admin-empty">No bar yet — add one below; the website shows only the stat tiles until then.</p>
                            @endif
                        </div>

                        <button type="button" class="btn web-btn-2 fze vg-admin-add"><i class="bi bi-plus-circle me-1"></i>add bar</button>

                        <div class="vg-admin-field mt-3 mb-0">
                            <label class="form-label fze main-font font-500 mb-1">Annual report <small>(PDF, max 10 MB)</small></label>
                            @if($rptReport)
                            <div class="vg-admin-meta mb-2">
                                <i class="bi bi-file-earmark-pdf me-1"></i>
                                <a href="{{ asset('storage/' . $rptReport) }}" target="_blank" class="fze">{{ basename($rptReport) }}</a>
                                <button type="button" class="btn btn-sm btn-danger fze activity-delete-image ms-2" data-image-path="{{ urlencode($rptReport) }}" data-section="{{ $sectionKey }}" data-page="{{ $page }}" title="Remove report">
                                    <i class="fa-solid fa-xmark me-1"></i>remove
                                </button>
                            </div>
                            @endif
                            <input type="file" class="form-control shadow-none fze main-font" name="report_file" accept=".pdf">
                            <small class="vg-admin-hint">Shown behind the "Download annual report" button on the website. Leave empty to keep the current file.</small>
                        </div>

                        {{-- Blank row cloned by admin-js for "add bar". --}}
                        <template class="vg-admin-row-template">
                            <div class="vg-admin-row vg-admin-bar-row">
                                <div class="vg-admin-row-head">
                                    <span class="vg-admin-row-index">Bar</span>
                                    <button type="button" class="btn btn-sm btn-outline-danger fze vg-admin-remove"><i class="bi bi-trash me-1"></i>remove</button>
                                </div>
                                <div class="vg-admin-fields-2">
                                    <div class="vg-admin-field mb-0">
                                        <label class="form-label fze main-font font-500 mb-1">Label</label>
                                        <input type="text" class="form-control shadow-none fze main-font" name="items[0][title]" value="" placeholder="e.g. Placement support">
                                    </div>
                                    <div class="vg-admin-field mb-0">
                                        <label class="form-label fze main-font font-500 mb-1">Percent</label>
                                        <input type="number" min="0" max="100" class="form-control shadow-none fze main-font" name="items[0][value]" value="" placeholder="0 – 100">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    @elseif($sectionCfg['type'] === 'notices_info')
                    {{-- Public Notices & Circulars has no content of its own:
                         its table is fed by the notices added from the Home
                         menu, so the pane only points there. --}}
                    <div class="vg-admin-panel">
                        <p class="mb-0 fze main-font">
                            <i class="bi bi-info-circle me-2"></i>This page lists the notices added in
                            <strong>Home menu &rarr; notices</strong> (notice text, PDF file and the
                            "New badge until" date). Add, edit or remove them there — the page updates
                            automatically.
                        </p>
                    </div>
                    @else
                    <div class="about-items-wrap" data-fields="{{ json_encode(array_values($sectionCfg['fields'])) }}">
                        @foreach(($s['items'] ?? $sectionCfg['defaults']['items'] ?? []) as $item)
                        <div class="about-item-row border rounded p-2 mb-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fze main-font fw-bold about-item-index">Sr.No {{ $loop->iteration }}</div>
                                <button type="button" class="btn btn-sm btn-outline-danger shadow-none fze about-item-remove"><i class="bi bi-trash me-1"></i>Remove</button>
                            </div>
                            @foreach($sectionCfg['fields'] as $field)
                            <div class="mb-2">
                                <label class="form-label fze main-font font-500 mb-1 text-capitalize">{{ $field === 'value' ? 'Stat value' : ($field === 'url' ? 'Link URL' : $field) }}</label>
                                @if($field === 'text' || $field === 'body' || $field === 'note')
                                <textarea class="form-control shadow-none fze main-font" name="items[{{ $loop->parent->index }}][{{ $field }}]" rows="2">{{ $item[$field] ?? '' }}</textarea>
                                @else
                                <input type="text" class="form-control shadow-none fze main-font" name="items[{{ $loop->parent->index }}][{{ $field }}]" value="{{ $item[$field] ?? '' }}">
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary shadow-none fze mt-1 about-item-add" data-fields="{{ json_encode(array_values($sectionCfg['fields'])) }}"><i class="bi bi-plus-circle me-1"></i>Add new item</button>
                    @endif

                    <div class="about-form-result"></div>
                    @unless($sectionCfg['type'] === 'notices_info')
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Save section</button>
                        <button type="button" class="btn btn-outline-warning fze px-3 about-section-reset" data-page="{{ $page }}" data-section="{{ $sectionKey }}"><i class="bi bi-arrow-counterclockwise me-1"></i>reset to default</button>
                    </div>
                    @endunless
                </form>
            </div>
        </div>
        @endforeach
        @endif
    </div>
</div>
