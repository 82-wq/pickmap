<li class=" d-none d-lg-inline-block" id="user-notification-topbar-dropdown" x-data="UserNotificationsTopBarObject">
    <div class="dropdown">
        <a class="dropdown-toggle border rounded-pill px-0 background-item-topbar border-color-item-topbar-border position-relative text-white py-1 px-2 d-flex align-items-center gap-1 justify-content-center"
           style="width: 37px;height: 37px"
           href="javascript:void(0)" role="button"
           data-bs-toggle="dropdown"
           aria-haspopup="false"
           @click="fetchUserNotification"
           aria-expanded="false">
            <i class="far fa-bell noti-icon" style="transform: rotateY(180deg);"></i>
            <span class="badge bg-danger rounded-circle position-absolute p-1"
                  style="top: -10px;right: -7px;"
                  x-text="userNotificationCount">0</span>
        </a>
        <div class="dropdown-menu user-notification-topbar-dropdown-content dropdown-menu-end rounded-3" style="width: 350px">
            <div id="UserNotificationSection"
                 onclick="event.stopPropagation()"
                 style="max-height: 350px;overflow-y: scroll">
                <template x-if="is_fetching">
                        <span class="py-4 m-auto d-flex justify-content-center gap-2">
                                <x-spinner-15px/>
                                <span>درحال دریافت...</span>
                        </span>
                </template>
                <div x-show="!is_fetching">
                    <template x-for="value in list">
                        <div class="user-notification-item p-1"
                             x-bind:class="value?.is_read == 0 ? 'text-dark' : 'text-muted'"
                             :id="`user-notification-item-${value.id}`">
                            <div class="mb-1 d-flex justify-content-between align-items-center">
                                <div class="d-flex justify-content-start gap-1 align-items-center">
                                    <a href="javascript:void(0)"
                                       title="تغییر وضعیت به خوانده شد"
                                       class="read-unread-icon" :data-id="value.id"
                                       @click="setReadUserNotification(value?.id);">
                                        <template x-if="value?.is_read == 1">
                                            <i class="fas fa-envelope-open-text text-muted"></i>
                                        </template>
                                        <template x-if="value?.is_read == 0">
                                            <i class="fas fa-envelope badge-soft-danger"></i>
                                        </template>
                                    </a>
                                    <a :href="value?.link"
                                       class="mb-0 font-10 link"
                                       x-bind:class="value?.is_read == 0 ? 'text-dark' : 'text-muted'"
                                       x-text="value?.short_title"
                                    ></a>
                                </div>
                                <p style="font-size:8px"
                                   class="mb-0 "
                                   dir="ltr" x-text="value.created_at_jalali +' '+ value.created_at_time_jalali"></p>
                            </div>
                            <p class="font-10 mb-0 " x-text="value?.short_content"></p>
                        </div>
                    </template>
                </div>
            </div>
            <div class="row justify-content-end py-2 align-items-center">
                <div class="col-md-12 d-flex justify-content-end align-items-center gap-2 text-left">
                    <a href="javascript:void(0)" @click="userNotificationReadAll();" class="btn btn-soft-primary btn-xs">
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
    </div>
</li>


@push('js')
    <script>
        function UserNotificationsTopBarObject(){
            return {
                parent: $("#user-notification-topbar-dropdown"),
                list: [],
                userNotificationCount: 0,
                is_fetching: false,
                init(){
                    this.fetchUserNotification();
                },
                fetchUserNotification(){
                    let URL = `{{url('/')}}/api/panel/v3/user-notifications?topbar-counter=1`;
                    axiosGet(URL, null, function (res) {
                        this.list = res?.data?.data;
                        this.userNotificationCount = res?.data?.count;
                    }.bind(this));
                },
                userNotificationReadAll(){
                    let URL = `{{url('/')}}/api/panel/v3/user-notifications?read-all=1`;
                    axiosGet(URL, null, function (res) {
                        this.fetchUserNotification();
                    }.bind(this));
                },
                setReadUserNotification(id){
                    let URL = `{{ url('/') }}/api/panel/v3/user-notifications/${id}?id=${id}`;
                    axiosPost(URL,{id:id},function (res){
                        this.fetchUserNotification();
                    }.bind(this));
                }
            }
        }
    </script>
@endpush
