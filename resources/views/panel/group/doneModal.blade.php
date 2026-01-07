<div id="done-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" id="done-modal-body">
            <div class="modal-body">
                <div class="text-center">
                    <i class="dripicons-checkmark h1 text-success"></i>
                    <h4 class="text-success">حالت تائید</h4>
                    <p class="mt-3 text-muted">
                        در این وضعیت، کاربر قادر است فقط ماموریت خود را تائید
                        نماید.
                    </p>
                    <p class="mt-3 text-danger">
                        پس از ایجاد امکان تغییر نوع فرم وجود ندارد
                    </p>
                    <hr class="mb-2 mt-3"/>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="customCheck123DONE" onchange="activeSubmitBtn()"/>
                            <label class="form-check-label" for="customCheck123DONE">
                                <small>
                                    تایید و ایجاد فرم از نوع تاییدی
                                </small>
                            </label>
                        </div>
                        <button type="button"
                                onclick="createDoneFormForMission();"
                                disabled
                                class="btn btn-primary submit-btn">
                            تائید نهایی و ذخیره
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>


@push('js')
    <script>
        const parentDoneMissionModal = $('#done-modal-body');
        let FormDONE = '';
        let DoneModalWhereStructure = '';
        $('#done-modal').on('show.bs.modal', function (event) {
            DoneModalWhereStructure = $(event.relatedTarget).data('where');
            let mission_id = $(event.relatedTarget).data('mission-id');
            let structure_id = $(event.relatedTarget).data('structure-id');
            FormDONE = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID +'/structure/'+ structure_id + '/form';
        });

        function createDoneFormForMission(){
            let para = 'form_id=1&type='+DoneModalWhereStructure+'&for='+DoneModalWhereStructure;
            ajaxSender(FormDONE, 'post', 'post', para, function (response){
                contentGetMission();
                $("#done-modal").modal('hide');
            });
        }


        function activeSubmitBtn() {
            if (parentDoneMissionModal.find("#customCheck123DONE").is(':checked')) {
                parentDoneMissionModal.find(".submit-btn").removeAttr('disabled');
            } else {
                parentDoneMissionModal.find(".submit-btn").attr('disabled', 'disabled');
            }
        }
    </script>
@endpush