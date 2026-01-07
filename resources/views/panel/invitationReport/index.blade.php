@extends(panelBladeType(), ["page_title"=> __('Report by invitation')])


@section('content')
    <div class="container-fluid" id="invitationReportParent" x-data="invitationReportObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Report by invitation'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body pb-0">
                        <div class="d-flex justify-content-end gap-2 align-items-center">
                            @can('exportExcel')
                                <button onclick="downloadExcel();" class="btn btn-soft-success">
                                    <i class="fa fa-download"></i>
                                    Excel
                                    <span class="d-none excelDownload_Loading">
                                    <x-spinner-15px/>
                                </span>
                                </button>
                            @endcan
                            <a href="{{ route('invitations-report.index') }}"
                               class="btn btn-outline-danger">
                                {{ __("Del filter") }}
                            </a>
                        </div>
                        @include('panel.invitationReport.filter')
                    </div>
                    <div class="card-body">
                        <x-check-list-is-empty/>
                        <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                            <div class="w-100 px-3">
                                <div class="row border-bottom py-2">
                                    <div class="col-md fw-bold">{{ __("Client") }}</div>
                                    <div class="col-md-1 fw-bold">{{ __("Job code") }}</div>
                                    <div class="col-md-1 fw-bold">{{ __("State").'/'.__("Subclass") }}</div>
                                    <div class="col-md fw-bold">{{ __("ثبت EOI") }}</div>
                                    <div class="col-md fw-bold">{{ __("دریافت دعوتنامه اولیه") }}</div>
                                    <div class="col-md fw-bold">{{ __("ددلاین دعوتنامه اولیه") }}</div>
                                    <div class="col-md fw-bold">{{ __("ثبت اپلیکیشن ایالتی") }}</div>

                                    <div class="col-md fw-bold">{{ __("کامنت سازمان ارزیاب") }}</div>
                                    <div class="col-md fw-bold">{{ __("نتیجه دعوتنامه نهایی") }}</div>
                                    <div class="col-md fw-bold">{{ __("دریافت دعوتنامه نهایی") }}</div>

                                    <div class="col-md fw-bold">
                                        {{ __("تاریخ لاج") }}
                                        <hr class="my-1">
                                        {{ __("Lodge status of case") }}</div>

                                    <div class="col-md fw-bold">
                                        {{ __("دریافت نتیجه ویزا") }}
                                        <hr class="my-1">
                                        {{ __("Visa result") }}
                                    </div>


                                </div>
                                <template x-for="data in list">
                                    <div class="row py-2 border-bottom border-light" id="invitation-${data?.id}">
                                        <div class="col-md d-flex  align-items-center">
                                            <div class="d-block">
                                                <a :href="`{{ url('/') }}/applies/${data?.apply?.id}?section=invitation-V2&visa_id=${data?.apply?.visa_id}&user_id=${data?.apply?.user_id}&apply_id=${data?.apply?.id}`"
                                                   x-text="data?.apply?.user?.full_name??'---'"></a>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-center">
                                            <div class="d-block">
                                                <span x-text="data?.job_code?.code"></span>
                                                <span class="d-block fw-bold col-md-8" x-text="data?.job_code?.name"
                                                      style="white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;"></span>
                                            </div>
                                        </div>
                                        <div class="col-md-1 d-flex align-items-center">
                                            <div class="d-block">
                                                <span class="d-block " x-text="data?.state?.name"></span>
                                                <span class="d-block fw-bold text-start" dir="ltr"
                                                      x-text="data?.subclass"></span>
                                            </div>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <span class="d-block "
                                                  x-text="data?.date_of_Registration_eoi??'---'"></span>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <span x-text="data?.first_invitation_date??'---'"></span>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <span x-text="data?.first_invitation_deadline??'---'"></span>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <span x-text="data?.state_application_registration_date??'---'"></span>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <span x-text="data?.appraiser_organization_comment_date??'---'"></span>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <template
                                                x-if="data?.final_invitation_result == 'receive_the_final_invitation'">
                                                <span class="badge badge-soft-success">
                                                    دریافت دعوتنامه نهایی
                                                </span>
                                            </template>
                                            <template
                                                x-if="data?.final_invitation_result == 'final_invitation_rejection'">
                                                <span class="badge badge-soft-danger">
                                                    ریجکت دعوتنامه نهایی
                                                </span>
                                            </template>
                                            <template
                                                x-if="data?.final_invitation_result == 'withdrawal_of_the_applicant'">
                                                <span class="badge badge-soft-secondary">
                                                    انصراف متقاضی
                                                </span>
                                            </template>
                                        </div>
                                        <div class="col-md d-flex align-items-center">
                                            <span x-text="data?.receiving_final_invitation_date??'---'"></span>
                                        </div>
                                        <div class="col-md align-items-center">
                                            <span x-text="data?.lodge_date??'---'"></span>
                                            <hr class="my-1">
                                            <template x-if="data?.lodge_status_of_case == 'the_visa_was_lodged'">
                                                <span class="badge badge-soft-success">
                                                   ویزا لاج شد
                                                </span>
                                            </template>
                                            <template
                                                x-if="data?.lodge_status_of_case == 'withdrawal_of_the_applicant'">
                                                <span class="badge badge-soft-secondary">
                                                  انصراف متقاضی
                                                </span>
                                            </template>
                                        </div>
                                        <div class="col-md  align-items-center">
                                            <span class="" x-text="data?.visa_result_date??'---'"></span>
                                            <hr class="my-1">
                                            <template x-if="data?.visa_result == 'received'">
                                                <span class="badge badge-soft-success">
                                                    ویزا دریافت شد
                                                </span>
                                            </template>
                                            <template x-if="data?.visa_result == 'rejected'">
                                                <span class="badge badge-soft-danger">
                                                    ویزا ریجکت شد
                                                </span>
                                            </template>
                                        </div>


                                    </div>
                                </template>
                            </div>
                        </div>
                        <x-paginationV1/>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection




