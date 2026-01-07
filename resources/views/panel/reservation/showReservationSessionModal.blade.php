<div class="modal fade" id="showReservationSessionModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="reservation-session-info-modal-body"></div>
        </div>
    </div>
</div>

@include('panel.reservation.editReservationSession')
@push('js')
    <script>
        let parentShowReservationSessionModal =  $("#reservation-session-info-modal-body");
        let idShowReservationSessionModal;
        let fullPathShowReservationSessionModal;
        let fullUrlShowReservationSessionModal;
        $('#showReservationSessionModal').on('show.bs.modal', function (event) {
            idShowReservationSessionModal = $(event.relatedTarget).data('id');
            fullPathShowReservationSessionModal = "{{ route('reservations.show', ':path') }}";
            fullUrlShowReservationSessionModal = fullPathShowReservationSessionModal.replace(':path', idShowReservationSessionModal);
            ListOfReservationSession();
        });

        function ListOfReservationSession(){
            ajaxSender(fullUrlShowReservationSessionModal, 'get', 'get', '', function (response) {
                const data = response.data;
                $(parent).empty();
                if(data.reservation_sessions.length > 0){
                    $(parentShowReservationSessionModal).html('<table class="table table-responsive table-hover table-striped w-100" id="datatableTableReservationSession"><thead class="table-dark"><tr><th class="text-center">{{ __("Session title") }}</th><th class="text-center">{{ __("Status") }}</th><th class="text-center">{{ __("Action") }}</th></tr></thead></table>');

                    let rows = '';
                    rows += '<tbody>';
                    $.each(data.reservation_sessions,function(key,value){
                        rows += '<tr>';
                        rows += '<td class="text-center">'+value.title+'</td>';
                        rows += '<td class="text-center '+ (value.participate === 1 ? 'text-success' : (value.participate === -1 ? 'text-danger' : 'text-secondary')) +'">'+value.participate_fa +'</td>';
                        rows += '<td class="text-center"><a class="action-icon " href="javascript:void(0);" data-id="'+value.id+'" data-bs-toggle="modal" data-bs-target="#editReservationSession"><i class="ti-info-alt"></i></a></td>';
                        rows += '</tr>';
                    });
                    rows += '</tbody>';
                    $(parentShowReservationSessionModal).find('#datatableTableReservationSession').append(rows);
                }else{
                    $(parentShowReservationSessionModal).html('<span class="alert alert-danger d-block text-center">{{ __("Nothing to show") }}</span>');
                }
            });
        }
    </script>
@endpush