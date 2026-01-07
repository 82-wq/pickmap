<style>
    .js-box-table-search tr:hover.bg-light {
        background: #d5d6d7 !important;
    }
</style>
<div class="modal fade" id="showInvitationReportModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog   modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom" id="showInvitationReportModal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="loading"></div>
            <div class="modal-body position-relative " id="showInvitationReportModal-body">

                <div class="dataTables_scroll" style="overflow-x: scroll">
                        <div class=" dataTables_scrollBody"
                                style="position: relative; overflow: auto; max-height: 78vh; width: 100%;">
                                  <p id="invitationBody" >...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            const parent = $("#showOperatorUserReportModal");
            const showOperatorUserReportModalBody = parent.find('#showOperatorUserReportModal-body');

            $("#showInvitationReportModal").on('shown.bs.modal', function (event) {
                let invitationID = $(event.relatedTarget).data('id');
                showOperatorUserReportModalBody.addClass('d-none');
                ajaxSender('/invitations/' + invitationID, 'get', 'get', '', function (res) {
                    let data = res.data;
                    //console.log(data);
                    $("#invitationBody").html(data.description);
                    reloadSelect2();
                });
            });
        </script>
@endpush
