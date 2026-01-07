<li class="dropdown d-none d-lg-inline-block action-plane-topbar-dropdown notification-list ">

    <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light action-plan-topbar-a"
       data-bs-toggle="dropdown"
       href="#"
       role="button"
       aria-haspopup="false"
       aria-expanded="false">
        <i class="fab fa-trello noti-icon"></i>
        <span class="badge bg-danger rounded-circle action-plane-noti-icon-badge noti-icon-badge"
              style="padding: 5px 6px 2px"
              id="action_plane_counter">0</span>
        <span class="mx-1">{{__("My works")}}</span>
    </a>
    <div class="dropdown-menu topbar-dropdown-works dropdown-menu-end shadow-lg topbar-dropdown-action-plan-content"
         onclick="event.stopPropagation()">
        <div class="content p-lg-1">
            <div class="row g-0 my-work py-2 px-3 me-1 border-bottom border-light ">
                <div class="col-6 d-grid align-content-center">
                    <p class="m-0 fw-bold font-18">
                        {{ __("Notice of my works") }}

                    </p>
                </div>
                <div class="col-6 d-grid align-content-center justify-content-end">
                    <a href="/actionplans"
                       class="btn btn-primary">
                        {{ __("all my work") }}
                        <i class="mdi mdi-arrow-left"></i>
                    </a>
                </div>
            </div>
            <div class="row action-plane-topbar-dropdown-content"
                 onclick="event.stopPropagation()"
                 style="max-height: 400px;overflow-y: scroll;">

            </div>
        </div>

    </div>
</li>