@push('js')
    <script>
        function downloadExcel() {
            openLoading(true, 'excelDownload_Loading')
            window.location.href = window.location.href + "&export=excel";
            delayToRun(function () {
                openLoading(false, 'excelDownload_Loading')
            }, 3000);
        }

        function invitationReportObject() {
            return {
                parent: $("#invitationReportParent"),
                list: [],
                parameters: {
                    user_id: getUrlParameter('user_id', ''),
                    visa_id: getUrlParameter('visa_id', ''),
                    operator_id: getUrlParameter('operator_id', ''),
                    job_code_id: getUrlParameter('job_code_id', ''),
                    state_id: getUrlParameter('state_id', ''),
                    subclass: getUrlParameter('subclass', ''),
                    final_invitation_result: getUrlParameter('final_invitation_result', ''),
                    lodge_status_of_case: getUrlParameter('lodge_status_of_case', ''),
                    visa_result: getUrlParameter('visa_result', ''),
                    search: getUrlParameter('search', ''),
                    page: getUrlParameter('page', '1'),
                    date_type: getUrlParameter('date_type', ''),
                    from_date: getUrlParameter('from_date', ''),
                    to_date: getUrlParameter('to_date', ''),
                    pagination: 1,
                    limit: 10,
                },
                meta: {
                    current_page: 1,
                    per_page: 0,
                    to: 0,
                    total: 1,
                    last_page: 1,
                    links: []
                },
                is_fetchData: true,
                init() {
                    this.fetchData();
                    $('.urlAddParameterFilterInvitationReport').change(function (e) {
                        urlAddParameter($(e.target).attr('name'), $(e.target).val());
                        if ($(e.target).attr('name') === 'user_id')
                            this.parameters.user_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'visa_id')
                            this.parameters.visa_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'operator_id')
                            this.parameters.operator_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'job_code_id')
                            this.parameters.job_code_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'state_id')
                            this.parameters.state_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'subclass')
                            this.parameters.subclass = $(e.target).val();
                        if ($(e.target).attr('name') === 'final_invitation_result')
                            this.parameters.final_invitation_result = $(e.target).val();
                        if ($(e.target).attr('name') === 'lodge_status_of_case')
                            this.parameters.lodge_status_of_case = $(e.target).val();
                        if ($(e.target).attr('name') === 'visa_result')
                            this.parameters.visa_result = $(e.target).val();
                        if ($(e.target).attr('name') === 'date_type')
                            this.parameters.date_type = $(e.target).val();
                        if ($(e.target).attr('name') === 'from_date')
                            this.parameters.from_date = $(e.target).val();
                        if ($(e.target).attr('name') === 'to_date')
                            this.parameters.to_date = $(e.target).val();
                        this.parameters.page = 1;
                        this.fetchData();
                    }.bind(this));
                },
                fetchData() {
                    this.is_fetchData = true;
                    axiosGet(`{{ url('/') }}/api/panel/v3/invitations-report`, this.parameters, function (res) {
                        this.list = res?.data;
                        this.meta = res?.meta;
                    }.bind(this)).then(() => {
                        this.is_fetchData = false;
                    });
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
            };
        }
    </script>
@endpush
