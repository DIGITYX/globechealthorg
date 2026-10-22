<div class="about-content-view-data">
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
                    @if(array_key_exists('body', $sectionCfg['defaults'] ?? []) || isset($s['body']))
                    <div class="mb-3">
                        <label class="form-label fze main-font font-500">Paragraph</label>
                        <textarea class="form-control shadow-none fze main-font" name="body" rows="4">{{ $s['body'] ?? $sectionCfg['defaults']['body'] ?? '' }}</textarea>
                    </div>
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
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn web-btn-2 px-3 py-2 fze">Save section</button>
                        <button type="button" class="btn btn-outline-warning fze px-3 about-section-reset" data-page="{{ $page }}" data-section="{{ $sectionKey }}"><i class="bi bi-arrow-counterclockwise me-1"></i>reset to default</button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
        @endif
    </div>
</div>
