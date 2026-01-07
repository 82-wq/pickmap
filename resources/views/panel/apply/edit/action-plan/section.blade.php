@can('action_plan.index')
    <div class="card"   id="actionPlaneBody" x-data="actionPlanObject">
        <div class="card-body">
            <div class="row">
                <div class="col-12 card">
                    @include('panel.apply.edit.action-plan.filter')

                    <x-check-list-is-empty/>
                    <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                        <table class="table table-striped table-hover table-responsive overflow-x-scroll">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr class="">
                                <th scope="col" class="px-2 py-2">{{ __("توضیحات") }}</th>
                                <th scope="col" class="px-2 py-2">{{ __("کلاینت/ویزا") }}</th>
                                <th scope="col" class="px-2 py-2">{{ __("ایجاد‌کننده") }}</th>
                                <th scope="col" class="px-2 py-2">{{ __("انجام دهنده") }}</th>
                                <th scope="col" class="px-2 py-2 text-center">{{ __("جزئیات بیشتر") }}</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <template x-for="item in list" :key="item.id">
                                <tr class="odd:bg-gray-50 odd:dark:bg-gray-900 even:bg-white even:dark:bg-gray-800 border-b dark:border-gray-700 px-6 "
                                    :id="`row-${item.id}`">
                                    <td class="py-2 px-2">
                                        <div class="flex items-center gap-2">
                                            <span x-text="item.short_description"></span>
                                        </div>
                                    </td>
                                    <td class="py-2 px-2">
                                        <div class="flex items-center gap-2">
                                            <a :href="`{{ url('/applies') }}/${item?.apply?.id}?visa_id=${item?.apply?.visa_id}&user_id=${item?.apply?.user_id}&apply_id=${item?.apply?.id}`"
                                               target="_blank" x-text="item?.client?.full_name"></a>
                                            /
                                            <span x-text="item?.apply?.visa?.full_name"></span>
                                        </div>
                                    </td>
                                    <td class="py-2 px-2">
                                        <div class="flex items-center gap-2">
                                            <img :src="item?.creator?.avatar_url" class="rounded-circle avatar-sm"
                                                 :alt="item?.creator?.full_name"
                                                 data-bs-container="#tooltips-container3"
                                                 data-bs-toggle="tooltip"
                                                 data-bs-placement="bottom" :aria-label="item?.creator?.full_name">
                                        </div>
                                    </td>
                                    <td class="py-2 px-2">
                                        <div class="avatar-group">
                                            <template x-if="item?.users.length > 0">
                                                <template x-for="user in item?.users">
                                                    <a href="javascript: void(0);" class="avatar-group-item">
                                                        <img :src="user?.avatar_url" class="rounded-circle avatar-sm"
                                                             :title="user?.full_name"
                                                             data-bs-container="#tooltips-container3"
                                                             data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                             :aria-label="user?.full_name"></a>
                                                </template>
                                            </template>

                                        </div>
                                    </td>
                                    <td class="py-2 px-2">
                                        <div class="flex items-center">
                                            <p class="mb-1 text-center">تاریخ سررسید:</p>
                                            <p class="mb-0 text-center ltr font-12"
                                               x-text="item?.show_deadline_date"></p>
                                            <hr class="my-1">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <template x-if="item?.priority == 'high'">
                                                        <span class="badge bg-danger pulseBunceDanger"
                                                              x-text="item?.priority"></span>
                                                    </template>
                                                    <template x-if="item?.priority == 'medium'">
                                                        <span class="badge bg-warning"
                                                              x-text="item?.priority"></span>
                                                    </template>
                                                    <template x-if="item?.priority == 'low'">
                                                         <span class="badge bg-info"
                                                               x-text="item?.priority"></span>
                                                    </template>
                                                </div>
                                                <div>
                                                    <template
                                                        x-if="item?.action_plan_status == '{{ \App\Constants\ActionPlanConstant::Status_Process }}'">
                                                            <span
                                                                class="badge badge-soft-warning">{{ __("process") }}</span>
                                                    </template>
                                                    <template
                                                        x-if="item?.action_plan_status == '{{ \App\Constants\ActionPlanConstant::Status_Reject }}'">
                                                        <span
                                                            class="badge badge-soft-danger">{{ __("Reject Request") }}</span>
                                                    </template>
                                                    <template
                                                        x-if="item?.action_plan_status == '{{ \App\Constants\ActionPlanConstant::Status_Finished_Deadline_Passed }}'">
                                                        <span
                                                            class="badge badge-soft-success">{{ __("finished_deadline_passed") }}</span>
                                                    </template>
                                                    <template
                                                        x-if="item?.action_plan_status == '{{ \App\Constants\ActionPlanConstant::Status_Complete }}'">
                                                            <span
                                                                class="badge badge-soft-success">{{ __("complete") }}</span>
                                                    </template>
                                                    <template
                                                        x-if="item?.action_plan_status == '{{ \App\Constants\ActionPlanConstant::Status_Not_Finished_Deadline_Passed }}'">
                                                        <span
                                                            class="badge badge-soft-danger">{{ __("not finished & deadline passed") }}</span>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2 px-2">
                                        <div class="d-flex justify-content-end gap-1">
                                           <template x-if="item?.permission?.can_delete">
                                               <button type="button"
                                                       class="btn btn-soft-danger me-2"
                                                       data-href="/api/"
                                                       :data-href="`/panel/users/${item.id}`"
                                                       :data-id="item?.id" @click="deleteItem(item.id)">
                                                   <i class="fe-trash-2"></i>
                                               </button>
                                           </template>
                                            <button type="button" :data-id="item?.id"
                                                    data-open-dropdown="0" data-reload-topbar="1"
                                                    data-bs-target="#editActionPlaneModal-v2"
                                                    data-bs-toggle="modal"
                                                    class="btn btn-soft-primary">پیگیری<i class="fe-arrow-left"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>

                    <x-paginationV1/>
                </div>
            </div>
        </div>

            @include('panel.apply.edit.action-plan.createActionPlaneModal-v2')
            @include('panel.apply.edit.action-plan.editActionPlaneModal-v2')
    </div>


    @push('js')
        <script>

            function actionPlanObject() {
                return {
                    parent: $("#actionPlaneBody"),
                    parameters: {
                        limit: getUrlParameter('limit', 5),
                        page: getUrlParameter('page', 1),
                        client_id: getUrlParameter('user_id'),
                        apply_id: getUrlParameter('apply_id'),
                        type: getUrlParameter('type'),
                        priority: getUrlParameter('priority'),
                        action_status: getUrlParameter('action_status'),
                        creator_id: getUrlParameter('creator_id'),
                        assignee_id: getUrlParameter('assignee_id'),
                        search: getUrlParameter('search'),
                        pagination: 1,
                        apply_action_plan: 1,
                    },
                    meta: {
                        current_page: 1,
                        per_page: 0,
                        to: 0,
                        total: 1,
                        last_page: 1,
                        links: []
                    },
                    list: [],
                    is_fetchData: true,
                    init() {
                        this.fetchData();
                        $('.urlAddParameterFilterActionPlan').change(function (e) {
                            urlAddParameter($(e.target).attr('name'), $(e.target).val());
                            if ($(e.target).attr('name') === 'client_id')
                                this.parameters.client_id = $(e.target).val();
                            if ($(e.target).attr('name') === 'creator_id')
                                this.parameters.creator_id = $(e.target).val();
                            if ($(e.target).attr('name') === 'assignee_id')
                                this.parameters.assignee_id = $(e.target).val();
                            if ($(e.target).attr('name') === 'type')
                                this.parameters.type = $(e.target).val();
                            if ($(e.target).attr('name') === 'priority')
                                this.parameters.priority = $(e.target).val();
                            if ($(e.target).attr('name') === 'action_status')
                                this.parameters.action_status = $(e.target).val();
                            this.parameters.page = 1;
                            this.fetchData();
                        }.bind(this));
                    },
                    fetchData() {
                        this.is_fetchData = true;
                        axiosGet(`{{ url('/') }}/api/panel/v3/action-plans`, this.parameters, function (res) {
                            this.list = res?.data;
                            this.meta = res?.meta;
                        }.bind(this)).then(() => this.is_fetchData = false);
                    },
                    setSearch(search) {
                        this.parameters.search = search;
                        urlAddParameter('search', search)
                        this.fetchData(); // Call the actual search function after 300ms
                    },
                    nextPage() {
                        if (this.parameters.page < this.meta.last_page) {
                            this.parameters.page = this.parameters.page + 1;
                            urlAddParameter('page', this.parameters.page)
                            this.fetchData();
                        }
                    },
                    prevPage() {
                        if (this.parameters.page > 1) {
                            this.parameters.page = this.parameters.page - 1;
                            urlAddParameter('page', this.parameters.page)
                            this.fetchData();
                        }
                    },
                    changePage(page) {
                        if (checkIsPrevious(page)) {
                            this.prevPage()
                            return false;
                        }
                        if (checkIsNext(page)) {
                            this.nextPage()
                            return false;
                        }
                        if (page !== '...')
                            this.parameters.page = parseInt(page);
                        this.fetchData();
                    },
                    changeLimit(limit) {
                        this.parameters.limit = limit;
                        urlAddParameter('limit', limit)
                        this.fetchData();
                    },
                    generatePagination() {
                        const links = this.meta.links;
                        let pages = [];
                        if (links) {
                            links.map((link) => {
                                pages.push(link.label);
                            })
                        }
                        return pages;
                    },
                    deleteItem(object) {
                        let href = `{{ url('/') }}/api/panel/v3/action-plans/${object}`;
                        $.confirm({
                            title: '{{ __("Delete this item?") }}', content: '', buttons: {
                                confirm: {
                                    btnClass: 'btn-danger', action: function () {
                                        ajaxSender(href, 'post', 'delete', null, function (response) {
                                            document.getElementById(`row-${object}`).remove();
                                        });
                                    }
                                }, cancel: function () {
                                },
                            }
                        });
                    },
                };
            }
        </script>
    @endpush

@endcan
