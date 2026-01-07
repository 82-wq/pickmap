<li class="align-items-center d-none d-lg-flex" id="action-plane-topbar-dropdown"
    x-data="actionPlanTopBarObject">
    <div class="position-relative">
        <a class="dropdown-toggle border rounded-pill px-0 background-item-topbar border-color-item-topbar-border position-relative text-white py-1 px-2 d-flex align-items-center gap-1"
           href="#"
           role="button"
           @click="fetchData();is_open=!is_open">
            <span class="badge bg-danger rounded-circle position-absolute p-1 "
                  style="top: -10px;right: -7px;" x-text="counter">0</span>
            <i class="fab fa-trello noti-icon"></i>
            <span class="mx-1">{{__("My works")}}</span>
        </a>
        <div
            class="bg-white position-absolute top-3 topbar-dropdown-works dropdown-menu-end shadow-lg topbar-dropdown-action-plan-content rounded-3"
            x-bind:class="is_open ? 'block' : 'd-none' " x-clock>
            <div class="content p-lg-1">
                <div class="row g-0 my-work py-2 px-3 me-1 border-bottom border-light ">
                    <div class="col-6 d-grid align-content-center">
                        <p class="m-0 fw-bold font-18">
                            {{ __("Notice of my works") }}

                        </p>
                    </div>
                    <div class="col-6 d-grid align-content-center justify-content-end">
                        <a href="{{ url('/actionplans?action_status=process') }}"
                           class="btn btn-primary">
                            {{ __("all my work") }}
                            <i class="mdi mdi-arrow-left"></i>
                        </a>
                    </div>
                </div>
                <div class="row action-plane-topbar-dropdown-content"
                     onclick="event.stopPropagation()"
                     style="max-height: 400px;overflow-y: scroll;">
                    <template x-if="is_fetching">
                        <span class="py-4 m-auto d-flex justify-content-center gap-2">
                                <x-spinner-15px/>
                                <span>درحال دریافت...</span>
                        </span>
                    </template>
                    <div x-show="!is_fetching">
                        <template x-if="list.length == 0">
                            <div class="d-block w-100 p-2 alert alert-light text-center">
                                چیزی یافت نشد
                            </div>
                        </template>
                        <template x-for="value in list">

                            <div class="col-12 action-plane-notification-item"
                                 :id="'action-plane-notification-item-'+value?.id">
                                <div class="row py-2 px-0 border-bottom border-light mx-2">
                                    <div class="col-8 d-grid align-content-center">
                                        <div class="mb-2 d-inline-grid align-content-center">
                                            <template x-if="value?.type == 'add_user'">
                                                <span
                                                    class="rounded d-inline-block text-center align-content-center bg-soft-success"
                                                    style="width: 30px;height: 30px;">
                                                        <i class="fas fa-user-plus font-19 text-success"
                                                           style="margin-top: 5px;"></i>
                                                </span>
                                            </template>
                                            <template x-if="value?.type == 'remove_user'">
                                                <span
                                                    class="rounded d-inline-block text-center align-content-center bg-soft-danger"
                                                    style="width: 30px;height: 30px;">
                                                            <i class="fas fa-user-times font-19 text-danger"
                                                               style="margin-top: 5px;"></i>
                                                </span>
                                            </template>
                                            <template x-if="value?.type == 'incomplete'">
                                                 <span
                                                     class="rounded d-inline-block text-center align-content-center bg-soft-warning"
                                                     style="width: 30px;height: 30px;">
                                                        <i class="far fa-clock font-19 text-warning"
                                                           style="margin-top: 5px;"></i>
                                                 </span>
                                            </template>
                                            <template x-if="value?.type == 'complete'">
 <span class="rounded d-inline-block text-center align-content-center bg-soft-success"
       style="width: 30px;height: 30px;">
                                            <i class="fas fa-check-circle font-19 text-success"
                                               style="margin-top: 5px;"></i>
                                        </span>
                                            </template>
                                            <template x-if="value?.type == 'new_action_plan'">
 <span class="rounded d-inline-block text-center align-content-center bg-soft-success"
       style="width: 30px;height: 30px;">
                                            <i class="fas fa-plus font-19 text-success"
                                               style="margin-top: 5px;"></i>
                                        </span>
                                            </template>
                                            <template x-if="value?.type == 'assign_new_file'">
 <span class="rounded d-inline-block text-center align-content-center bg-soft-success"
       style="width: 30px;height: 30px;">
                                            <i class="fas fa-user-plus font-19 text-success"
                                               style="margin-top: 5px;"></i>
                                        </span>
                                            </template>
                                            <template x-if="value?.type == 'comment'">
                                                    <span class="rounded d-inline-block text-center align-content-center bg-soft-primary"
                                                              style="width: 30px;height: 30px;">
                                                                                        <i class="fas fa-comment-medical font-19 text-primary"
                                                                                           style="margin-top: 5px;"></i>
                                                </span>
                                            </template>

                                            <span class="font-15 fw-bold me-2 ms-2"
                                                  x-text="value?.message"></span>
                                            <span class="font-11 px-2 bg-light rounded-3"
                                                  x-text="value?.show_created_at_date_ago"></span>
                                        </div>
                                        <div class="m-0 text-muted font-13 ps-3 ms-2">
                                            <img :src="value?.operator?.avatar_url" class="rounded-circle avatar-xs"
                                                 :title="value?.operator?.full_name" :alt="value?.operator?.full_name"
                                                 data-bs-container="#tooltips-container3" data-bs-toggle="tooltip"
                                                 data-bs-placement="bottom" :aria-label="value?.operator?.full_name">

                                            <span> برای </span>
                                            <img :src="value?.actionPlanUser?.avatar_url"
                                                 class="rounded-circle avatar-xs"
                                                 :title="value?.actionPlanUser?.full_name"
                                                 :alt="value?.actionPlanUser?.full_name"
                                                 data-bs-container="#tooltips-container3" data-bs-toggle="tooltip"
                                                 data-bs-placement="bottom"
                                                 :aria-label="value?.actionPlanUser?.full_name">

                                            <span
                                                :title="value?.actionPlan?.short_description?.replace(/(<([^>]+)>)/gi, '')"
                                                class="me-2">
                                                    <span
                                                        x-text="cropText(value?.actionPlan?.short_description?.replace(/(<([^>]+)>)/gi, ''), 40)"></span>
                                                </span>
                                        </div>
                                    </div>
                                    <div class="col d-grid align-content-center justify-content-end">
                                        <div class="d-flex justify-content-end">
                                            <button class="btn btn-soft-primary me-2 px-4 " :data-id="value?.id"
                                                    @click="ActionPlaneNotificationUnderstood(value?.id);">
                                                <span :class="'d-none laodingActionPlanUnderstood-'+value?.id">
                                                    <x-spinner-15px/>
                                                </span>
                                                متوجه شدم
                                            </button>
                                            <button class="btn btn-primary me-1 px-4" :data-id="value?.action_plan_id"
                                                    data-bs-target="#editActionPlanTopbarModal" data-bs-toggle="modal"
                                            >
                                                نمایش
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</li>


