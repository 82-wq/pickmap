<div class="modal fade" id="createActionPlaneModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content" id="createActionPlaneModal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-between w-100">
                    <div>
                        <span class="fw-bold font-16 title">{{ __("Request from the operator") }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="showActionPlanModal-body">
                <form action="/api/panel/v1/action_plans"
                      data-method="PATCH"
                      method="POST"
                      class="formAjax"
                      id="createActionPlaneModal-Form"
                      data-close-modal-after="true"
                      data-modal-id="showActionPlanModal"
                      data-reload-function="true"
                      data-reload-function="500"
                      data-function-name="getActionPlaneTopBar"
                      data-flash="true">
                    @csrf
                    <input type="hidden" name="method" id="method" value="PATCH" required>
                    <input type="hidden" name="client_id" id="client_id" value="0" required>
                    <input type="hidden" name="avatar_url" id="avatar_url" value="0" required>
                    <input type="hidden" name="apply_id" id="apply_id" value="0" required>
                    <input type="hidden" name="visa_id" id="visa_id" value="0" required>
                    <input type="hidden" name="id" id="id" value="0" required>
                    <input type="hidden" name="priority" id="priority" value="0" required>
                    <input type="hidden" name="open-dropdown" id="open-dropdown" value="0">
                    <input type="hidden" name="reload-topbar" id="reload-topbar" value="1">
                    <input type="hidden" name="status" id="status" value="process">
                    <select hidden name="usersId" id="usersId"></select>

                    <div class="row">
                        <div class="col-12 col-md-8">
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
                                <div class="col operator-section">
                                    <div class="form-group ">
                                        <label for="Functor" title="Functor" class="mb-2">
                                            {{__('Assignee')}}
                                        </label>
                                        <div class="d-block">
                                            <span class="user-operator-list"> </span>

                                            <div
                                                class="dropdown d-inline-block bg-light text-blue mx-1 rounded-circle ">
                                                <a href="javascript:void(0);"
                                                   data-bs-toggle="dropdown"
                                                   aria-haspopup="true"
                                                   aria-expanded="false"
                                                   onclick="$('#createActionPlaneModal').find('#users_list').trigger('click');"
                                                   style="height: 40px;width: 40px;    padding: 10px 13px;"
                                                   class="dropdown-toggle position-relative d-inline-block">
                                                    <i class="mdi mdi-plus d-block"></i>
                                                </a>
                                                <div class="dropdown-menu  p-2 rounded-3" style="min-width: 450px;"
                                                     data-bs-popper-placement="bottom-end">
                                                    <div class="w-100 d-block px-1 py-3 position-relative">
                                                        <input type="text"
                                                               onclick="ActionPlaneSearchInUsers(this)"
                                                               oninput="ActionPlaneSearchInUsers(this);"
                                                               class="form-control rounded-3 "
                                                               style="    padding: 10px 42px!important;"
                                                               placeholder="{{ __("Search among oprators...") }}"
                                                               id="users_list" name="users_list">
                                                        <i class="fas fa-search"
                                                           style="position: absolute;left: 20px;top:40px;"></i>
                                                    </div>
                                                    <div class="users_list_box"
                                                         style="max-height: 185px;overflow-y: scroll;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 client-section">
                                    <div class="form-group ">
                                        <label for="Functor" title="Functor" class="mb-2">
                                            {{__('Client/Visa')}}
                                        </label>
                                        <div class="d-block">
                                            <span class="client-list"></span>
                                            <div
                                                class="dropdown d-inline-block bg-light text-blue mx-1 rounded-circle ActionPlaneSearchInClientBtn">
                                                <a href="javascript:void(0);"
                                                   data-bs-toggle="dropdown"
                                                   aria-haspopup="true"
                                                   aria-expanded="false"
                                                   onclick="$('#createActionPlaneModal').find('#client_list').trigger('click');"
                                                   style="height: 40px;width: 40px;    padding: 10px 13px;"
                                                   class="dropdown-toggle position-relative d-inline-block">
                                                    <i class="mdi mdi-plus d-block"></i>
                                                </a>
                                                <div class="dropdown-menu  p-2 rounded-3" style="min-width: 450px;"
                                                     data-bs-popper-placement="bottom-end">
                                                    <div class="w-100 d-block px-1 py-3 position-relative">
                                                        <input type="text"
                                                               onclick="ActionPlaneSearchInClient(this)"
                                                               oninput="ActionPlaneSearchInClient(this);"
                                                               class="form-control rounded-3 "
                                                               style="    padding: 10px 42px!important;"
                                                               placeholder="{{ __("Search among clients...") }}"
                                                               id="client_list" name="client_list">
                                                        <i class="fas fa-search"
                                                           style="position: absolute;left: 20px;top:40px;"></i>
                                                    </div>
                                                    <div class="client_list_box"
                                                         style="max-height: 185px;overflow-y: scroll;"></div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 col-md-12">
                                    @component('components.form.textarea',[
                                       'name' => 'description',
                                       'label' => 'Description of the desired task',
                                       'required' => 'required',
                                       'class' => 'text-editor',
                                       'rows' => '5'
                                   ])@endcomponent
                                </div>
                            </div>
                            <div class="moreOption d-none">
                                <ul class="nav nav-tabs nav-bordered" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a href="#activities-b1" data-bs-toggle="tab" aria-expanded="false"
                                           class="nav-link active d-flex" aria-selected="true" role="tab">
                                            <svg width="18" height="15" viewBox="0 0 18 15" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1.5 2.37492H7.33333C7.675 2.37492 7.95833 2.09159 7.95833 1.74992C7.95833 1.40825 7.675 1.12492 7.33333 1.12492H1.5C1.15833 1.12492 0.875 1.40825 0.875 1.74992C0.875 2.09159 1.15833 2.37492 1.5 2.37492ZM1.5 6.54159H7.33333C7.675 6.54159 7.95833 6.25825 7.95833 5.91659C7.95833 5.57492 7.675 5.29159 7.33333 5.29159H1.5C1.15833 5.29159 0.875 5.57492 0.875 5.91659C0.875 6.25825 1.15833 6.54159 1.5 6.54159ZM1.5 10.7083H16.5C16.8417 10.7083 17.125 10.4249 17.125 10.0833C17.125 9.74159 16.8417 9.45825 16.5 9.45825H1.5C1.15833 9.45825 0.875 9.74159 0.875 10.0833C0.875 10.4249 1.15833 10.7083 1.5 10.7083ZM1.5 14.8749H16.5C16.8417 14.8749 17.125 14.5916 17.125 14.2499C17.125 13.9083 16.8417 13.6249 16.5 13.6249H1.5C1.15833 13.6249 0.875 13.9083 0.875 14.2499C0.875 14.5916 1.15833 14.8749 1.5 14.8749ZM12.4 6.95825H14.7667C16.05 6.95825 16.7083 6.30825 16.7083 5.01659V2.64992C16.7083 1.36659 16.0583 0.708252 14.7667 0.708252H12.3917C11.1083 0.708252 10.45 1.35825 10.45 2.64992V5.02492C10.4583 6.30825 11.1083 6.95825 12.4 6.95825ZM14.7667 1.95825C15.3583 1.95825 15.4583 2.05825 15.4583 2.64992V5.02492C15.4583 5.61659 15.3583 5.71659 14.7667 5.71659H12.3917C11.8 5.71659 11.7 5.61659 11.7 5.02492V2.64992C11.7 2.05825 11.8 1.95825 12.3917 1.95825H14.7667Z"
                                                    fill="#294DB6"/>
                                            </svg>
                                            <span class="ms-1">
                                            {{ __("notes") }}
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-item d-none" role="presentation">
                                        <a href="#reports-b1" data-bs-toggle="tab" aria-expanded="true"
                                           class="nav-link d-flex" aria-selected="false" role="tab" tabindex="-1">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                 xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M10 18.9584C9.35 18.9584 8.71667 18.6251 8.28334 18.0417L7.44167 16.9167C7.26667 16.6834 7.03334 16.5501 6.78334 16.5334C6.53334 16.5251 6.28334 16.6334 6.08334 16.8417L5.60834 16.4167L6.06667 16.8417C4.86667 18.1251 3.94167 18.0251 3.5 17.8501C3.05 17.6751 2.29167 17.1001 2.29167 15.2501V5.86675C2.29167 2.16675 3.35834 1.04175 6.85 1.04175H13.15C16.6417 1.04175 17.7083 2.16675 17.7083 5.86675V15.2501C17.7083 17.0917 16.95 17.6667 16.5 17.8501C16.0583 18.0251 15.1417 18.1251 13.9333 16.8417C13.7333 16.6251 13.4833 16.5084 13.225 16.5334C12.975 16.5501 12.7333 16.6834 12.5583 16.9167L11.7167 18.0417C11.2833 18.6251 10.65 18.9584 10 18.9584ZM6.73334 15.2751H6.84167C7.45834 15.3084 8.04167 15.6334 8.43334 16.1584L9.275 17.2834C9.68334 17.8251 10.3083 17.8251 10.7167 17.2834L11.5583 16.1584C11.9583 15.6334 12.5333 15.3084 13.1583 15.2751C13.775 15.2417 14.3917 15.5001 14.8417 15.9834C15.475 16.6584 15.8833 16.7417 16.0333 16.6834C16.2333 16.6001 16.45 16.1167 16.45 15.2501V5.86675C16.45 2.85841 15.925 2.29175 13.1417 2.29175H6.85C4.06667 2.29175 3.54167 2.85841 3.54167 5.86675V15.2501C3.54167 16.1251 3.75834 16.6084 3.95834 16.6834C4.1 16.7417 4.51667 16.6584 5.15 15.9834C5.6 15.5251 6.15834 15.2751 6.73334 15.2751Z"
                                                    fill="#294DB6"/>
                                                <path
                                                    d="M13.525 9.79167H8.94167C8.6 9.79167 8.31667 9.50833 8.31667 9.16667C8.31667 8.825 8.6 8.54167 8.94167 8.54167H13.525C13.8667 8.54167 14.15 8.825 14.15 9.16667C14.15 9.50833 13.8667 9.79167 13.525 9.79167ZM13.525 6.45833H8.94167C8.6 6.45833 8.31667 6.175 8.31667 5.83333C8.31667 5.49167 8.6 5.20833 8.94167 5.20833H13.525C13.8667 5.20833 14.15 5.49167 14.15 5.83333C14.15 6.175 13.8667 6.45833 13.525 6.45833ZM6.48417 6.66667C6.02583 6.66667 5.65083 6.29167 5.65083 5.83333C5.65083 5.375 6.02583 5 6.48417 5C6.9425 5 7.3175 5.375 7.3175 5.83333C7.3175 6.29167 6.9425 6.66667 6.48417 6.66667ZM6.48417 10C6.02583 10 5.65083 9.625 5.65083 9.16667C5.65083 8.70833 6.02583 8.33333 6.48417 8.33333C6.9425 8.33333 7.3175 8.70833 7.3175 9.16667C7.3175 9.625 6.9425 10 6.48417 10Z"
                                                    fill="#294DB6"/>
                                            </svg>
                                            <span class="ms-1">
                                            {{ __("reports") }}
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="activities-b1" role="tabpanel">
                                        <div class="row mb-3 comment-box">
                                            <div class="col-1 d-grid align-content-start">
                                                <img src="{{ auth()->user() }}"
                                                     class="rounded-circle avatar-sm cursor-pointer">
                                            </div>
                                            <div class="col-11 ">
                                                <div class="form-group position-relative">
                                                   <textarea name="comment"
                                                             id="comment-inp"
                                                             dir="auto"
                                                             placeholder="{{ __("Write your opinion") }}"
                                                             class="form-control py-2 text-start text-editor"
                                                             style="padding-bottom: 2.5rem!important"
                                                             rows="4"></textarea>
                                                    <div class="comment-btn-box d-grid align-content-center">
                                                        <div class="text-end px-2">
                                                            <button type="button" onclick="ActionPlaneStoreComment()"
                                                                    class="btn btn-soft-primary btn-xs px-3">
                                                                {{ __("Save") }}
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="activities-list"></div>
                                    </div>
                                    <div class="tab-pane show d-none" id="reports-b1" role="tabpanel">
                                        <div class="reports-list"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="row mb-3">
                                <div class="col"></div>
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
                                                <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu rounded-3" data-popper-placement="top-start" style="">
                                                <a class="dropdown-item alert-info text-info mb-1 rounded-3"
                                                   onclick="ActionPlanChangePriority(this,'low');"
                                                   href="javascript:void(0);">low</a>
                                                <a class="dropdown-item alert-warning text-warning mb-1 rounded-3"
                                                   onclick="ActionPlanChangePriority(this,'medium');"
                                                   href="javascript:void(0);">medium</a>
                                                <a class="dropdown-item alert-danger text-danger mb-1 rounded-3"
                                                   onclick="ActionPlanChangePriority(this,'high');"
                                                   href="javascript:void(0);">high</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col action-plan-status-dropdown-section">
                                    <div>
                                        <span><i class="mdi mdi-tag-multiple-outline font-16"></i></span>
                                        <span class=" font-16">{{ __("Status") }}</span>
                                    </div>
                                    <div class="row">
                                        <div class="btn-group status-dropdown w-100 " >
                                            <button type="button"
                                                    class="btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="true">
                                                <span>{{ __("In process") }}</span>
                                                <i class="mdi mdi-chevron-down"></i>
                                            </button>
                                            <div class="dropdown-menu rounded-3" data-popper-placement="top-start" style="">
                                                <a class="dropdown-item alert-success text-success  mb-1 rounded-3"
                                                   onclick="ActionPlanModalComplete(this,'complete');"
                                                   data-text="complete"
                                                   href="javascript:void(0);">{{ __("complete") }}</a>
                                                <a class="dropdown-item alert-info text-info  mb-1 rounded-3"
                                                   onclick="ActionPlanModalComplete(this,'process');"
                                                   data-text="process"
                                                   href="javascript:void(0);">{{ __('In process') }}</a>
                                                <a class="dropdown-item alert-danger text-danger  mb-1 rounded-3"
                                                   onclick="ActionPlanModalComplete(this,'reject');"
                                                   data-text="process"
                                                   href="javascript:void(0);">{{ __('Reject Request') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-light card p-2">
                                <h5 class="">{{ __("Job specifications") }}</h5>

                                <!-- createdAt -->
                                <div class="p-2">
                                    <div class="bg-white p-2 d-flex justify-content-between rounded-3 mb-2">
                                        <div>
                                            <span><i class="mdi mdi-calendar-month"></i></span>
                                            <span class=" font-16">{{ __("Created At") }}</span>
                                        </div>
                                        <div>
                                            <span id="createdAt">{{ now()->format('Y-m-d') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-2">
                                    <div class="row">
                                        <div class="col-12">
                                            @component('components.form.input',[
                                                  'name' => 'file',
                                                  'type' => 'file',
                                                  'label' => 'Attach file',
                                                  'id' => 'action_plane_modal_file',
                                                  'styleFormGroup'=> 'margin-bottom:3px!important;'
                                            ])@endcomponent
                                        </div>
                                        <div class="col-12">
                                            @component('components.form.select',[
                                                  'items' => \App\Constants\ActionPlanConstant::TYPES,
                                                  'name' => 'type',
                                                  'label' => 'Job type',
                                                  'id' => 'action_plane_modal_type',
                                                  'required' => 'required',
                                                  'styleFormGroup'=> 'margin-bottom:0px!important;'
                                            ])@endcomponent
                                        </div>
                                    </div>
                                </div>
                                <!-- createdAt -->

                                <div class="p-2">
                                    <div class="bg-white p-2  rounded-3 mb-2">
                                        <div>
                                            <span><i class="mdi mdi-calendar-month"></i></span>
                                            <span class=" font-16">{{ __("Deadline date") }}</span>
                                        </div>
                                        <div>
                                            <input type="datetime-local" name="deadline_date"
                                                   autocomplete="off" id="deadline_date"
                                                   class="form-control"
                                                   value="{{ now()->format('Y-m-d') }}"
                                                   oninput="$(this).closest('.dropdown').find('a.dropdown-toggle').html($(this).val().replaceAll('T',' '));"
                                                   placeholder=""
                                                   required="required" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row" style="box-shadow: 0px -6px 5px #fbfbfb;height: 9px;background: #fff;">
                        <div class="col-md-12">

                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col text-start action-plan-modal-msg">

                        </div>
                        <div class="col text-end">
                            <button type="button" onclick="ActionPlanModalSave()"
                                    class="btn btn-primary waves-effect btn-block">
                                {{ __("Save changes") }}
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
        $(document).ready(function() {

            $('.form-group label.mb-1').append('<i class="text-success select-file-log"></i>')
            $('#action_plane_modal_file').on('change',function(){
                let countFile = document.getElementById("action_plane_modal_file").files.length;

                if (countFile > 0)
                {
                    $('.select-file-log').html('فایل انتخاب شد')
                }
                else
                {
                    $('.select-file-log').html('')
                }

            })

            $('#createActionPlaneModal').on('hide.bs.modal', function (event) {
                $('.select-file-log').html('');
                if ($("#createActionPlaneModal").find('input#reload-topbar').val() == '1') {
                    getActionPlaneTopBar();
                }
                if ($("#createActionPlaneModal").find('input#open-dropdown').val() == '1') {
                    // $(".topbar-dropdown-action-plan-content").addClass('show');
                    // $(".topbar-dropdown-action-plan-content").attr('data-popper-placement','bottom-start');
                    // $(".topbar-dropdown-action-plan-content").attr('style','position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate(0px, 72px);');
                    // $(".action-plane-topbar-dropdown").dropdown('toggle');
                    // event.stopPropagation();
                    // Toggle dropdown if not already visible:
                    // if ($('.action-plane-topbar-dropdown').find('.dropdown-menu').is(":hidden")){
                    //     $('.action-plane-topbar-dropdown').dropdown('toggle');
                    // }
                }
            });

            $('#createActionPlaneModal').on('show.bs.modal', function (event) {
                // console.log(11)
                // $("#createActionPlaneModal").find("form")[0].reset();
                document.getElementById('createActionPlaneModal-Form').reset();
                let id = $(event.relatedTarget).data('id');
                let inApplyPage = $(event.relatedTarget).data('in-apply-page') ?? 0;//create if id == 0
                let openDropdown = $(event.relatedTarget).data('open-dropdown') ?? 0;//create if id == 0
                let reloadTopbar = $(event.relatedTarget).data('reload-topbar') ?? 0;//create if id == 0

                if (id == 0) {
                    $("#createActionPlaneModal").find('.deadline-show-box-to-change').html('<i class="mdi mdi-plus-thick"></i> {{ now()->format('Y-m-d') }}');
                    $("#deadline_date").val('{{ now()->format('Y-m-d H:i:s') }}')
                    //priority reset to default
                    $("#createActionPlaneModal").find('div.priority-dropdown button').attr('class', 'btn btn-xs btn-soft-warning dropdown-toggle py-2 rounded-3');
                    $("#createActionPlaneModal").find('div.priority-dropdown button span').html("{{ __('medium') }}");
                    $("#createActionPlaneModal").find('input[name="priority"]').val('medium');
                    $("#createActionPlaneModal").find('input[name="id"]').val(0);
                    //tags
                    $("#createActionPlaneModal").find('select#tags').empty();
                    //client-list
                    $("#createActionPlaneModal").find('.client-list').empty();
                    //user-operator-list
                    $("#createActionPlaneModal").find('.user-operator-list').empty();
                    //moreOption
                    $("#createActionPlaneModal").find('.moreOption').addClass('d-none');
                    //title
                    $("#createActionPlaneModal").find('.title').html('{{ __("Job application registration") }}');
                    $("#createActionPlaneModal").find('.ActionPlaneSearchInClientBtn').removeClass('d-none');
                    $("#createActionPlaneModal").find('.action-plan-status-dropdown-section').addClass('d-none');
                    $("#createActionPlaneModal").find('.action-plan-modal-msg').html('')
                    $("#createActionPlaneModal").find('.creator-box').addClass('d-none')
                    if(inApplyPage == 1) setClientDefault()

                    reloadSelect2()
                } else {
                    //edit
                    $("#createActionPlaneModal").find('.creator-box').removeClass('d-none');
                    $("#createActionPlaneModal").find('.moreOption').removeClass('d-none');
                    $("#createActionPlaneModal").find('.title').html('{{ __("Job application follow-up") }}');
                    $("#createActionPlaneModal").find('.ActionPlaneSearchInClientBtn').addClass('d-none');
                    $("#createActionPlaneModal").find('.action-plan-status-dropdown-section').removeClass('d-none');
                    $("#createActionPlaneModal").find('input[name="open-dropdown"]').val(openDropdown);
                    $("#createActionPlaneModal").find('input[name="reload-topbar"]').val(reloadTopbar);
                    ActionPlaneGetById(id);

                    reloadSelect2()
                }

                $("#createActionPlaneModal").find('select#tags').select2({
                    tags: true,
                    tokenSeparators: [',']
                });


                function setClientDefault() {
                    let urlParams = new URLSearchParams(window.location.search);
                    let visa_id = urlParams.get('visa_id');
                    let apply_id = urlParams.get('apply_id');
                    let user_id = urlParams.get('user_id');
                    $("#createActionPlaneModal").find('.ActionPlaneSearchInClientBtn').addClass('d-none');
                    let avatar_url = $('.user-avatar-in-apply').attr('src');
                    let user_name = $('#topBarUserFullName').text();
                    $("#createActionPlaneModal").find('input[name="avatar_url"]').val(avatar_url);
                    $("#createActionPlaneModal").find('input[name="client_id"]').val(user_id);
                    $("#createActionPlaneModal").find('input[name="apply_id"]').val(apply_id);
                    $("#createActionPlaneModal").find('input[name="visa_id"]').val(visa_id);
                    let row = `<div class="d-inline-block bg-light p-1 client-list-item" id="client-list-item-` + user_id + `" style="border-radius: 15px">
                <img src="` + avatar_url + `" class="rounded-circle avatar-sm">
                    <span class="d-inline-block text-center pe-2" style="min-width: 70px;">` + user_name + `</span>
                </div>`;
                    $("#createActionPlaneModal").find('.client-list').html(row);
                    runAnimation('client-list-item-' + user_id, 'animate__rubberBand', 2000);
                }

            });

        });

        function reloadTopBarActionPlan(openDropdown = false){

        }

        function ActionPlanModalComplete(Cobject,type = null) {
            let parent = $("#createActionPlaneModal");
            let id = parent.find('input#id').val();
            let url = '/api/panel/v1/action_plan_setting/update-completed';
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", "POST");
            data.append("id", id);
            data.append("type", type);
            showLoading(true)
            $.ajax({
                url: url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    showLoading(false);
                    ActionPlaneGetById(id);
                    getActionPlaneTopBar();
                    $('#createActionPlaneModal').modal('hide');
                    if ($("#actionPlaneBody").length) {
                        getActionPlane();
                    }
                    flash(response.message, 'success');
                },
                error: function (data) {
                    showLoading(false);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function ActionPlaneStoreComment() {
            let parent = $("#createActionPlaneModal").find('#comment-inp');
            let value = parent.val();
            let actionPlaneId = parent.attr('data-action-plan-id');
            if (value == '')
                return flash('{{ __("Please write something") }}', 'error');

            let Url = '/api/panel/v1/action_plan_setting/update-comment';
            let data = new FormData;
            data.append("comment", value);
            data.append("action_plan_id", actionPlaneId);
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", "POST");
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    ActionPlaneGetById(actionPlaneId);
                    $(parent).val('');
                    showLoading(false)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    showLoading(false)
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        //find oprator user
        function ActionPlaneSearchInUsers(object = null) {
            let value = object ? $(object).val() : '';
            let url = '/api/panel/v1/user/operator-list?search=' + value;
            ajaxSender(url, 'get', 'get', '', function (res) {

                $("#createActionPlaneModal").find('.users_list_box').html(generateRows(res.data ?? res[0]));
            });

            function generateRows(data) {
                let row = '';
                if (data.lenght == 0) return emptyList("{{ __("List is empty") }}");
                data.map(item => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let row = '';
                    row += '<a href="javascript:void(0);" onclick="ActionPlaneSetUser(this);" class="d-block text-decoration-none p-2 border-bottom js-box-content-item" data-where="user" data-user-id="' + data.id + '" data-user-name="' + data.full_name + '" data-avatar-url="' + data.avatar_url + '" >';
                    row += '<div class="d-flex justify-content-between align-items-center">';
                    row += '<div style="width: 100%;display: flex;align-items: center;">';
                    row += '<img src="' + data.avatar_url + '" class="rounded-circle avatar-sm">';
                    row += '<span class="ms-2">' + data.full_name + '</span>';
                    row += '</div>';
                    row += '</div>';
                    row += '</a>';
                    return row;
                }
            }
        }

        //set new operator
        function ActionPlaneSetUser(object) {
            let user_id = $(object).attr('data-user-id');
            let user_name = $(object).attr('data-user-name');
            let apply_id = $(object).attr('data-apply-id');
            let visa_id = $(object).attr('data-visa-id');
            let visa_name = $(object).attr('data-visa-name');
            let avatar_url = $(object).attr('data-avatar-url');
            let client_list_val = user_name + ' => ' + visa_name;
            // $("#createActionPlaneModal").find('input[name="client_list"]').val(client_list_val);
            // $("#createActionPlaneModal").find('input[name="avatar_url"]').val(avatar_url);
            // $("#createActionPlaneModal").find('input[name="client_id"]').val(user_id);
            // $("#createActionPlaneModal").find('input[name="apply_id"]').val(apply_id);
            // $("#createActionPlaneModal").find('input[name="visa_id"]').val(visa_id);
            let tagId = 'user-list-item-' + user_id;
            let row = `<div class="d-inline-block user-operator-list-item" data-user-id="${user_id}"  id="` + tagId + `" ><a href="javascript:void(0);" title="` + user_name + `" onclick="ActionPlanDeleteUser(` + user_id + `);">
                            <img src="` + avatar_url + `" class="rounded-circle avatar-sm cursor-pointer">
                       </a></div>`;

            if ($("#createActionPlaneModal").find('#' + tagId)[0]) {
                runAnimation(tagId, 'animate__zoomOut', 1500);
                delayToRun(function () {
                    $("#createActionPlaneModal").find('#' + tagId)[0].remove();
                }, 250)
            } else {
                $("#createActionPlaneModal").find('.user-operator-list').append(row);
                runAnimation(tagId, 'animate__rubberBand', 1500);
            }
        }

        //delete user from action plan form
        function ActionPlanDeleteUser(id) {
            $.confirm({
                title: '{{ __("Are you sure to delete client?") }}',
                content: '',
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            runAnimation('user-list-item-' + id, 'animate__zoomOut', 1500);
                            delayToRun(function () {
                                $("#createActionPlaneModal").find('#user-list-item-' + id).remove();
                            }, 250)
                        }
                    },
                    cancel: {
                        title: '{{ __("Cancel") }}',
                        text: '{{ __("Cancel") }}',
                        action: function () {
                        },
                    }
                }
            });
        }

        //find client and visa
        function ActionPlaneSearchInClient(object = null) {
            let value = object ? $(object).val() : ' ';
            let url = '/search?text=' + value;
            ajaxSender(url, 'get', 'get', '', function (res) {
                $("#createActionPlaneModal").find('.client_list_box').html(generateRows(res));
            });

            function generateRows(data) {
                let row = '';
                if (data.lenght == 0) return emptyList("{{ __("List is empty") }}");
                data.map(item => row += generateRow(item));
                return row;

                function generateRow(data) {
                    let row = '';
                    row += '<a href="javascript:void(0);" onclick="ActionPlaneSetClient(this);" class="d-block text-decoration-none p-2 border-bottom js-box-content-item" data-where="user" data-user-id="' + data.user_id + '" data-user-name="' + data.user_name + '" data-avatar-url="' + data.avatar_url + '" data-visa-name="' + data.visa_name + '" data-apply-id="' + data.apply_id + '" data-visa-id="' + data.visa_id + '">';
                    row += '<div class="d-flex justify-content-between align-items-center">';
                    row += '<div style="width: 100%;display: flex;align-items: center;">';
                    row += '<img src="' + data.avatar_url + '" class="rounded-circle avatar-sm">';
                    row += '<span class="ms-2">' + data.user_name + '</span>';
                    row += '<span class="bg-light px-2 text-secondary font-12 rounded-3 ms-2">' + data.visa_name + '</span>';
                    row += '</div>';
                    row += '</div>';
                    row += '</a>';
                    return row;
                }
            }
        }

        //set client and visa
        function ActionPlaneSetClient(object) {
            let user_id = $(object).attr('data-user-id');
            let user_name = $(object).attr('data-user-name');
            let apply_id = $(object).attr('data-apply-id');
            let visa_id = $(object).attr('data-visa-id');
            let visa_name = $(object).attr('data-visa-name');
            let avatar_url = $(object).attr('data-avatar-url');
            let client_list_val = user_name + ' => ' + visa_name;
            // $("#createActionPlaneModal").find('input[name="client_list"]').val(client_list_val);
            $("#createActionPlaneModal").find('input[name="avatar_url"]').val(avatar_url);
            $("#createActionPlaneModal").find('input[name="client_id"]').val(user_id);
            $("#createActionPlaneModal").find('input[name="apply_id"]').val(apply_id);
            $("#createActionPlaneModal").find('input[name="visa_id"]').val(visa_id);
            let row = `<div class="d-inline-block bg-light p-1 client-list-item" id="client-list-item-` + user_id + `" style="border-radius: 15px">
                <img src="` + avatar_url + `" class="rounded-circle avatar-sm">
                    <span class="d-inline-block text-center" style="min-width: 70px;">` + user_name + ` / ` + visa_name + `</span>
                    <a href="javascript:void(0);" class="ms-1 px-1" title="delete" href="" onclick="ActionPlanDeleteClient(` + user_id + `);">
                        <i class="mdi mdi-window-close text-danger"></i>
                    </a>
            </div>`;
            $("#createActionPlaneModal").find('.client-list').html(row);
            runAnimation('client-list-item-' + user_id, 'animate__rubberBand', 2000);
        }

        //change & set priority
        function ActionPlanChangePriority(object, priority) {
            let btn = $(object).closest('.priority-dropdown').find('button');
            if (priority == 'low') {
                btn.attr('class', 'btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3');
            }
            if (priority == 'medium') {
                btn.attr('class', 'btn btn-xs btn-soft-warning dropdown-toggle py-2 rounded-3');
            }
            if (priority == 'high') {
                btn.attr('class', 'btn btn-xs btn-soft-danger dropdown-toggle py-2 rounded-3')
            }
            btn.find('span').html($(object).text());
            $(btn).dropdown('hide');
            $("#createActionPlaneModal").find('input[name="priority"]').val(priority);
        }

        //delete client from action plan form
        function ActionPlanDeleteClient(id) {
            $.confirm({
                title: '{{ __("Are you sure to delete client?") }}',
                content: '',
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            runAnimation('client-list-item-' + id, 'animate__zoomOut', 1500);
                            delayToRun(function () {
                                $("#createActionPlaneModal").find('#client-list-item-' + id).remove();
                            }, 250)
                            $("#createActionPlaneModal").find('input[name="avatar_url"]').val('');
                            $("#createActionPlaneModal").find('input[name="client_id"]').val(0);
                            $("#createActionPlaneModal").find('input[name="apply_id"]').val(0);
                            $("#createActionPlaneModal").find('input[name="visa_id"]').val(0);
                        }
                    },
                    cancel: {
                        title: '{{ __("Cancel") }}',
                        text: '{{ __("Cancel") }}',
                        action: function () {
                        },
                    }
                }
            });
        }

        //save Action plan
        function ActionPlanModalSave() {
            showLoading(true)
            let parent = $("#createActionPlaneModal");
            let data = new FormData;
            let Url = '';
            if ($(parent).find('#id').val() != 0) {
                Url = '/api/panel/v1/action_plans/' + $(parent).find('#id').val();
                data.append("_method", "PATCH");
            } else {
                Url = '/api/panel/v1/action_plans';
                data.append("_method", "POST");
            }
            let files = $(parent).find('#action_plane_modal_file')[0].files;
            if(files[0])
                data.append("file", files[0]);

            data.append('_token', '{{ csrf_token() }}');
            data.append("id", $(parent).find('#id').val());
            data.append("client_id", $(parent).find('#client_id').val());
            data.append("apply_id", $(parent).find('#apply_id').val());
            data.append("type", $(parent).find('#action_plane_modal_type').val());
            data.append("description", $(parent).find('#description').val());
            if ($(parent).find('#deadline_date').val())
                data.append("deadline_date", $(parent).find('#deadline_date').val());
            data.append("priority", $(parent).find('#priority').val());
            let usersOperators = $("#createActionPlaneModal").find('div.user-operator-list-item');
            if (usersOperators.length > 0) {
                usersOperators.each((item, index) => {
                    data.append("usersId[]", $(index).attr('data-user-id'));
                })
            }
            // console.log(OperatorsArr);
            // return null;
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    if ($("#actionPlaneBody").length) {
                        getActionPlane();
                    }
                    $('#createActionPlaneModal').modal('hide');
                    showLoading(false)
                    flash(response.message, 'success');
                },
                error: function (data) {
                    showLoading(false)
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }


        //get data by id - if id == 0 => create
        function ActionPlaneGetById(id = 0) {
            console.log(1)
            let parent = $("#createActionPlaneModal");
            let url = '{{ url('/') }}/api/panel/v1/action_plans/' + id;
            ajaxSender(url, 'get', 'get', '', function (response) {
                let data = response.data;
                // let dataArr = data.show_deadline_date.split(' ');
                // let time = dataArr[1]+':00';
                // let dateArr = dataArr[0].split('/')
                // let deadline = dateArr[2]+'-'+dateArr[1]+'-'+dateArr[0]+' '+time;
                //generate status
                generateStatus(data);
                //completer
                generateCompleter(data)
                //Priority
                generatePriority(data.priority)
                //client-list
                generateClientSelected(data.client, data.apply)
                //creator list
                generateUserCreatorList(data.creator)
                //user-operator-list
                generateUserOperatorList(data.users, data.creator)
                //activities
                generateActivities(data.users)
                //system notification
                //generateReports(response.notifications)
                $(parent).find('input#deadline_date').val(data.show_deadline_date);
                $(parent).find('.deadline-show-box-to-change').html(data.show_deadline_date);
                $(parent).find('#apply_id').val(data?.apply?.id);
                $(parent).find('#id').val(data.id ?? '0');
                $(parent).find('#visa_id').val(data?.apply?.visa_id);
                $(parent).find('#client_id').val(data.client.id);
                $(parent).find('#description').val(data.description);
                tinymce.get("description").execCommand('mceInsertContent', false, data.description);

                $(parent).find('#action_plane_modal_type').val(data.type).change();
                if(data.file != null){
                    $("#action_plane_modal_file").addClass('d-none');

                    $(parent).find('#action_plane_modal_file-alert-text').html(`<span class="mx-1 cursor-pointer btn btn-primary text-center uniqation-span" onclick="openWindow('${data.file_url}')"   >{{ __("Show File") }}</span>`);
                }
                else
                {
                    $("#action_plane_modal_file").removeClass('d-none');
                }

                $(parent).find('#comment-inp').attr('data-action-plan-id', data.id);
                $(parent).find('#createdAt').html(data.show_created_at);

                if (data.permission.comment) {
                    $(parent).find('.comment-box').removeClass('d-none');
                } else {
                    $(parent).find('.comment-box').addClass('d-none');
                }


            });

            function generateStatus(data){
                (!data.permission.complete)
                    ? $("#createActionPlaneModal").find('div.status-dropdown button').prop('disabled',true)
                    : $("#createActionPlaneModal").find('div.status-dropdown button').prop('disabled',false)

                let btn = $("#createActionPlaneModal").find('div.status-dropdown button');
                let status = data.action_plan_status;
                let statusText = "{{ __('not selected') }}";
                let sts = 'complete';
                $("#createActionPlaneModal").find('div.status-dropdown a').removeAttr('onclick');
                $("#createActionPlaneModal").find('div.status-dropdown a.text-danger').attr('onclick','ActionPlanModalComplete(this,"reject")');
                if (data.rejecter!=null) {
                    btn.attr('class', 'btn btn-xs btn-soft-danger dropdown-toggle py-2 rounded-3');
                    statusText = "{{ __("Rejected") }}"
                }else if(data.completer!=null){
                    btn.attr('class', 'btn btn-xs btn-soft-success dropdown-toggle py-2 rounded-3');
                    statusText = "{{ __("complete") }}"
                    $("#createActionPlaneModal").find('div.status-dropdown a.text-info').attr('onclick','ActionPlanModalComplete(this,"process")');
                }else{
                    btn.attr('class', 'btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3');
                    statusText = "{{ __("In process") }}"
                    sts = 'process';
                    $("#createActionPlaneModal").find('div.status-dropdown a.text-success').attr('onclick','ActionPlanModalComplete(this,"complete")');
                }
                btn.find('span').html(statusText);
                $(btn).dropdown('hide');
                $("#createActionPlaneModal").find('input[name="status"]').val(status);
            }

            function generateUserCreatorList(data) {
                let row = '';
                row += `<div class="d-inline-block position-relative user-operator-list-item"  id="user-list-item-` + data.id + `" data-user-id="${data.id}"><a href="javascript:void(0);" title="` + data.full_name + `">
                            <img src="` + data.avatar_url + `" class="rounded-circle avatar-sm cursor-pointer">
                       </a></div>`;

                parent.find('.user-creator-list').html(row);
            }

            function generateCompleter(data) {
                if (data.show_completed_at) {
                    let msg = '{{ __("This section was done by") }} ';
                    msg += data.completer.full_name;
                    msg += ' {{ __("on") }} ';
                    msg += data.show_completed_at;
                    msg += $('html').attr('lang') == 'fa' ? " انجام شده است. " : "";
                    parent.find('.action-plan-modal-msg').html(msg)
                    parent.find('#action-plane-btn-complete').html('{{ __("Exit completion mode") }}')
                } else {
                    parent.find('.action-plan-modal-msg').html('')
                    parent.find('#action-plane-btn-complete').html('{{ __("completed") }}')
                }
            }

            function generateReports(reports) {
                let row = '';
                if (reports.length > 0) {
                    reports.map((item) => row += generateRow(item));
                }
                parent.find('.reports-list').html(row);

                function generateRow(item) {
                    let row = '';
                    row += `<div class="row mb-3">
                                           <div class="col-1 d-grid align-content-start">
                                               <img src="/assets/images/logo-sm.png" class="rounded-circle avatar-sm cursor-pointer">
                                           </div>
                                           <div class="col-11">
                                               <div class="d-flex justify-content-between mb-1">
                                                   <span class="fw-bold">{{ __("System") }}</span>
                                                   <span>${item.show_created_at}</span>
                                               </div>
                                               <div class="w-100 p-2 d-block bg-light border-light rounded-3">
                                                   ${item.message}
                                               </div>
                                           </div>
                                       </div>`;
                    return row;
                }
            }

            function generateActivities(users) {
                let row = '';
                if (users.length > 0) {
                    $.each(users, function (k, v) {
                        if (v.pivot && v.pivot.comment != null) {
                            row += ` <div class="row mb-3">
                                           <div class="col-1 d-grid align-content-start">
                                               <img src="${v.avatar_url}" class="rounded-circle avatar-sm cursor-pointer">
                                           </div>
                                           <div class="col-11">
                                               <div class="d-flex justify-content-between mb-1">
                                                   <span class="fw-bold">${v.full_name}</span>
                                                   <span>` + (v.pivot ? (v.pivot.show_updated_at ?? v.pivot.show_created_at) : '--') + `</span>
                                               </div>
                                               <div class="w-100 p-2 d-block bg-light border-light rounded-3">
                                                   ${v.pivot.comment.replace('\n','<br/>') ?? 'محتوایی یافت نشد'}
                                               </div>
                                           </div>
                                       </div>`;
                        }
                    });
                }
                parent.find('.activities-list').html(row);
            }

            function generateUserOperatorList(users, creator) {
                let row = '';
                if (users.length > 0) {
                    $.each(users, function (k, v) {
                        if (v.id !== creator.id) {
                            let iconClass = null;
                            let spanIconClass = '';
                            if (v.notifications.length > 0 && v.notifications[0].is_read == 1) {
                                iconClass = 'mdi mdi-chat-processing';
                                spanIconClass = 'messageRead';
                            } else {
                                iconClass = 'mdi mdi-chat-remove'
                                spanIconClass = 'messageDontRead';
                            }
                            row += `<div class="d-inline-block position-relative user-operator-list-item"  id="user-list-item-` + v.id + `" data-user-id="${v.id}"><a href="javascript:void(0);" title="` + v.full_name + `" onclick="ActionPlanDeleteUser(` + v.id + `);">
                            <img src="` + v.avatar_url + `" class="rounded-circle avatar-sm cursor-pointer">
                             ` + (iconClass ? (`<span class="` + spanIconClass + `"><i class="` + iconClass + `"></i></span>`) : ``) + `
                       </a></div>`;
                        }
                    });
                }
                parent.find('.user-operator-list').html(row);
            }

            function generateClientSelected(client, apply) {
                let applyUrl = `/applies/${apply.id}?section=filenote&visa_id=${apply.visa_id}&apply_id=${apply.id}&user_id=${client.id}`;
                let row = `<div class="d-inline-block bg-light p-1" id="client-list-item-` + client.id + `" style="border-radius: 15px">
                <img src="` + client.avatar_url + `" class="rounded-circle avatar-sm">
                    <span class="d-inline-block text-center pe-2" style="min-width: 70px;">` + client.full_name + ` / ` + apply.visa + `</span><a href="${applyUrl}" target="_blank"><i class="fa fa-link"></i></a></div>`;
                parent.find('.client-list').html(row);
                //runAnimation('client-list-item-'+client.id,'animate__rubberBand',2000);
            }

            function generateTags(tags) {
                parent.find('select#tags').empty();
                if (tags.length > 0) {
                    $.each(tags, function (k, v) {
                        parent.find('select#tags').append('<option value="' + v + '" selected>' + v + '</option>')
                    });
                }
                parent.find('select#tags').change();
            }

            function generatePriority(priority) {
                let btn = parent.find('div.priority-dropdown button');
                let priorityText = "{{ __('not selected') }}";
                if (priority == 'low') {
                    btn.attr('class', 'btn btn-xs btn-soft-info dropdown-toggle py-2 rounded-3');
                }
                if (priority == 'medium') {
                    btn.attr('class', 'btn btn-xs btn-soft-warning dropdown-toggle py-2 rounded-3');
                }
                if (priority == 'high') {
                    btn.attr('class', 'btn btn-xs btn-soft-danger dropdown-toggle py-2 rounded-3')
                }
                btn.find('span').html(priority);
                $(btn).dropdown('hide');
                $("#createActionPlaneModal").find('input[name="priority"]').val(priority);
            }
        }
    </script>
@endpush
