<div id="form-builder" class="modal fade">
    <div class="modal-dialog modal-dialog-centered modal-full-width modal-dialog-scrollable"
         style="max-width: 1440px">
        <div class="modal-content  position-relative" id="form-builder-modal-body" style="height: 94vh;overflow-y: auto;overflow-x: hidden;">
            <div class="modal-header bg-light border-bottom">
                <h4 class="modal-title" id="fullWidthModalLabel">
                    {{__("Professional form maker")}}
                    <small class="text-muted" id="form-modal-mission-name"></small>
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding-bottom: 70px">
                <div class="row" style="height: 100%;">
                    <div class="col-xl-4 col-lg-5 col-md-12 border-end border-start-0" style="height: 100%; overflow: auto;">
                        <div class="card shadow-none">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h4 class="page-title flex-fill mb-3">
                                            {{ __("Forms") }}
                                        </h4>
                                        <div class="form-group">
                                            <input type="text"
                                                   name="form-builder-search-in-forms"
                                                   id="form-builder-search-in-forms"
                                                   class="js-filter-input-form  form-control"
                                                   placeholder="{{ __("Search in forms") }}">
                                            <div class="js-box-content my-3 unselected-list" id="forms-list" style="max-height: 10"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end card-body -->
                        </div>
                        <!-- end card-->
                    </div>

                    <div class="col-xl-8 col-lg-7 col-md-12" style="height: 100%; overflow: auto;">
                        <div class="row" style="z-index: 0">
                            <div class="col">
                                <div class="card shadow-none">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h4 class="page-title">ساختار فرم</h4>
                                            <span class="text-muted">
                                            <i class="fe-calendar"></i>
                                            <span>1400/01/16</span>
                                        </span>
                                        </div>

                                        <hr/>

                                        <div class="row">
                                            <div class="col">
                                                <div class="card shadow-none">
                                                    <ul class="card-body p-0 px-2 list-unstyled" id="sortableFormMissions">
                                                        <!-- task -->

                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light border-top w-100 position-absolute d-flex justify-content-between align-items-center"
                 style="bottom: 0; left: 0">

                <div class="flex-fill">
                    <button type="button" class="btn btn-light bg-white" data-bs-dismiss="modal">
                        {{__("Cancel")}}
                    </button>
                </div>

                <div class="form-check bg-white d-inline-block border py-1 ps-4 pe-2 me-4 ms-0">
                    <input type="checkbox" class="form-check-input" id="autoConfirm"/>
                    <label class="form-check-label" for="autoConfirm">{{__("The form will be approved automatically")}}</label>
                </div>

                <button type="button" class="btn btn-primary" onclick="finalSaveFormBuilder();">
                    {{ __("Final approval and save") }}
                </button>

            </div>

        </div>
    </div>
    <!-- /.modal-content -->
</div>

@include('panel.group.deleteModalForm')


