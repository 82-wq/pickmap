<div id="automaticConfirmationModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" id="automaticConfirmationModal-body">
            <div class="modal-body">
                <div class="text-center">
                    <i class=" fas fa-check-double text-success my-2" style="font-size: 36px"></i>
{{--                    <i class="dripicons-checkmark h1 text-success"></i>--}}
                    <h4 class="text-success">تایید خودکار گزینه</h4>
                    <p class="mt-3 text-muted">
                        در این حالت ماموریت انتخابی به صورت خودکار توسط سیستم تایید می‌شود.
                    </p>
                    <hr class="mb-2 mt-3"/>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" id="customCheckAutomaticConfirmationModal" role="switch"/>
                            <label class="form-check-label" for="customCheckAutomaticConfirmationModal">
                                <small>
                                    فعال کردن تایید خودکار گزینه
                                </small>
                            </label>
                        </div>
                        <button type="button" onclick="AutoConfirmMission();" class="btn btn-primary ">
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
        const parentAutoConfirmMissionModal = $('#automaticConfirmationModal-body');
        let AutoConfirmURL = '';
        $('#automaticConfirmationModal').on('show.bs.modal', function (event) {
            let automatic_confirmation = $(event.relatedTarget).data('automatic-confirmation');
            let mission_id = $(event.relatedTarget).data('mission-id');
            let structure_id = $(event.relatedTarget).data('structure-id');
            //refresh list when send ajax
            AutoConfirmURL = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '/structure/' + structure_id;

            if(automatic_confirmation == true){
                parentAutoConfirmMissionModal.find("#customCheckAutomaticConfirmationModal").attr('checked','checked');
                parentAutoConfirmMissionModal.find("#customCheckAutomaticConfirmationModal").prop('checked',true);
            }else{
                parentAutoConfirmMissionModal.find("#customCheckAutomaticConfirmationModal").removeAttr('checked');
                parentAutoConfirmMissionModal.find("#customCheckAutomaticConfirmationModal").prop('checked',false);
            }

        });

        function AutoConfirmMission() {
            let autoConfirm = 0;
            if (parentAutoConfirmMissionModal.find("#customCheckAutomaticConfirmationModal").is(':checked')) autoConfirm = 1
            let Parameter = JSON.stringify({"automatic_confirmation": autoConfirm});
            ajaxSenderJson(AutoConfirmURL, 'post', 'PATCH', Parameter, function (res) {
                contentGetMission();
                flash('{{ __("DONE!") }}','success')
                $("#automaticConfirmationModal").modal('hide');
            });
        }
    </script>
@endpush