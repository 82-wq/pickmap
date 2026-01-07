<div class="modal fade" id="showLineupModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="lineup-info-modal-body">
                <p>
                    <b class="font-weight-bold">{{ __("Title") }}:</b>
                    <span id="full_name"></span>
                </p>
                <p>
                    <b class="font-weight-bold">{{ __("Is Send Alert") }}:</b>
                    <span id="is_send_alert"></span>
                </p>
                <p>
                    <b>{{ __("Title") }}:</b>
                    <span id="title"></span>
                </p>
                <p>
                    <b>{{ __("Text") }}:</b>
                </p>
                <div class="alert alert-info border border-info" id="text"></div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#showLineupModal').on('show.bs.modal', function (event) {
            const parent = $("#lineup-info-modal-body");
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('lineups.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (data) {
                $(parent).find("#full_name").html(data.full_name);
                $(parent).find("#title").html(data.title);
                if(data.text != null){
                    $(parent).find("#text").html(data.text);
                }else{
                    $(parent).find("#text").html("{{ __("No data") }}");
                }
                if(data.is_send_alert === 1) {
                    $(parent).find("#is_send_alert").html('<i class="fe-check text-success"></i>');
                }else{
                    $(parent).find("#is_send_alert").html('<i class="fe-x text-danger"></i>');
                }
            });
        });
    </script>
@endpush