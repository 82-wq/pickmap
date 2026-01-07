<div class="modal fade" id="showUserAdmissionDetailsModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-right" role="document">
        <div class="modal-content shadow-none" style="box-shadow:none!important;">
            <div class="modal-header border-bottom" id="showUserAdmissionDetailsModal-header">
                <div class="d-flex align-items-center">
                    <span class="full_name  font-body px-2" style="font-weight: 900;">
                        {{ __("Admission list") }}
                    </span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body position-relative px-2" id="showUserAdmissionDetailsModal-body">

            </div>
        </div>
    </div>

    @push('js')
        <script>
            const parentShowUserAdmissionDetailsModal = $("#showUserAdmissionDetailsModal");
            const showUserAdmissionDetailsModalHeader = parentShowUserAdmissionDetailsModal.find('#showUserAdmissionDetailsModal-header');
            const showUserAdmissionDetailsModalBody = parentShowUserAdmissionDetailsModal.find('#showUserAdmissionDetailsModal-body');
            $("#showUserAdmissionDetailsModal").on('shown.bs.modal', function (event) {
                let user_id = $(event.relatedTarget).data('user-id');
                let apply_id = $(event.relatedTarget).data('apply-id');
                let visa_id = $(event.relatedTarget).data('visa-id');
                showUserAdmissionDetailsModalBody.html(loadingHtml());
                let para = `&user_id=${user_id}&apply_id=${apply_id}&visa_id=${visa_id}`;
                ajaxSender('/admission-report/' + user_id, 'get', 'get', para, function (res) {
                    let data = res.data;
                    showUserAdmissionDetailsModalBody.html(generateRows(data));
                    function generateRows(data){
                        let row = '';
                        if(data.length==0){
                            row += emptyList("{{__("Empty")}}");
                        }else{
                            data.map((item)=> row += generateRow(item));
                        }
                        return row;
                        function generateRow(data){
                            let row = `<div class="card border-bottom border-light py-2 px-2 mb-1">
<div class="d-flex justify-content-between align-items-center mb-2 ">
                    <div>
                        <span class="text-muted">
                        ${ data.priority == 1 ? '{{__("First admission")}}' : '' }
                        ${ data.priority == 2 ? '{{__("Second admission")}}' : '' }
                        ${ data.priority == 3 ? '{{__("Third admission")}}' : '' }
                        ${ data.priority == null ? '{{__("Unknown")}}' : '' }
                        </span>
                    </div>
                    <div>
                        <span class="alert badge alert-light shadow-sm border-secondary rounded-pill m-0 font-10 p-1 px-2">
                           ${ data.offer_status == 'offer_received' ? '{{__("offer_received")}}' : '' }
                           ${ data.offer_status == 'offer_not_received' ? '{{__("offer_not_received")}}' : '' }
                           ${ data.offer_status == 'receive COE' ? '{{__("receive COE")}}' : '' }
                           ${ data.offer_status == 'Send to Agent' ? '{{__("Send to Agent")}}' : '' }
                           ${ data.offer_status == 'submitted' ? '{{__("submitted")}}' : '' }
                           ${ data.offer_status == 'Deferred' ? '{{__("Deferred")}}' : '' }
                           ${ data.offer_status == 'GTE_rejected' ? '{{__("GTE_rejected")}}' : '' }
                           ${ data.offer_status == 'change_of_admission_due_to_incorrect_selection' ? '{{__("change_of_admission_due_to_incorrect_selection")}}' : '' }
                           ${ data.offer_status == 'acceptance_changes_at_the_clients_request' ? '{{__("acceptance_changes_at_the_clients_request")}}' : '' }
                           ${ data.offer_status == 'failure_to_accept_university' ? '{{__("failure_to_accept_university")}}' : '' }
                           ${ data.offer_status == null ? '{{__("Unknown")}}' : '' }
                        </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <span class="d-block font-10">{{ __("Date sent to the agent") }}</span>
                        <span  class="d-block font-weight-bold">${data.date_sent_to_agent??'---'}</span>
                    </div>
                    <div class="col">
                        <span class="d-block  font-10">{{ __("Date of application") }}</span>
                        <span  class="d-block font-weight-bold">${data.application_registration_date??'---'}</span>
                    </div>
                </div>
</div>`;
                            return row;
                        }

                    }
                });
            });
        </script>
@endpush
