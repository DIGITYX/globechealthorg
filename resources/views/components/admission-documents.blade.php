@props(['prefix'])

{{-- Supporting documents of an admission form. Both uploads stay hidden (and
     optional) until they are called for, and the toggle lives in
     initAdmissionDocuments() in each panel's JS:
       • category other than "Unreversed" → category certificate
       • physically challenged "Yes"     → disability certificate
     Both are PDF, max 300KB (re-checked server-side). --}}
<div class="col-md-12 mb-2" id="{{ $prefix }}-category-document-wrapper" style="display:none;">
    <div class="input-group">
        <span class="input-group-text main-font fze" id="{{ $prefix }}-category-document-label">Category Doc</span>
        <input type="file" class="form-control shadow-none main-font" id="{{ $prefix }}-category-document"
               name="{{ $prefix }}-category-document" accept=".pdf" aria-describedby="{{ $prefix }}-category-document-label">
    </div>
    <small class="text-muted fze main-font">Required for SC / ST / OBC / EWS — allowed: PDF | Max: 300KB</small>
</div>
<div class="col-md-12 mb-2" id="{{ $prefix }}-disability-document-wrapper" style="display:none;">
    <div class="input-group">
        <span class="input-group-text main-font fze" id="{{ $prefix }}-disability-document-label">Disability Doc</span>
        <input type="file" class="form-control shadow-none main-font" id="{{ $prefix }}-disability-document"
               name="{{ $prefix }}-disability-document" accept=".pdf" aria-describedby="{{ $prefix }}-disability-document-label">
    </div>
    <small class="text-muted fze main-font">Required when physically challenged — allowed: PDF | Max: 300KB</small>
</div>
