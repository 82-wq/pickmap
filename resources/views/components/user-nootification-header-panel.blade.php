<li class="dropdown d-none d-lg-inline-block user-notification-topbar-dropdown notification-list ">
    <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light action-plan-topbar-a"
       href="#" role="button"
       data-bs-toggle="dropdown"
       aria-haspopup="false"
       aria-expanded="false">
        <i class="far fa-bell noti-icon" style="transform: rotateY(180deg);"></i>
        <span class="badge bg-danger rounded-circle action-plane-noti-icon-badge noti-icon-badge"
              style="padding: 5px 6px 2px"
              id="user_notification_counter">0</span>
    </a>
    <div class="dropdown-menu user-notification-topbar-dropdown-content rounded-3">
        <div id="UserNotificationSection" onclick="event.stopPropagation()" style="max-height: 350px;overflow-y: scroll"></div>
        <div class="row justify-content-end py-2 align-items-center">
            <div class="col-md-12 d-flex justify-content-end align-items-center gap-2 text-left">
                <a href="javascript:void(0)" onclick="userNotificationReadAll();" class="btn btn-soft-primary btn-xs">
                    خواندن همه
                    <i class="fas fa-envelope-open-text "></i>
                </a>
                <a href="{{ url('/user-notifications') }}" target="_blank" class="btn btn-soft-primary btn-xs">
                    تمام پیام های من
                    <i class="mdi mdi-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
</li>


@push('js')
    <style>
        .user-notification-topbar-dropdown-content {
            width: 350px;
            /*left: 290px !important;*/
        }
        #UserNotificationSection > div.user-notification-item{
            border-bottom: 1px solid #f1eeee;
        }
        #UserNotificationSection > div.user-notification-item:last-child{
            border-bottom: none;
        }
    </style>
    <script>
        let userNotificationShowLoadingFirstTime = true;
        $(document).ready(function () {
            FetchUserNotifications();
        });
        // setInterval(FetchUserNotifications, 180000)
        $('.user-notification-topbar-dropdown').on('show.bs.dropdown', async function (event) {
            FetchUserNotifications();
        });

        function userNotificationReadAll(){
            let URL = `{{url('/')}}/api/panel/v3/user-notifications?read-all=1`;
            ajaxSender(URL, 'get', 'get', '', function (res) {
                FetchUserNotifications();
            });

        }
        function FetchUserNotifications() {
            if(userNotificationShowLoadingFirstTime)
                $("#UserNotificationSection").html(loadingHtml());
            userNotificationShowLoadingFirstTime = false;
            let URL = `{{url('/')}}/api/panel/v3/user-notifications?topbar-counter=1`;
            ajaxSender(URL, 'get', 'get', '', function (res) {
                $("#UserNotificationSection").html(generateRows(res?.data?.data));
                $("#user_notification_counter").html(res?.data?.count);
                runAnimation('user_notification_counter', 'animate__heartBeat')
            });

            function generateRows(data) {
                if (data.length == 0) return emptyList('{{__("Empty")}}');
                let row = '';
                data?.map((item) => row += generateRow(item));
                return row;

                function generateRow(data){
                    return `<div class="user-notification-item p-1 ${data.is_read == 0 ? 'text-dark' : 'text-muted'}" id="user-notification-item-${data.id}">
                                    <div class="mb-1 d-flex justify-content-between align-items-center">
                                       <div class="d-flex justify-content-start gap-1 align-items-center">
                                         <a href="javascript:void(0)" title="تغییر وضعیت به خوانده شد" class="read-unread-icon" data-id="${data.id}" onclick="setReadUserNotification(this);">
                                                                                    ${
                                                                data.is_read == 1
                                                                    ? `<i class="fas fa-envelope-open-text text-muted"></i>`
                                                                    : `<i class="fas fa-envelope badge-soft-danger"></i>`
                                                            }

                                        </a>
                                        <a href="${data.link}" class="mb-0 font-10 link ${data.is_read == 0 ? 'text-dark' : 'text-muted'}">${data.short_title}</a>
                                       </div>
                                        <p style="font-size:8px" class="mb-0 " dir="ltr">${data.created_at_jalali} ${data.created_at_time_jalali}</p>
                                    </div>
                                    <p class="font-10 mb-0 ">${data.short_content}</p>
                                </div>`
                }
            }
        }

        function setReadUserNotification(object){
            let id = $(object).attr('data-id');
            let URL = `{{ url('/') }}/api/panel/v3/user-notifications/${id}?id=${id}`;
            ajaxSender(URL,'PATCH','post','',function (res){
                if(res?.data?.is_read == 1){
                    let TagItem = $(`#user-notification-item-${id}`);
                    TagItem.find(".read-unread-icon").html(`<i class="fas fa-envelope-open-text text-muted"></i>`)
                    TagItem.find(".link").removeClass('text-dark').addClass('text-muted')
                    TagItem.removeClass('text-dark').addClass('text-muted')
                }
            });
        }
    </script>
@endpush
