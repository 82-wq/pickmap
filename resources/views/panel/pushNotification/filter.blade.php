<div id="actions" class="row filter_box" xmlns="" style="    padding: 10px 7px !important;">
    <div>
        <div class="d-flex  justify-content-between ">
            <div class="col-3"></div>
            <div>
                <button type="button" class="btn border-primary btn-primary" data-bs-target="#createPushNotificationModal" data-id="0"  data-bs-toggle="modal">
                    {{ __("Create new push") }}
                </button>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
    </script>
@endpush
