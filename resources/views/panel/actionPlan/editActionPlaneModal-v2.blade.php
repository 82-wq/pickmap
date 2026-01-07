<div class="modal fade" id="editActionPlaneModal-v2" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-between w-100">
                    <div>
                        <span class="fw-bold font-16 title">{{ __("Request from the operator") }}</span>
                        <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                    </div>
                </div>
                <div class="d-flex justify-content-end align-items-center gap-2 w-25">
                    <button type="button" class="btn-close text-white mx-0" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body">
                <form action="{{ url('/') }}/api/panel/v3/action-plans">
                    @csrf
                    @method('POST')
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="client_id" id="client_id" value="">
                    <input type="hidden" name="apply_id" id="apply_id" value="">
                    <input type="hidden" name="priority" id="priority" value="">
                    <input type="hidden" name="status" id="status" value="">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-12 col-md-2 creator-box">
                                    <div class="form-group ">
                                        <label for="Functor" title="Functor" class="mb-2">
                                            {{__('Creator')}}
                                        </label>
                                        <div class="d-block">
                                            <span class="user-creator-list"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group ">
                                        <label for="assignee" title="assignee" class="mb-2">
                                            {{__('Assignee')}}
                                        </label>
                                        <div class="d-block">
                                            <span class="user-operator-list"></span>
                                            <div
                                                class="dropdown d-inline-block bg-light text-blue mx-1 rounded-circle ">
                                                <a href="javascript:void(0);"
                                                   data-bs-toggle="dropdown"
                                                   aria-haspopup="true"
                                                   aria-expanded="false"
                                                   onclick="$('#createActionPlaneModal-v2').find('#users_list').trigger('click');"
                                                   style="height: 40px;width: 40px;    padding: 10px 13px;"
                                                   class="dropdown-toggle position-relative d-inline-block">
                                                    <i class="mdi mdi-plus d-block"></i>
                                                </a>
                                                <div class="dropdown-menu  p-2 rounded-3" style="min-width: 450px;"
                                                     data-bs-popper-placement="bottom-end">
                                                    <div class="w-100 d-block px-1 py-3 position-relative">
                                                        <input type="text"
                                                               onkeyup="findOperator_edit(this)"
                                                               class="form-control rounded-3 "
                                                               style="    padding: 10px 42px!important;"
                                                               autocomplete="off"
                                                               placeholder="{{ __("Search among oprators...") }}"
                                                               id="assignee_user_list" name="assignee_user_list">
                                                        <i class="fas fa-search"
                                                           style="position: absolute;left: 20px;top:40px;"></i>
                                                    </div>
                                                    <div class="assignee_user_list"
                                                         style="max-height: 185px;overflow-y: scroll;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="client" title="client" class="mb-2">
                                        {{__('Client/Visa')}}
                                    </label>
                                    <div class="d-block">
                                        <span class="client_selected"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <label>توضیحات:</label>
                                </div>
                                <div class="col-12 pe-0 mb-3"  >
                                    <div class=" bg-light rounded-3 px-3 py-3" id="description"></div>
                                </div>
                            </div>

                            <div class="row activities_section">
                                <div class="col-12">
                                    <label class="d-block border-b border-light pb-2">
                                        <svg width="18" height="15" viewBox="0 0 18 15" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M1.5 2.37492H7.33333C7.675 2.37492 7.95833 2.09159 7.95833 1.74992C7.95833 1.40825 7.675 1.12492 7.33333 1.12492H1.5C1.15833 1.12492 0.875 1.40825 0.875 1.74992C0.875 2.09159 1.15833 2.37492 1.5 2.37492ZM1.5 6.54159H7.33333C7.675 6.54159 7.95833 6.25825 7.95833 5.91659C7.95833 5.57492 7.675 5.29159 7.33333 5.29159H1.5C1.15833 5.29159 0.875 5.57492 0.875 5.91659C0.875 6.25825 1.15833 6.54159 1.5 6.54159ZM1.5 10.7083H16.5C16.8417 10.7083 17.125 10.4249 17.125 10.0833C17.125 9.74159 16.8417 9.45825 16.5 9.45825H1.5C1.15833 9.45825 0.875 9.74159 0.875 10.0833C0.875 10.4249 1.15833 10.7083 1.5 10.7083ZM1.5 14.8749H16.5C16.8417 14.8749 17.125 14.5916 17.125 14.2499C17.125 13.9083 16.8417 13.6249 16.5 13.6249H1.5C1.15833 13.6249 0.875 13.9083 0.875 14.2499C0.875 14.5916 1.15833 14.8749 1.5 14.8749ZM12.4 6.95825H14.7667C16.05 6.95825 16.7083 6.30825 16.7083 5.01659V2.64992C16.7083 1.36659 16.0583 0.708252 14.7667 0.708252H12.3917C11.1083 0.708252 10.45 1.35825 10.45 2.64992V5.02492C10.4583 6.30825 11.1083 6.95825 12.4 6.95825ZM14.7667 1.95825C15.3583 1.95825 15.4583 2.05825 15.4583 2.64992V5.02492C15.4583 5.61659 15.3583 5.71659 14.7667 5.71659H12.3917C11.8 5.71659 11.7 5.61659 11.7 5.02492V2.64992C11.7 2.05825 11.8 1.95825 12.3917 1.95825H14.7667Z"
                                                fill="#294DB6"/>
                                        </svg>
                                        {{ __("Notes") }}</label>
                                </div>
                                <div class="col-1 add_comment_section">
                                    <img src="{{ auth()->user()}}"
                                         class="rounded-circle avatar-sm cursor-pointer mt-3">
                                </div>
                                <div class="col-11 bg-light  rounded-3 pb-2 mb-3 add_comment_section">
                                    <div class="row">
                                        @component('components.form.textarea',[
                                               'name' => 'comment',
                                               'id' => 'commentActionPlanEditModal',
                                               'styleFormGroup' => 'margin:0!important; '
                                           ])@endcomponent
                                    </div>
                                    <div class="row">
                                        <div class="col-12 d-flex justify-content-end mt-2">
                                            <button class="btn btn-soft-primary  btn-xs" type="button" onclick="storeComment_edit(this)">
                                                {{ __("Save") }}
                                                <span class="loadingComment d-none"><x-spinner-15px color="text-white"/></span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 comments_list"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row mb-3">
                                <div class="col">
                                    <div class="d-block">
                                            <span><i class="mdi mdi-sort-reverse-variant font-16"
                                                     style="transform: rotate(270deg); display: inline-grid;"></i></span>
                                        <span class=" font-16">{{ __("Priority") }}</span>
                                    </div>
                                    <div class="d-block">
                                        <div class="btn-group priority-dropdown w-100">
                                            <button type="button"
                                                    class="btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="true">
                                                <span>{{ __("low") }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col action-plan-status-dropdown-section">
                                    <div>
                                        <span><i class="mdi mdi-tag-multiple-outline font-16"></i></span>
                                        <span class=" font-16">{{ __("Status") }}</span>
                                    </div>
                                    <div class="row">
                                        <div class="btn-group status-dropdown w-100 ">
                                            <button type="button"
                                                    class="btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="true">
                                                <span>{{ __("In process") }}</span>
                                                <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu rounded-3" data-popper-placement="top-start"
                                                 style="">
                                                <a class="dropdown-item alert-success text-success  mb-1 rounded-3"
                                                   onclick="completeActionPlan_edit(this,'complete');"
                                                   data-text="complete"
                                                   href="javascript:void(0);">{{ __("complete") }}</a>
                                                <a class="dropdown-item alert-info text-info  mb-1 rounded-3"
                                                   onclick="completeActionPlan_edit(this,'process');"
                                                   data-text="process"
                                                   href="javascript:void(0);">{{ __('In process') }}</a>
                                                <a class="dropdown-item alert-danger text-danger  mb-1 rounded-3"
                                                   onclick="completeActionPlan_edit(this,'reject');"
                                                   data-text="process"
                                                   href="javascript:void(0);">{{ __('Reject Request') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-light card p-2 mb-2">
                                <h5 class="">{{ __("Job specifications") }}</h5>
                                <!-- createdAt -->
                                <div class="p-2">
                                    <div class="bg-white p-2 d-flex justify-content-between rounded-3">
                                        <div>
                                            <span><i class="mdi mdi-calendar-month"></i></span>
                                            <span class=" font-16">{{ __("Created At") }}</span>
                                        </div>
                                        <div>
                                            <span id="createdAt">---</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2">
                                    <div class="row">
                                        <div class="col-12">
                                            @component('components.form.select',[
                                                  'items' => \App\Constants\ActionPlanConstant::TYPES,
                                                  'name' => 'type',
                                                  'label' => 'Job type',
                                                  'id' => 'type_edit',
                                                  'required' => 'required',
                                                  'styleFormGroup'=> 'margin-bottom:0px!important;'
                                            ])@endcomponent
                                        </div>
                                    </div>
                                </div>
                                <!-- createdAt -->
                                <div class="p-2">
                                    <div class="bg-white p-2  rounded-3">
                                        <div>
                                            <span><i class="mdi mdi-calendar-month"></i></span>
                                            <span class=" font-16">{{ __("Deadline date") }}</span>
                                        </div>
                                        <div>
                                            <input type="date" name="deadline_date"
                                                   autocomplete="off" id="deadline_date"
                                                   class="form-control"
                                                   value=""
                                                   placeholder=""
                                                   required="required"/>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-2">
                                    <label class="btn btn-soft-primary btn-xs mx-0 py-2 mb-2 w-100"
                                           for="ActionPlanChooseFile_edit">
                                        <i class="mdi mdi-upload"></i>
                                        <span class="d-sm-inline-block d-none">آپلود فایل جدید</span>
                                        <input type="file" name="file" multiple onchange="ShowFilesPreview_edit(event)"
                                               id="ActionPlanChooseFile_edit"
                                               class="d-none ActionPlanChooseFile_edit">
                                    </label>
                                    <div id="fileAttachList_edit" class="bg-white mb-2 p-2  rounded-3 d-none"></div>
                                </div>
                            </div>
                            <div class="bg-light p-2 rounded-3">
                                <div class="d-block mb-1">
                                    <span><i class="fa fa-file-alt"></i></span>
                                    <span class=" font-16">فایل های پیوست</span>
                                </div>
                                <div class=" filesList"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col text-start action-plan-modal-msg">

                        </div>
                        <div class="col text-end justify-content-end">
                            <button type="button" onclick="updateActionPlan_edit();"
                                    class="btn btn-primary waves-effect btn-block">
                                {{ __("Save changes") }}
                                <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                                <span id="uploadPercent" class="text-white px-1"></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>

        let editActionPlaneModalV2Parent = $("#editActionPlaneModal-v2");
        let editActionPlaneModalV2Parent_CommentEditorInstance = new FroalaEditor('#commentActionPlanEditModal', {
            enter: FroalaEditor.ENTER_P,
            toolbarButtons: [
                ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "paragraphFormat", 'strikethrough', 'clearFormatting', 'html'],
                ['undo', 'redo']],
            placeholderText: null,
            direction: 'rtl',
            language: 'fa',
            fontFamily: {
                "IRANSans": 'IRANSans',
            },
            fontFamilySelection: true,
            key: '102030405060',
        });
        $('#editActionPlaneModal-v2').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            editActionPlaneModalV2Parent.find('#fileAttachList_edit').addClass('d-none').html('');
            editActionPlaneModalV2Parent.find('#ActionPlanChooseFile_edit').val('');
            if(editActionPlaneModalV2Parent_CommentEditorInstance != null)
                editActionPlaneModalV2Parent_CommentEditorInstance.html.set('');
            fetchActionPlanByID(id);
        });


        const fetchActionPlanByID = function (id) {
            editActionPlaneModalV2Parent.find('.loading').removeClass('d-none');
            axiosGet(`{{ url('/') }}/api/panel/v3/action-plans/${id}`, null, function (res) {
                let data = res?.data?.actionPlan;
                setData(data);
                editActionPlaneModalV2Parent.find('.loading').addClass('d-none');

            })
            function setData(data) {

                //generate status
                generateStatus(data);
                //completer
                generateCompleter(data)
                //Priority
                generatePriority(data.priority)

                //comments
                if(data?.permission?.comment){
                    editActionPlaneModalV2Parent.find('.add_comment_section').removeClass('d-none');
                }else{
                    editActionPlaneModalV2Parent.find('.add_comment_section').addClass('d-none');
                }

                editActionPlaneModalV2Parent.find('select#type_edit').val(data?.type).change();
                editActionPlaneModalV2Parent.find('#id').val(data?.id);
                editActionPlaneModalV2Parent.find('#apply_id').val(data?.apply?.id);
                editActionPlaneModalV2Parent.find('#creator_id').val(data?.creator?.id);
                editActionPlaneModalV2Parent.find('#client_id').val(data?.client?.id);
                editActionPlaneModalV2Parent.find('#createdAt').html(data?.show_created_at);
                editActionPlaneModalV2Parent.find('#description').html(data?.description);
                editActionPlaneModalV2Parent.find('#deadline_date').val(data?.show_deadline_date.replaceAll("/",'-'));
                editActionPlaneModalV2Parent.find('span.user-operator-list').html(generateAssigneeUsers(data?.users ?? []));
                editActionPlaneModalV2Parent.find('span.user-creator-list').html(generateCreatorUsers(data?.creator ?? []));
                editActionPlaneModalV2Parent.find('span.client_selected').html(generateClientSelected(data));
                editActionPlaneModalV2Parent.find('div.filesList').html(generateFiles(data?.files ?? []));
                editActionPlaneModalV2Parent.find('div.comments_list').html(generateComments(data.comments??[]));


                function generateComments(data){
                    if (data.length === 0) return `<span class="d-block m-auto text-center p-3 border-light border rounded-3">کامنتی یافت نشد!</span>`;
                    let row = ``;
                    data?.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        let DELETE_COMMENT_URL = `{{ url('/') }}/api/panel/v3/action-plans-comment/${data?.id}`;
                        return `<div class="row mb-3">
                                           <div class="col-1 d-grid align-content-start">
                                               <img src="${data?.user?.avatar_url}" class="rounded-circle avatar-sm cursor-pointer">
                                           </div>
                                           <div class="col-11 px-0">
                                               <div class="d-flex justify-content-between mb-1">
                                                   <span class="fw-bold">${data?.user?.full_name}</span>
                                                   <span>
                                                        ${data?.updated_at??'--'}

                                                        <span class="cursor-pointer d-none
                                                                     ${data?.can_delete ? '' : 'd-none'}" data-id="${data?.id}"
                                                            data-href="${DELETE_COMMENT_URL}"
                                                            onclick="deleteComment_edit(this)">
                                                            <i class="fa fa-trash-alt"></i>
                                                        </span>
                                                    </span>
                                               </div>
                                               <div class="w-100 p-2 d-block bg-light border-light rounded-3">
                                                   ${data?.content}
                                               </div>
                                           </div>
                                       </div>
<div class="col-md-11"></div>
</div>`
                    }
                }

                function generateClientSelected(data) {
                    let {apply, client} = data;
                    let ClientProfile = `{{ url('/') }}/applies/${apply?.id}?visa_id=${apply?.visa?.id}&user_id=${client?.id}&apply_id=${apply?.id}`
                    return `
                     <div class="d-inline-block bg-light p-1 client-list-item" id="selected_client_id_${client?.id}" style="border-radius: 15px">
                        <img src="${client?.avatar_url}"
                            class="rounded-circle avatar-sm">
                            <a href="${ClientProfile}" class="d-inline-block text-center" style="min-width: 70px;">
                            ${client?.full_name} / ${apply?.visa?.full_name}
                            <i class="fa fa-external-link-alt mx-1"></i>
                            </a>
                    </div>
`;
                }

                function generateCreatorUsers(data) {
                    return `<div class="d-inline-block user-operator-list-item"
                            data-user_id="${data?.id}" id="assignee_user_item_${data?.id}"><a href="javascript:void(0);" title="${data?.full_name}" onclick="$(this).remove();">
                            <img src="${data?.avatar_url}" class="rounded-circle avatar-sm cursor-pointer">
                       </a></div>`
                }

                function generateAssigneeUsers(data) {
                    if (data.length === 0) return '';
                    let row = ``;
                    data?.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        return `<div class="d-inline-block user-operator-list-item assignee-user-item"
                            data-user_id="${data?.id}" id="assignee_user_item_${data?.id}">

<a href="javascript:void(0);" title="${data?.full_name}" onclick="$(this).closest('.assignee-user-item').remove();">
                            <img src="${data?.avatar_url}" class="rounded-circle avatar-sm cursor-pointer">
                       </a></div>`
                    }
                }


                function generatePriority(priority) {
                    let btn = editActionPlaneModalV2Parent.find('div.priority-dropdown button');
                    let priorityText = "{{ __('not selected') }}";
                    if (priority === 'low') {
                        btn.attr('class', 'btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3');
                    }
                    if (priority === 'medium') {
                        btn.attr('class', 'btn btn-xs btn-soft-warning dropdown-toggle py-2 rounded-3');
                    }
                    if (priority === 'high') {
                        btn.attr('class', 'btn btn-xs btn-soft-danger dropdown-toggle py-2 rounded-3')
                    }
                    btn.find('span').html(priority);
                    // $(btn).dropdown('hide');
                    editActionPlaneModalV2Parent.find('input[name="priority"]').val(priority);
                }

                function generateStatus(data) {
                    (!data.permission.complete)
                        ? editActionPlaneModalV2Parent.find('div.status-dropdown button').prop('disabled', true)
                        : editActionPlaneModalV2Parent.find('div.status-dropdown button').prop('disabled', false)

                    let btn = editActionPlaneModalV2Parent.find('div.status-dropdown button');
                    let status = data.action_plan_status;
                    let statusText = "{{ __('not selected') }}";
                    let sts = 'complete';
                    editActionPlaneModalV2Parent.find('div.status-dropdown a').removeAttr('onclick');
                    editActionPlaneModalV2Parent.find('div.status-dropdown a.text-danger').attr('onclick', 'completeActionPlan_edit(this,"reject")');
                    if (data.rejecter != null) {
                        btn.attr('class', 'btn btn-xs btn-soft-danger dropdown-toggle py-2 rounded-3');
                        statusText = "{{ __("Rejected") }}"
                    } else if (data.completer != null) {
                        btn.attr('class', 'btn btn-xs btn-soft-success dropdown-toggle py-2 rounded-3');
                        statusText = "{{ __("complete") }}"
                        editActionPlaneModalV2Parent.find('div.status-dropdown a.text-info').attr('onclick', 'completeActionPlan_edit(this,"process")');
                    } else {
                        btn.attr('class', 'btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3');
                        statusText = "{{ __("In process") }}"
                        sts = 'process';
                        editActionPlaneModalV2Parent.find('div.status-dropdown a.text-success').attr('onclick', 'completeActionPlan_edit(this,"complete")');
                    }
                    btn.find('span').html(statusText);
                    $(btn).dropdown('hide');
                    editActionPlaneModalV2Parent.find('input[name="status"]').val(status);
                }

                function generateFiles(data) {
                    if (data?.length === 0) return `<span class="d-block text-center text-muted px-2 py-3">فایل آپلود نشده!</span>`;
                    let row = ``;
                    data?.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        let DELETE_URL = `{{ url('/') }}/api/panel/v3/action-plans-setting/destroy-file/${data?.id}`;

                        return `<div class="card mb-1 shadow-none border item">
                                <div class="p-2">
                                    <div class="row align-items-center">
                                        <div class="mb-1">
                                            <img src="${data?.user?.avatar_url}" alt="" class="img-fluid avatar-xs rounded-circle">
                                            <span class="font-12 text-muted fw-400">${data?.user?.full_name}</span>
                                        </div>
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <a href="${data?.show_url}" class="text-muted fw-bold file_attachments_text_style">
                                               <span>${data.name}</span>
                                            </a>
                                            <span class="d-block font-10 text-muted  text-start ">${data?.created_at} - ${data?.created_at_time}</span>
                                        </div>
                                        <div class="col">
                                            <!-- Button -->
<div class="d-flex justify-content-end">
  <a href="javascript:void(0);" onclick="openWindow('${data?.show_url}')" class="btn btn-link font-16 text-muted d-block px-1">
                                                <i class="dripicons-download"></i>
                                            </a>
  <a href="javascript:void(0);" onclick="deleteActionPlanFile_edit(this)"
data-href="${DELETE_URL}" data-id="${data?.id}"
class="btn btn-link font-16 text-muted d-block px-1">
                                                <i class="dripicons-trash"></i>
                                            </a>
</div>

                                            <span class="d-block text-end px-1">(${data?.size})</span>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                    }

                }

                function generateCompleter(data) {
                    if (data.show_completed_at) {
                        let msg = '{{ __("This section was done by") }} ';
                        msg += data.completer.full_name;
                        msg += ' {{ __("on") }} ';
                        msg += data.show_completed_at;
                        msg += $('html').attr('lang') == 'fa' ? " انجام شده است. " : "";
                        editActionPlaneModalV2Parent.find('.action-plan-modal-msg').html(msg)
                        editActionPlaneModalV2Parent.find('#action-plane-btn-complete').html('{{ __("Exit completion mode") }}')
                    } else {
                        editActionPlaneModalV2Parent.find('.action-plan-modal-msg').html('')
                        editActionPlaneModalV2Parent.find('#action-plane-btn-complete').html('{{ __("completed") }}')
                    }
                }


                reloadSelect2();
            }
        }

        const deleteActionPlanFile_edit = function (object) {
            let href = `{{ url('/') }}/api/panel/v3/action-plans/${object}`;
            $.confirm({
                title: 'Delete this item?', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('div.item').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }

        const findOperator_edit = debounce(function (object) {
            let search = $(object).val();
            if (search.length === 0) {
                return '';
            }

            editActionPlaneModalV2Parent.find('.assignee_user_list').html(loadingHtml())
            axiosGet(`{{ url('/') }}/api/panel/v3/users-operator-list`, {search: search}, function (res) {
                if (res.length === 0) {
                    editActionPlaneModalV2Parent.find('.assignee_user_list').html(emptyList());
                } else {
                    editActionPlaneModalV2Parent.find('.assignee_user_list').html(OperatorGenerate(res?.data ?? []))
                }
            });

            function OperatorGenerate(data) {
                if (data?.length === 0) return emptyList('{{ __("Empty") }}');
                let rows = "";
                data?.map((item) => rows += generateRow(item));
                return rows;

                function generateRow(value) {
                    return `<a href="javascript:void(0)" onclick="selectOperator_edit(this)"
                             data-user_id="${value?.id}"
                             data-full_name="${value?.full_name}"
                             data-avatar_url="${value?.avatar_url}"
                            class="dropdown-item notify-item border-bottom border-light">
                            <div class="d-flex align-items-start">
                                <img class="d-flex me-2 rounded-circle" src="${value?.avatar_url}" alt="Generic placeholder image" height="32" width="32">
                                <div class="w-100">
                                    <h5>${value?.full_name}</h5>
                                </div>
                            </div>
                </a>`;
                }
            }
        }, 1000);
        const selectOperator_edit = function (object) {
            let user_id = $(object).attr("data-user_id");
            let full_name = $(object).attr("data-full_name");
            let avatar_url = $(object).attr("data-avatar_url");
            let item = `<div class="d-inline-block user-operator-list-item assignee-user-item"
                            data-user_id="${user_id}" id="assignee_user_item_${user_id}"><a href="javascript:void(0);" title="${full_name}" onclick="$(this).closest('.assignee-user-item').remove();">
                            <img src="${avatar_url}" class="rounded-circle avatar-sm cursor-pointer">
                       </a></div>`;
            editActionPlaneModalV2Parent.find('.user-operator-list').append(item)
        }


        const ShowFilesPreview_edit = function (event) {
            let AttachedFiles = event.target.files;
            if (AttachedFiles.length === 0) return false;
            editActionPlaneModalV2Parent.find('#fileAttachList_edit').removeClass('d-none');
            let rows = '';
            for (i = 0; i < AttachedFiles.length; i++) {
                let item = AttachedFiles[i];
                let sizeInKb = item.size / 1024;
                if (sizeInKb > 1024) {
                    sizeInKb = `${(sizeInKb / 1024).toFixed(2)}mb`;
                } else {
                    sizeInKb = `${sizeInKb.toFixed(2)}kb`;
                }
                rows += `<span class="d-block mb-1" dir="rtl">${item.name}-(${sizeInKb})</span>`;

                {{--<a href="javascript:void(0);" onclick="deleteAttachedFile(this)" data-index="${i}" alt="{{ __("Delete") }}" data-name="${item.name}" class="badge rounded-circle border border-danger">x</a>--}}
            }
            editActionPlaneModalV2Parent.find('#fileAttachList_edit').html(rows);
        }

        const updateActionPlan_edit = function () {
            let formData = new FormData();
            let actionPlanID = editActionPlaneModalV2Parent.find("input#id").val();
            // Append your other data to the FormData object
            formData.append('_token', "{{csrf_token()}}");
            formData.append('_method', "PATCH");
            formData.append('id', actionPlanID);
            let usersOperators = editActionPlaneModalV2Parent.find('div.assignee-user-item');
            if (usersOperators.length > 0) {
                usersOperators.each((item, index) => {
                    formData.append("operatorsId[]", $(index).attr('data-user_id'));
                })
            }

            // Get the file input element
            const fileInput = document.getElementById('ActionPlanChooseFile_edit');
            // // Check if files are selected and append them to formData
            if (fileInput.files.length > 0) {
                for (let i = 0; i < fileInput.files.length; i++) {
                    formData.append('file[]', fileInput.files[i]); // 'file[]' to send multiple files
                }
                formData.append('file_number', fileInput.files.length);
            }
            editActionPlaneModalV2Parent.find('.loading').removeClass('d-none');
            axiosPost(`{{ url('/') }}/api/panel/v3/action-plans/${actionPlanID}`, formData, function (res) {
                editActionPlaneModalV2Parent.modal('hide');
            }, function (uploadProgressCallBack) {
                editActionPlaneModalV2Parent.find('.uploadPercent').removeClass('d-none');
                editActionPlaneModalV2Parent.find('.uploadPercent').html(uploadProgressCallBack + '%');
            }).then(function () {
                editActionPlaneModalV2Parent.find('.loading').addClass('d-none');
                editActionPlaneModalV2Parent.find('.uploadPercent').addClass('d-none');
            });
        };

        const completeActionPlan_edit = function (object, type = null) {
            let id = editActionPlaneModalV2Parent.find('input#id').val();
            let url = '/api/panel/v3/action-plans-setting/update-completed';
            let body = {
                id: id,
                type: type,
            };
            axiosPost(url, body, function (res) {
                editActionPlaneModalV2Parent.modal('hide');
            });
        }

        const storeComment_edit = function (object){
            let body={
                action_plan_id:  editActionPlaneModalV2Parent.find("input#id").val(),
                content:  editActionPlaneModalV2Parent.find("#commentActionPlanEditModal").val().toString(),
                _token: "{{ csrf_token() }}",
                _method: "POST",
            };
            openLoading(true,'loadingComment')
            let url = `{{ url('/') }}/api/panel/v3/action-plans-comment`;
            axiosPost(url,body,function (res){
                fetchActionPlanByID(editActionPlaneModalV2Parent.find("input#id").val());
                openLoading(false,'loadingComment');
                editActionPlaneModalV2Parent.find("#commentActionPlanEditModal").val('');
                if(editActionPlaneModalV2Parent_CommentEditorInstance != null)
                    editActionPlaneModalV2Parent_CommentEditorInstance.html.set('');
            });
        }

        const deleteComment_edit = function (object){
            let href = $(object).attr('data-href');
            $.confirm({
                title: '{{ __("Delete this item?") }}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender(href, 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('div.row').remove();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }
    </script>
@endpush
