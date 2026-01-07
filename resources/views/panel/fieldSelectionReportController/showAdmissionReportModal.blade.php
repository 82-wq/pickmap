<style>
    .js-box-table-search tr:hover.bg-light {
        background: #d5d6d7 !important;
    }
</style>
<div class="modal fade" id="showAdmissionReportModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog   modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom" id="showAdmissionReportModal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="loading"></div>
            <div class="modal-body position-relative " id="showAdmissionReportModal-body">

                <div class="dataTables_scroll" style="overflow-x: scroll">
                    <div class=" dataTables_scrollBody"
                         style="position: relative; overflow: auto; max-height: 78vh; width: 100%;">
                        <h5> توضیحات : </h5>
                        <p id="AdmissionBody" >...</p>

                        <!-- <div>
                                        <h5>{{ __('Start term') }}</h5>
                                        <p id="termStart">
                                            ...
                                        </p>
                                  </div> -->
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

        $("#showAdmissionReportModal").on('shown.bs.modal', function (event) {
            let AdmissionID = $(event.relatedTarget).data('id');
            showOperatorUserReportModalBody.addClass('d-none');


            $("#AdmissionBody").html('...');
            $("#termStart").html('...');
            $("#campus_name").html('...');
            $("#apply_date").html('...');

            ajaxSender('/admission/' + AdmissionID, 'get', 'get', '', function (res) {
                let data = res.data;
                //console.log(data);
                $("#AdmissionBody").html(data.description);
                $("#termStart").html(data.start_term);
                $("#campus_name").html(data.campus.name);
                $("#apply_date").html(data.show_application_registration_date);

                reloadSelect2();
            });
        });
    </script>
@endpush
