<div id="delete-modal" class="modal fade" tabindex="1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content" id="delete-modal-body">
            <div class="modal-body p-3 pt-4">
                <div class="text-center">
                    <i class="dripicons-warning h1 text-warning"></i>
                    <h4 class="mt-2">{{ __("Mission removed?") }}</h4>
                    <h4>
                        <small class="text-muted">{{ __("Form type") }}: </small>
                        <span class="form_is_done"></span>
                    </h4>
                    <p class="mt-2">
                        <span class="badge bg-danger mission_count">0</span>
                        <small>
                            {{ __("Subset of") }}
                            <span class="fw-bold font-weight-bold mission_name"></span>
                            {{ __("deleted.") }}
                        </small>
                    </p>
                    <span class="full_description py-2 d-block text-start"></span>

                    <div class="d-flex justify-content-between align-items-center bg-light px-2 py-1">
                        <h6>
                            {{ __("Users for whom this mission is deleted") }}
                        </h6>
                        <span class="badge badge-soft-secondary"><i class="fe-user ms-1"></i><span class="user_count"></span></span>
                    </div>
                    <ul class="px-0 py-1 border border-2 border-light user_list" style="max-height: 160px; overflow-y: auto;"></ul>

                    <div class="row">
                        <div class="col-md-12">
                            <label for="acceptedToDeleteMission" class="text-start d-block fw-normal">
                                <input type="checkbox" name="acceptedToDelete" id="acceptedToDeleteMission" onchange="activeDeleteBtn();">
                                {{ __("You agree to delete this mission?") }}
                            </label>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <button type="button" class="btn btn-sm btn-outline-secondary waves-effect flex-fill me-1 ms-0"
                                data-bs-dismiss="modal">
                            {{__("Cancel")}}
                        </button>
                        <button type="button"
                                id="deleteBtn"
                                disabled
                                class="btn btn-sm btn-danger waves-effect waves-light flex-fill ms-1 me-0">
                            {{ __("Delete") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const parentDeleteMissionModal = $('#delete-modal-body');
        $('#delete-modal').on('show.bs.modal', function (event) {
            var mission_id = $(event.relatedTarget).data('mission-id');
            var where = $(event.relatedTarget).data('where');
            var structure_id = $(event.relatedTarget).data('structure-id');
            var onclick = "deleteMission(this," + GroupID + "," + ParentMissionID + "," + mission_id + "," + structure_id + ",'" + where + "')";
            parentDeleteMissionModal.find('#deleteBtn').attr('onclick', onclick);
            parentDeleteMissionModal.find("#acceptedToDeleteMission").prop('checked',false);
            parentDeleteMissionModal.find("#deleteBtn").attr('disabled', 'disabled');

            var showStructureById = BASE_URL + '/'+ GroupID + '/mission/' + ParentMissionID +'/structure/' + structure_id;
            ajaxSender(showStructureById, 'get', 'get', '', function (response) {
                const data = response.data;
                $(parentDeleteMissionModal).find(".mission_count").html(data.form_object_count);
                $(parentDeleteMissionModal).find(".mission_name").html(data.full_name);
                $(parentDeleteMissionModal).find(".full_description").html(data.full_description);
                $(parentDeleteMissionModal).find(".user_count").html(data.user_count);
                $(parentDeleteMissionModal).find(".user_list").html(generateUserListInDeleteModal(data.user_list));
                if(data.form_is_done){
                    parentDeleteMissionModal.find('.form_is_done').html('<span class="badge badge-soft-success">{{ __("Confirmation") }}</span>');
                }else{
                    parentDeleteMissionModal.find('.form_is_done').html('<span class="badge badge-soft-primary">{{ __("Form Builder") }}</span>');
                }
            });

            function generateUserListInDeleteModal(list){
                var row = '';
                if(list.length > 0){
                    $.each(list, function (key, value){
                       row += '<li class="d-flex align-items-center justify-content-between px-2 py-1">';
                       row += '<div class="d-flex align-items-center">';
                       row += '<img alt="'+value.full_name+'" src="'+ value.avatar_url +'" class="rounded-circle ms-0 me-2" height="24">';
                       row += '<h6 class="text-muted fw-normal my-0">'+value.full_name+'</h6>';
                       row += '</div>';
                       row += '<a href="'+value.link+'" target="_blank" class="btn btn-outline-success btn-xs py-0 px-1">{{ __("View file") }}</a>';
                       row += '</li>';
                    });
                }else{
                    row += '<li><div class="d-block text-center p-2 alert m-1">{{ __("List is empty") }}</div></li>';
                }
                return row;
            }
        });

        function deleteMission(object, GroupID, ParentMissionID, mission_id, structure_id, where) {
            var DeleteURL = BASE_URL + '/'+ GroupID + '/mission/' + ParentMissionID +'/structure/' + structure_id;
            var DeleteParameter = "structure_id=" + structure_id;
            console.log(DeleteURL);

            ajaxSender(DeleteURL, 'DELETE', 'DELETE', DeleteParameter, function (response) {
                contentGetMission();
                $("#delete-modal").modal("hide");
            });
        }


        function activeDeleteBtn() {
            if (parentDeleteMissionModal.find("#acceptedToDeleteMission").is(':checked')) {
                parentDeleteMissionModal.find("#deleteBtn").removeAttr('disabled');
            } else {
                parentDeleteMissionModal.find("#deleteBtn").attr('disabled', 'disabled');
            }
        }
    </script>
@endpush