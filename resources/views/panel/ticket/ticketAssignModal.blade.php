<div class="modal fade"
     id="ticketAssignModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <div class="d-flex justify-content-start align-items-center mb-3">
                            <button type="button" class="btn-close me-3" data-bs-dismiss="modal" aria-label="Close"></button>
                           <div>
                               <h3>
                                   تخصیص تیکت
                               </h3>
                               <div class="d-flex justify-content-start gap-1 align-items-center">
                                   <span class="d-block mb-1 text-muted font-10">{{ $user->full_name }}</span>
                                   <span class="d-block mb-1 font-18">•</span>
                                   <span class="d-block mb-1 text-muted font-10">
                                       @if(!empty($ticket->apply_id))
                                           @if(sizeof($user->applies) > 0)
                                               @foreach($user->applies as $apply)
                                                   @if($apply->id == $ticket->apply_id)
                                                       {{ $apply->visa->full_name }}
                                                   @endif
                                               @endforeach
                                           @endif
                                       @endif
                                   </span>
                               </div>
                           </div>
                            <span class="loadingTicketAssignModal d-none"><x-spinner-15px color="text-primary"/></span>
                        </div>
                        <hr>
                        <x-user-list-by-role-select
                            name="to_user_id"
                            id="ticket_assign_to_user_id"
                            title="کارشناس"
                            class="urlAddParameterFilter"
                            selected="{{ old('to_user_id',request()->get('to_user_id','')) }}"
                            :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-primary waves-effect submit"
                                        onclick="AssignTicketTo(this);">
                                    {{ __("Save and update") }}
                                    <span class="loadingTicketAssignModal d-none"><x-spinner-15px color="text-white"/></span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="mx-2 bg-light p-2 rounded-3">
                            <h3>
                                تاریخچه کارشناس
                            </h3>
                            <div class="list-unstyled px-2"
                                style="min-height: 250px;max-height: 250px;overflow-y: scroll;"
                                id="assignTicketHistory">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let ticketAssignModalParent = $("#ticketAssignModal");
        $('#ticketAssignModal').on('show.bs.modal', function (event) {
            ticketAssignModalParent.find("#assignTicketHistory").html(loadingHtml())
            GetTicketAssignList()
            $('#ticket_assign_to_user_id').select2({
                dropdownParent: $('#ticketAssignModal')
            });
        });

        function GetTicketAssignList(){
            let URL = `{{ url('/') }}/api/panel/v3/ticket-assign/${TicketID}`;
            ajaxSender(URL,'get','get','',function (res){
                let data = res.data;
                ticketAssignModalParent.find("#assignTicketHistory").html(generateAssignHistoryRows(data))
                function generateAssignHistoryRows(data){
                    if(data.length == 0) return '';
                    let row = ``;
                    data.map((item) => row += generateRow(item));
                    return row;
                    function generateRow(data){
                        return `<li class="d-flex justify-content-between align-items-start border-bottom py-2">
                                    <div>
                                        <span class="d-block text-muted position-relative line-after-to-bottom"
                                              style="margin-bottom: 6px;">
                                            از:
                                            ${data?.from_user?.full_name}
                                        </span>
                                        <span class="d-block text-secondary">
                                            <i class="fas fa-arrow-left text-muted" style="margin-right: 3px;"></i>
                                            به:
                                                ${data?.to_user?.full_name}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="mb-0 text-muted font-12 text-left">${data?.created_at}</p>
                                        <p class="mb-0 text-muted font-10 text-left">(${data?.created_at_jalali})</p>
                                    </div>
                                </li>`;
                    }
                }
            })
        }

        function AssignTicketTo() {
            let to_user_id = ticketAssignModalParent.find("select#ticket_assign_to_user_id").val();
            openLoading(true,'loadingTicketAssignModal');
            let fd = new FormData();
            fd.append('from_user_id', `{{ auth()->user()->id }}`);
            fd.append('ticket_id', TicketID);
            fd.append('to_user_id', to_user_id);
            fd.append('_method', "POST");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/ticket-assign`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,'loadingTicketAssignModal');
                    GetTicketAssignList();
                    delayToRun(function (){
                        $('#ticketAssignModal').modal("hide");
                    },500);
                    flash("{{ __("Ticket assign successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false,'loadingTicketAssignModal');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