@push('js')
    <script>
        const parentFormMissionModal = $('#form-builder-modal-body');
        const parentFormMissionSortableList = $('#sortableFormMissions');
        let parentFormMissionStructureId = 0;
        $('#form-builder').on('show.bs.modal', function (event) {
            var array = $(event.relatedTarget).closest("li").data("array");
            var structure_id = array.structure_id;
            parentFormMissionStructureId = array.structure_id;
            // console.log(array);
            FormGetContent();
            //get form list items
            let formsList = "{{ route('forms.list') }}";
            ajaxSender(formsList, 'get', 'get', '', function (response) {
                const formsListData = response.data;
                //search input
                // console.log(formsListData);
                parentFormMissionModal.find("#forms-list").html(generateFormListItem(formsListData));
                FormMissionSort();
            });

            function generateFormListItem(data) {
                row = '';
                if (data.length > 0) {
                    console.log(data);
                    $.each(data, function (key, value) {
                        if (value.full_label !== null) {
                            row += '<a href="javascript:void(' + value.id + ');" data-search="' + value.full_label + '" data-fa="' + value.label + '" data-en="' + value.en_label + '" data-id="' + value.id + '" class="d-block bg-light p-2 mb-2 js-box-content-item">';
                            row += '<div class="d-flex justify-content-between align-items-center">';

                            row += '<span class="flex-fill text-dark font-12">' + value.full_label + '</span>';

                            row += '<div class="list-icon">';
                            if (value.type == 'textarea') {
                                row += '<i class="fe-align-right " title="' + value.type + '"></i>'
                                row += '<small>' + value.type + '</small>';
                            }
                            ;
                            if (value.type == 'date') {
                                row += '<i class="fe-calendar " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'checkbox') {
                                row += '<i class="fe-check-square " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'radio') {
                                row += '<i class="fe-check-circle " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'file') {
                                row += '<i class="fe-upload-cloud " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'multiselect') {
                                row += '<i class="fe-list " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'input') {
                                row += '<i class="fe-type list-icon" title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'done') {
                                row += '<i class="fe-airplay " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            if (value.type == 'html') {
                                row += '<i class="fe-anchor " title="' + value.type + '"></i>';
                                row += '<small>' + value.type + '</small>';
                            }
                            row += '</div>';

                            row += '<button type="button" onclick="addFormToMission(this);" class="btn btn-primary btn-sm waves-effect"><i class="fe-plus"></i></button>';
                            row += '</div>';
                            row += '</a>';
                        }
                    });
                }
                return row;
            }
        });

        function finalSaveFormBuilder() {
            let autoConfirm = 0;
            if (parentFormMissionModal.find("#autoConfirm").is(':checked')) autoConfirm = 1
            let Parameter = JSON.stringify({"automatic_confirmation": autoConfirm});
            let DONEForm = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '/structure/' + parentFormMissionStructureId;
            ajaxSenderJson(DONEForm, 'post', 'PATCH', Parameter, function (res) {
                contentGetMission();
                flash('{{ __("DONE!") }}', 'success');
            });
            $('#form-builder').delay(1000).fadeOut(450).delay(1000).modal('hide');
        }

        //get form content form items form mission
        function FormGetContent() {
            //get form data from api
            let FormIndex = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '/structure/' + parentFormMissionStructureId + '/form';
            ajaxSender(FormIndex, 'get', 'get', '', function (response) {
                const formsIndexData = response.data;
                //search input
                // console.log("formsIndexData: " , formsIndexData);
                parentFormMissionModal.find("#form-modal-mission-name").html(formsIndexData.full_name);
                if (formsIndexData.automatic_confirmation == true) {
                    parentFormMissionModal.find("#autoConfirm").attr('checked', 'checked');
                    parentFormMissionModal.find("#autoConfirm").prop('checked', true);
                } else {
                    parentFormMissionModal.find("#autoConfirm").removeAttr('checked');
                    parentFormMissionModal.find("#autoConfirm").prop('checked', false);
                }
                parentFormMissionModal.find("#sortableFormMissions").html(generateStructureFormItem(formsIndexData.forms));
            });

            function generateStructureFormItem(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        //console.log(value);
                        row += '<li class="list-item"  data-structure-id="' + value.structure_id + '">';
                        row += '<div class=" row bg-light p-2 mb-2">';
                        row += '<div class="d-flex justify-content-between align-items-center task-item">';
                        row += '<span class="flex-fill ms-2 me-0">' + value.full_label + '</span>';

                        row += '<div class="list-icon">';
                        if (value.type == 'textarea') {
                            row += '<i class="fe-align-right" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'date') {
                            row += '<i class="fe-calendar" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'checkbox') {
                            row += '<i class="fe-check-square" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'radio') {
                            row += '<i class="fe-check-circle" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'file') {
                            row += '<i class="fe-upload-cloud" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'multiselect') {
                            row += '<i class="fe-list" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'input') {
                            row += '<i class="fe-type" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'done') {
                            row += '<i class="fe-airplay" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        if (value.type == 'html') {
                            row += '<i class="fe-anchor" title="' + value.type + '"></i>';
                            row += '<small>' + value.type + '</small>';
                        }
                        row += '</div>';

                        row += '<button type="button" data-structure-id="' + value.structure_id + '" class="btn btn-sm btn-outline-danger waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#delete-form-modal">{{ __("Delete") }}</button>';
                        row += '</div>';
                        row += '</div>';
                        row += '</li>';
                    });
                }
                return row;
            }
        }


        function addFormToMission(object) {
            let tag = $(object).closest('a.js-box-content-item');
            let id = tag.attr('data-id');
            let findFormInMissionExists = parentFormMissionSortableList.find('.list-item[data-id="' + id + '"]');
            findFormInMissionExists.find('.empty-list').remove();
            if (findFormInMissionExists.length === 0) {
                let FormIndex = BASE_URL + '/' + GroupID + '/mission/' + ParentMissionID + '/structure/' + parentFormMissionStructureId + '/form';
                let param = 'form_id=' + id;
                ajaxSender(FormIndex, 'post', 'post', param, function (response) {
                    FormGetContent()
                    contentGetMission()
                });
            } else {
                flash('{{ __("Already registered") }}', 'error');
            }
        }


        function FormMissionSort() {
            $("#sortableFormMissions").sortable({
                update: function (event, ui) {
                    var currentId = $($(ui)[0].item).attr('data-structure-id') ? $($(ui)[0].item).attr('data-structure-id') : 1;
                    var idsInOrder = $("#sortableFormMissions").sortable('toArray', {attribute: 'data-structure-id'});
                    var arr = [];
                    $.each(idsInOrder, function (key, value) {
                        arr.push({'structure_id': value, 'position': key});
                    });
                    console.log(arr);
                    let FormBuilderSortURL = BASE_URL + "/" + GroupID + "/mission/" + ParentMissionID + '/structure/' + parentFormMissionStructureId + '/form/' + currentId;
                    let FormBuilderSortParameter = JSON.stringify({"rows": arr});
                    ajaxSenderJson(FormBuilderSortURL, 'post', 'PATCH', FormBuilderSortParameter, function (res) {
                        flash('{{ __("DONE!")}}');
                    });
                },
                axis: "y",
                delay: 100,
                opacity: 0.5,
                cursor: "move",
                key: "sort",
                helper: "clone",
                forceHelperSize: true
            });
        }


    </script>
@endpush
