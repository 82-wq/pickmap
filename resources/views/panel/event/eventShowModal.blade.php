<div class="modal fade" id="eventShowModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="event-info-modal-body">
                <form action="#"
                      data-method="PATCH"
                      method="POST"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="changeStatusAddressModal"
                      data-table-reload="true"
                      data-flash="true">
                    @csrf
                    @method("PATCH")
                    <input name="introduction_id" id="introduction_id" type="hidden" value="">
                    <div class="row">
                        <div class="col-md-12">
                            <p class="fw-bold">
                                {{ __("Name") }}:
                                <span id="name"></span>
                            </p>
                            <p class="fw-bold">
                                {{ __("Day") }}:
                                <span id="day"></span>
                            </p>
                            <p class="fw-bold">
                                {{ __("Iran Time") }}::
                                <span id="iran_time"></span>
                            </p>
                            <p class="fw-bold">
                                {{ __("Australia Time") }}:
                                <span id="australia_time"></span>
                            </p>

                            <p class="fw-bold">
                                {{ __("Description") }}:

                            </p>
                            <hr>
                                <p>{{ __("Created At") }} : <span id="created_at"></span></p>
                                <p>{{ __("Updated At") }} : <span id="updated_at"></span></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>

        $('#eventShowModal').on('show.bs.modal', function (event) {
            var parent = $('#event-info-modal-body');
            var id = $(event.relatedTarget).data('id');
            const fullPath = "{{ route('events.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                const formUrl = "{{ route('addresses.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parent).find("form").attr('action', fullFormUrl);
                $(parent).find("#name").html(data.name);
                $(parent).find("#day").html(data.day);
                $(parent).find("#iran_time").html(data.iran_time);
                $(parent).find("#australia_time").html(data.australia_time);
                $(parent).find("#description").html(data.description);
                $(parent).find("#created_at").html(data.show_created_at);
                $(parent).find("#updated_at").html(data.show_updated_at);
            });
        });
    </script>
@endpush

