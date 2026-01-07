<div class="modal fade" id="editReservationSession" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Edit") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body  w-100" id="reservation-session-edit-modal-body">
                <form action="#"
                      class="formAjax"
                      method="POST"
                      data-method="PATCH"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="editReservationSession"
                      data-reload-function="true"
                      data-function-run-delay="0"
                      data-function-name="ListOfReservationSession">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="reservationSessionId" id="reservationSessionId" type="hidden" value="">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-sm-12" >
                            @component('components.form.input',[
                                'name' => 'title',
                                'label' => 'Title',
                                'attributes' => 'disabled=disabled '
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.select',[
                                'name' => 'participate',
                                'label' => 'Status',
                                'required' => 'required',
                                'items' => ['1' => 'Participated','-1' => 'Has not participated yet','0'=>'Unknown'],
                                'itemsKeyValue' => true,
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12" dir="auto">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $('#editReservationSession').on('show.bs.modal', function (event) {
            const parentEditReservationSession = $("#reservation-session-edit-modal-body");
            const idEditReservationSession = $(event.relatedTarget).data('id');
            const fullPathEditReservationSession = "{{ route('reservationsessions.show', ':path') }}";
            const fullUrlEditReservationSession = fullPathEditReservationSession.replace(':path', idEditReservationSession);

            ajaxSender(fullUrlEditReservationSession, 'get', 'get', '', function (response) {
                let data = response.data;
                console.log(response);
                const formUrl = "{{ route('reservationsessions.update',':path')  }}";
                const fullFormUrl = formUrl.replace(':path', data.id);
                $(parentEditReservationSession).find("form").attr('action', fullFormUrl);
                $(parentEditReservationSession).find("#title").val(data.title);
                $(parentEditReservationSession).find("#participate").val(data.participate).change();

            });
        });
    </script>
@endpush