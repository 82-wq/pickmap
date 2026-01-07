<div class="modal fade" id="showBellModal" role="dialog" aria-labelledby="showBellModal"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="bell-info-modal-body">
            <div class="modal-header border-bottom border-light">
                <span>{{ __("Show details") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 border-end border-light">
                        <p><b>{{ __("Subject") }}:</b> <span id="title"></span></p>
                        <div id="text"></div>
                    </div>
                    <div class="col-md-6">
                        <p class="d-block text-left"><b>Subject:</b> <span id="en_title"></span></p>
                        <div class="d-block text-left" id="en_text"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between border-top border-light">
                <p class="d-block">{{ __("Send Date") }}: <span id="show_show_date"></span></p>
                <p class="d-block">{{ __("Is read") }}: <span id="is_read"></span></p>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#showBellModal').on('show.bs.modal', function (event) {
            const parent = $('#bell-info-modal-body');
            const id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('bells.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                let is_read = data.is_read === 1 ? '<i class="fe-eye text-success"></i>' : '<i class="fe-eye-off text-danger"></i>';
                $(parent).find('#title').html(data.title);
                $(parent).find('#en_title').html(data.en_title);
                $(parent).find('#text').html(data.text);
                $(parent).find('#en_text').html(data.en_text);
                $(parent).find('#created_at').html(data.show_created_at);
                $(parent).find('#is_read').html(is_read);
                $(parent).find('#show_show_date').html(data.show_show_date);
            });
        });
    </script>
@endpush

