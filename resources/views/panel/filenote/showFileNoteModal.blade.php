<div class="modal fade" id="showFileNoteModal" role="dialog" aria-labelledby="showFileNoteModal"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="filenote-details-info-modal-body">
            <div class="modal-header d-flex justify-content-between bg-light py-3">
                <span class=" font-13 text-start">
                            <span  id="user_name"></span><span class="mx-1">-</span><span id="visa_name"></span>
                </span>
                <span class=" font-13 text-start">
							<strong>{{ __("Service name") }}:</strong><span class="ms-2" id="service_name"></span>
						</span>
            </div>
            <div class="modal-body p-4">
                <p class="text-dark font-16" style="line-height: 2" id="description"></p>
            </div>

            <div class="modal-footer d-flex justify-content-between bg-light py-3">
                <span></span>
                <span class=" font-13 text-start ">
							<span id="creator_name"></span><span class="mx-1">-</span><span id="created_at"></span>
						</span>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        $('#showFileNoteModal').on('show.bs.modal', function (event) {
            var parent = $("#filenote-details-info-modal-body");
            var id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('filenotes.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                $(parent).find('#description').html(data.description);
                $(parent).find('#service_name').html(data.service_name);
                $(parent).find('#user_name').html(data.user_name);
                $(parent).find('#visa_name').html(data.visa_name);
                $(parent).find('#creator_name').html(data.creator_name);
                $(parent).find('#created_at').html(data.show_created_at);
                $(parent).find('#updated_at').html(data.show_updated_at);
            });
        });
    </script>
@endpush
