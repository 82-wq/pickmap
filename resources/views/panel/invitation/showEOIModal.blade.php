<div class="modal fade" id="showEOIModal" role="dialog" aria-labelledby="showEOIModal"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="eol-details-info-modal-body">
            <div class="modal-header d-flex justify-content-between bg-light py-3">
                <span class=" font-13 text-end">
							<strong>{{ __("Service name") }}:</strong>

                                    <span class=" font-13 text-start">
                                            <span  id="user_name"></span><span class="mx-1">-</span><span id="visa_name"></span>
                                    </span>

                </span>
            </div>
            <div class="modal-body p-4">
                <p class="text-dark font-16" style="line-height: 2" id="descriptionEOI"></p>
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
        $('#showEOIModal').on('show.bs.modal', function (event) {
            var parent = $("#eol-details-info-modal-body");
            var id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('eoi.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;

                let content = 'توضیحی وجود ندارد.'
                if (data.description)
                    content = data.description

                console.log()
                $(parent).find('#descriptionEOI').html(content);
            });
        });
    </script>
@endpush
