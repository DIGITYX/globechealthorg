<style>
    /* Consistent search box across all old-student / institute DataTables */
    .dataTables_filter { margin-bottom: .5rem; }
    .dataTables_filter label { font-size: .8125rem; color: #6c757d; }
    .dataTables_filter input {
        display: inline-block; width: 220px; margin-left: .35rem;
        padding: .375rem .75rem; font-size: .8125rem; font-weight: 400; line-height: 1.5;
        color: #212529; background-color: #fff; border: 1px solid #ced4da; border-radius: .375rem;
    }
    .dataTables_filter input:focus { border-color: {{ brand('primary', '#7a0202') }}; box-shadow: 0 0 0 .2rem rgba({{ brand_rgb('primary', '122, 2, 2') }}, .12); outline: 0; }

    /* Activity image thumbnails + delete badge in the admin content form */
    .activity-image-item { position: relative; display: inline-block; }
    .activity-img-thumb { display: block; width: 120px; height: 100px; object-fit: cover; border-radius: 6px; cursor: pointer; }
    .activity-delete-image { position: absolute; top: -6px; right: -6px; width: 22px; height: 22px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 50%; cursor: pointer; background: #dc3545; border: 2px solid #fff; }
    .activity-delete-image i { font-size: 11px; color: #fff; }
</style>
