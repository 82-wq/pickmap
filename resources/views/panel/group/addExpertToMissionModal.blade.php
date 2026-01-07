<div id="addExpertToMissionModal" class="modal fade" tabindex="1">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content" id="addExpertToMission-modal-body">
            <div class="modal-body p-3 pt-4">
                <div class="text-center">
                    <i class="dripicons-user h1 text-success"></i>
                    <p class="mt-2 mission_name"></p>
                    <h4 class="mt-2 mb-4">{{ __("Choose Expert for this mission?") }}</h4>
{{--                    <form href="##" onsubmit="sendExportIdToServer();" >--}}
                        <input type="text"
                               class="form-control js-filter-input "
                               placeholder="{{ __("Search") }}..."
                               id="searchInExpertList">
                        <div class="px-0 py-1 border border-2 border-light js-box-content expert_list"
                             style="max-height: 200px; overflow-y: auto;"></div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <button type="button" class="btn btn-sm btn-outline-secondary waves-effect flex-fill me-1 ms-0"
                                    data-bs-dismiss="modal">
                                {{__("Cancel")}}
                            </button>
                            <button type="button" onclick="sendExportIdToServer();"
                                    class="btn btn-sm btn-success waves-effect waves-light flex-fill ms-1 me-0">
                                {{ __("Save and update") }}
                            </button>
                        </div>
{{--                    </form>--}}
                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const parentAddExpertToMissionModal = $('#addExpertToMission-modal-body');
        let parentAddExpertToMissionStructureIdInModal=null;
        $('#addExpertToMissionModal').on('show.bs.modal', function (event) {
            var mission_id = $(event.relatedTarget).data('mission-id');
            var structure_id = $(event.relatedTarget).data('structure-id');
            var where = $(event.relatedTarget).data('where');
            var expert_id = $(event.relatedTarget).data('expert-id');

            parentAddExpertToMissionStructureIdInModal = structure_id;
            var showStructureById = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '/structure/' + structure_id;
            ajaxSender(showStructureById, 'get', 'get', '', function (response) {
                const data = response.data;
                // var addExpertToMissionModalFormUrl =  BASE_URL + "/" + GroupID + "/mission/" + ParentMissionID + "/structure/" + structure_id;
                // $(parentAddExpertToMissionModal).find("form").attr('action',addExpertToMissionModalFormUrl);
                $(parentAddExpertToMissionModal).find(".mission_name").html(data.full_name);
                $(parentAddExpertToMissionModal).find(".full_description").html(data.full_description);
                var expertList = JSON.parse(localStorage.getItem('ExpertList'));
                $(parentAddExpertToMissionModal).find(".expert_list").html(generateExpertListInDeleteModal(expertList));
            });

            function generateExpertListInDeleteModal(list) {
                var row = '';
                if (list.length > 0) {
                    $.each(list, function (key, value) {
                        row += '<a href="javascript:void(0)" class="d-block h-light js-box-content-item border-bottom border-light" data-search="' + value.full_name + '">';
                        row += '<label class="d-flex align-items-center p-2 cursor-pointer " for="expert_id_'+value.id+'">';
                        row += '<img alt="' + value.full_name + '" src="' + value.avatar_url + '" class="rounded-circle ms-0 me-2" height="24">';
                        row += '<h6 class="text-muted fw-normal my-0">' + value.full_name + '</h6>';
                        row += '<div class="flex-fill text-end">';
                        row += '<input type="radio" class="radio-blue mx-1" name="expert_id" required id="expert_id_'+value.id+'" value="' + value.id + '" '+ (expert_id == value.id ? "checked" : null) +'>';
                        row += '</div>';
                        row += '</label>';
                        row += '</a>';
                    });
                } else {
                    row += '<div class="d-block text-center p-2 alert alert-warning m-1">{{ __("List is empty") }}</div>';
                }
                return row;
            }

        });


        function sendExportIdToServer(event){
            let expertsIDS = parentAddExpertToMissionModal.find('input[name="expert_id"]');
            let expertsIDSelected = null;
            $.each(expertsIDS, function (key,value){
                if($(value).is(':checked')){
                    expertsIDSelected = $(value).val();
                }
            });

            if (expertsIDSelected == null){
                flash('{{ __("Choose some one please") }}','error')
            }else{
                var AdminExpertUrl = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '/structure/' + parentAddExpertToMissionStructureIdInModal;
                let AdminExpertParameter = JSON.stringify({"expert_id": parseInt(expertsIDSelected)});
                ajaxSenderJson(AdminExpertUrl,'post','PATCH',AdminExpertParameter,function (res){
                    flash('{{ __("DONE!")}}');
                    contentGetMission();
                    $("#addExpertToMissionModal").modal('hide');
                });
            }
        }

    </script>
@endpush