@push('js')
    @include('panel.actionPlan.editActionPlanTopbarModal')
    <script>
        function actionPlanTopBarObject() {
            return {
                parent: $("#action-plane-topbar-dropdown"),
                // modalParent: $("#editActionPlanTopbarModal"),
                // modal_open: false,
                is_open: false,
                list: [],
                counter: 0,
                is_fetching: false,
                init() {
                    this.fetchData();
                },
                fetchData() {
                    this.is_fetching = true;
                    let url = `{{ url('/') }}/api/panel/v3/action-plans-setting/get-toolbar-notifications`;
                    axiosGet(url, null, function (res) {
                        this.list = res?.data?.notifications;
                        this.counter = res?.data?.total;
                    }.bind(this)).then(() => {
                        this.is_fetching = false;
                    });
                },

                ActionPlaneNotificationUnderstood(id) {
                    let url = `/api/panel/v1/action_plan_setting/update-notification`;
                    let body = {
                        _token: '{{ csrf_token() }}',
                        _method: "POST",
                        id: id,
                    };
                    this.parent.find(".laodingActionPlanUnderstood-" + id).removeClass('d-none');
                    axiosPost(url, body, function (res) {
                        // this.fetchData();
                        this.parent.find(".laodingActionPlanUnderstood-" + id).addClass('d-none');
                        this.parent.find("#action-plane-notification-item-" + id).remove();
                    }.bind(this), function (percent) {
                    });
                },
            }
        }
    </script>
@endpush