@push('js')
    @include('panel.actionPlan.createActionPlaneModal')
    <script>
        let action_plane_counter = document.getElementById('action_plane_counter');
        $(document).ready(function () {
            getActionPlaneTopBar();
        })
        let parentActionPlaneTopbarDropdown = $(".action-plane-topbar-dropdown");
        let parentActionPlaneTopbarDropdownContent = $(".action-plane-topbar-dropdown").find(".action-plane-topbar-dropdown-content");
        $(parentActionPlaneTopbarDropdown).on('show.bs.dropdown', async function (event) {
            getActionPlaneTopBar()
        });

        function getActionPlaneTopBar() {
            parentActionPlaneTopbarDropdownContent.html(loadingHtml());
            //url to get action plane
            let url = '/api/panel/v1/action_plan_setting/get-toolbar-notifications';
            //send request
            ajaxSender(url, 'get', 'get', '', function (res) {
                let notifications = res.data.notifications;
                $(action_plane_counter).html(res.data.total)
                runAnimation('action_plane_counter', 'animate__heartBeat')
                parentActionPlaneTopbarDropdownContent.html(generateRows(notifications));
            });
            return true;

            function generateRows(data) {
                let row = '';
                if (data.length < 0) return emptyList('{{ __("Empty List") }}');
                $.each(data, function (key, value) {
                    row += `<div class="col-12 action-plane-notification-item" id="action-plane-notification-item-${value.id}">
                    <div class="row py-2 px-0 border-bottom border-light mx-2">
                        <div class="col-8 d-grid align-content-center">
                            <div class="mb-2 d-inline-grid align-content-center">
                                ${generateIcon(value.type)}

                                <span class="font-15 fw-bold me-2 ms-2">${value.message}</span>
                                <span class="font-11 px-2 bg-light rounded-3">
                                    ${value.show_created_at_date_ago}
                                </span>
                            </div>
                            <div class="m-0 text-muted font-13 ps-3 ms-2">
                                <span>${generateActionPlanUser(value)}</span>
                                ${generateActionPlanOperator(value)}
                                <span title="${value?.actionPlan?.description?.replace(/(<([^>]+)>)/gi, "")}" class="me-2">
                                    ${cropText(value?.actionPlan?.description?.replace(/(<([^>]+)>)/gi, ""),40)}
                                </span>
                                ${generateActionText(value.type)}
                            </div>
                        </div>
                        <div class="col d-grid align-content-center justify-content-end">
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-soft-primary me-2 px-4 " data-id="${value.id}"  onclick="ActionPlaneNotificationUnderstood(this);">
                                    {{ __("I realized") }}
                                </button>
                                <button class="btn btn-primary me-1 px-4" data-id="${value.action_plan_id}" data-open-dropdown="1" data-reload-topbar="0" data-bs-target="#createActionPlaneModal" data-bs-toggle="modal" >
                                                {{ __("view") }}
                                </button>
                </div>
            </div>
        </div>
    </div>`;
                })
                return row;

                function generateActionPlanUser(value){
                    let user = value.actionPlanUser;
                    let row = ''
                    if(user){
                        row = `<img src="${user.avatar_url}" class="rounded-circle avatar-xs" title="${user.full_name}" alt="${user.full_name}" data-bs-container="#tooltips-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="${user.full_name}">`;
                    }
                    return row;
                }
                function generateActionPlanOperator(value){
                    let user = value.operator;
                    let row = ''
                    if(user) {
                        row = `<span>{{ __("By") }} </span><img src="${user.avatar_url}" class="rounded-circle avatar-xs" alt="${user.full_name}" title="${user.full_name}" data-bs-container="#tooltips-container3" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="${user.full_name}"><span></span>`;
                    }
                    return row;
                }

                function generateActionText(type){
                    if (type == 'add_user') {
                        message = "{{__('added')}}";
                    } else if (type == 'remove_user') {
                        message = "{{__('deleted')}}";
                    } else if (type == 'incomplete') {
                        message = "{{__('incompleted')}}";
                    } else if (type == 'complete') {
                        message = "{{__('completed')}}";
                    } else if (type == 'comment') {
                        message = "{{__('commented')}}";
                    }else{
                        message = "";
                    }
                    return `<span class="fw-bold ">${message}</span>`;
                }
                function generateIcon(type) {
                    let icon = 'mdi mdi-bell'
                    let message = '';
                    let bgColor = 'bg-soft-info';
                    let textColor = 'text-info';
                    if (type == 'add_user') {
                        message = "{{__('New user added')}}";
                        icon = 'fas fa-user-plus';
                        bgColor = 'bg-soft-success';
                        textColor = 'text-success';
                    } else if (type == 'remove_user') {
                        message = "{{__('User deleted')}}";
                        icon = 'fas fa-user-times';
                        bgColor = 'bg-soft-danger';
                        textColor = 'text-danger';
                    } else if (type == 'incomplete') {
                        message = "{{__('The action plan started again')}}";
                        icon = 'far fa-clock';
                        bgColor = 'bg-soft-warning';
                        textColor = 'text-warning';
                    } else if (type == 'complete') {
                        message = "{{__('The action plan was completed')}}";
                        icon = 'fas fa-check-circle';
                        bgColor = 'bg-soft-success';
                        textColor = 'text-success';
                    } else if (type == 'comment') {
                        message = "{{__('New comment')}}";
                        icon = 'fas fa-comment-medical';
                        bgColor = 'bg-soft-primary';
                        textColor = 'text-primary';
                    }

                    let row = `
                    <span class="rounded d-inline-block text-center align-content-center ${bgColor}"
                          style="width: 30px;height: 30px;">
                        <i class="${icon} font-19 ${textColor}" style="margin-top: 5px;"></i>
                    </span>`;
                    return row;
                }

                function generateStatus(value) {
                    let row = '';
                    if (value == 'done') row += '<span class="badge badge-soft-success">{{ __("Done") }}</span>';
                    return row;
                }

                function generatePriority(value) {
                    let row = '';
                    if (value == 'low') row += '<span class="badge badge-soft-info">{{ __("Low") }}</span>';
                    if (value == 'medium') row += '<span class="badge badge-soft-primary">{{ __("Medium") }}</span>';
                    if (value == 'high') row += '<span class="badge badge-soft-danger">{{ __("High") }}</span>';
                    return row;
                }
            }
        }

        function ActionPlaneNotificationUnderstood(object) {
            let id = $(object).attr('data-id');
            let Url = '/api/panel/v1/action_plan_setting/update-notification';
            let data = new FormData;
            data.append('_token', '{{ csrf_token() }}');
            data.append("_method", "POST");
            data.append("id", id);
            $.ajax({
                url: Url,
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    getActionPlaneTopBar();
                    showLoading(false);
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
    </script>
@endpush
