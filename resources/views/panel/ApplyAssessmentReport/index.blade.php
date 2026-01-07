@extends(panelBladeType(), ["page_title"=> __('Apply assessment report')])

@section('content')
    <div class="container-fluid" id="applyAssessmentReportParent" x-data="ApplyAssessmentReportObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Apply assessment report'),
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
                            <a href="{{ route('apply-assessments-report.index') }}"
                               class="btn btn-outline-danger">
                                {{ __("Del filter") }}
                            </a>
                        </div>
                        @include('panel.ApplyAssessmentReport.filter')
                    </div>
                    <div class="card-body">
                        <x-check-list-is-empty/>
                        <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                            <div class="w-100 px-3">
                                <div class="row border-bottom py-2">
                                    <div class="col-md fw-bold">{{ __("Client") }}</div>
                                    <div class="col-md-1 fw-bold">
                                        {{ __("Appraiser organization") }}
                                    </div>
                                    <div class="col-md-2 fw-bold">{{ __("Job code") }}</div>
                                    <div class="col-md fw-bold">{{ __("Apply assessment operator") }}</div>
                                    {{--                                    <div class="col-md fw-bold">{{ __("Submit assessment operator") }}</div>--}}
                                    <div class="col-md fw-bold">{{ __("تکمیل مدارک") }}</div>
                                    <div class="col-md fw-bold">{{ __("ثبت اسسمنت") }}</div>
                                    {{--                                    <div class="col-md fw-bold">{{ __("Reference number") }}</div>--}}

                                    <div class="col-md fw-bold">{{ __("Assessment result") }}</div>
                                    <div class="col-md fw-bold">{{ __("Assessment result date") }}</div>

                                </div>

                                <div class="list">
                                    <template x-for="data in list">
                                        <div class="row py-2 border-bottom border-light" id="eoi-${data?.id}">
                                            <div class="col-md d-flex  align-items-center">
                                                <div class="d-block">
                                                    <a :href="`{{ url('/') }}/applies/${data?.apply?.id}?section=apply-assessment&visa_id=${data?.apply?.visa?.id}&user_id=${data?.apply?.user?.id}&apply_id=${data?.apply?.id}`"
                                                       x-text="data?.apply?.user?.full_name??'---'"></a>
                                                </div>
                                            </div>
                                            <div class="col-md-1 d-flex  align-items-center">
                                                <div class="d-block">
                                                    <span class="d-block"
                                                          x-text="data?.appraiser_organization?.code"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-center">
                                                <div class="d-block">
                                                    <span x-text="data?.job_code?.code"></span>
                                                    <span class="d-block fw-bold" x-text="data?.job_code?.name"></span>
                                                </div>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span class="d-block "
                                                      x-text="data?.apply_assessment_operator?.full_name"></span>
                                            </div>
                                            {{--                                            <div class="col-md d-flex align-items-center">--}}
                                            {{--                                                <span x-text="data?.submit_assessment_operator?.full_name"></span>--}}
                                            {{--                                            </div>--}}
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.complete_document_date??'---'"></span>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.assessment_submit_date??'---'"></span>
                                            </div>
                                            {{--                                            <div class="col-md d-flex align-items-center">--}}
                                            {{--                                                <span x-text="data?.reference_number??'---'"></span>--}}
                                            {{--                                            </div>--}}
                                            <div class="col-md d-flex align-items-center">
                                                <template x-if="data?.assessment_result == 'positive'">
                                                    <span class="badge badge-soft-success">مثبت</span>
                                                </template>
                                                <template x-if="data?.assessment_result == 'negative'">
                                                    <span class="badge badge-soft-secondary">منفی</span>
                                                </template>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.assessment_result_date??'---'"></span>
                                            </div>

                                        </div>
                                    </template>
                                </div>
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
        function downloadExcel(){
            openLoading(true,'excelDownload_Loading')
            window.location.href = window.location.href+"&export=excel";
            delayToRun(function (){openLoading(false,'excelDownload_Loading')},3000);
        }
        function ApplyAssessmentReportObject() {
            return {
                parent: $("#applyAssessmentReportParent"),
                list: [],
                parameters: {
                    user_id: getUrlParameter('user_id', ''),
                    visa_id: getUrlParameter('visa_id', ''),
                    job_code_id: getUrlParameter('job_code_id', ''),
                    apply_assessment_operator_id: getUrlParameter('apply_assessment_operator_id', ''),
                    submit_assessment_operator_id: getUrlParameter('submit_assessment_operator_id', ''),
                    date_type: getUrlParameter('date_type', ''),
                    from_date: getUrlParameter('from_date', ''),
                    to_date: getUrlParameter('to_date', ''),
                    assessment_result: getUrlParameter('assessment_result', ''),
                    page: getUrlParameter('page', '1'),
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
                    $('.urlAddParameterFilterApplyAssessmentReport').change(function (e) {
                        urlAddParameter($(e.target).attr('name'), $(e.target).val());
                        if ($(e.target).attr('name') === 'user_id')
                            this.parameters.user_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'apply_assessment_operator_id')
                            this.parameters.apply_assessment_operator_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'submit_assessment_operator_id')
                            this.parameters.submit_assessment_operator_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'date_type')
                            this.parameters.date_type = $(e.target).val();
                        if ($(e.target).attr('name') === 'from_date')
                            this.parameters.from_date = $(e.target).val();
                        if ($(e.target).attr('name') === 'to_date')
                            this.parameters.to_date = $(e.target).val();
                        if ($(e.target).attr('name') === 'assessment_result')
                            this.parameters.assessment_result = $(e.target).val();
                        this.parameters.page = 1;
                        this.fetchData();
                    }.bind(this));
                },
                fetchData() {
                    this.is_fetchData = true;
                    axiosGet(`{{ url('/') }}/api/panel/v3/apply-assessments-report`, this.parameters, function (res) {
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
