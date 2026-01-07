@extends(panelBladeType(), ["page_title"=> __('Report based on EOI')])

@section('content')
    <div class="container-fluid" id="eoiReportParent" x-data="EOIReportObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Report based on EOI'),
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
                            <a href="{{ route('eoi-report.index') }}"
                               class="btn btn-outline-danger">
                                {{ __("Del filter") }}
                            </a>
                        </div>
                        @include('panel.EOIReport.filter')
                    </div>
                    <div class="card-body">
                        <x-check-list-is-empty/>
                        <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                            <div class="w-100 px-3">
                                <div class="row border-bottom py-2">
                                    <div class="col-md fw-bold">{{ __("Client") }}</div>
                                    <div class="col-md fw-bold">{{ __("Type") }}</div>
                                    <div class="col-md-3 fw-bold">{{ __("Job code") }}</div>
                                    <div class="col-md fw-bold">{{ __("EOI for") }}</div>
                                    <div class="col-md-2 fw-bold">{{ __("State").'/'.__("Subclass") }}</div>
                                    <div class="col-md fw-bold">{{ __("EOI Status") }}</div>
                                    <div class="col-md fw-bold">{{ __("Created at") }}</div>
                                    <div class="col-md fw-bold">{{ __("Last updated") }}</div>
                                    <div class="col-md fw-bold">{{ __("Submit by") }}</div>
                                    <div class="col-md fw-bold">{{ __("History count") }}</div>
                                </div>

                                <div class="list">
                                    <template x-for="data in list">
                                        <div class="row py-2 border-bottom border-light" id="eoi-${data?.id}">
                                            <div class="col-md d-flex  align-items-center">
                                                <div class="d-block">
                                                    <a :href="`{{ url('/') }}/applies/${data?.apply?.id}?section=eoi&visa_id=${data?.apply?.visa_id}&user_id=${data?.apply?.user_id}&apply_id=${data?.apply?.id}`"
                                                       x-text="data?.apply?.user?.full_name??'---'"></a>
                                                </div>
                                            </div>
                                            <div class="col-md d-flex  align-items-center">
                                                <template x-if="data?.type == 'ROI'">
                                                    <span class="badge bg-primary text-white"
                                                          x-text="data?.type"></span>
                                                </template>
                                                <template x-if="data?.type == 'EOI'">
                                                    <span class="badge bg-primary text-white"
                                                          x-text="data?.type"></span>
                                                </template>
                                                <template x-if="data?.type == 'Matrix'">
                                                    <span class="badge bg-primary text-white"
                                                          x-text="data?.type"></span>
                                                </template>
                                                <template x-if="!['ROI', 'EOI', 'Matrix'].includes(data?.type)">
                                                    <span class="badge bg-secondary text-white"
                                                          x-text="data?.type"></span>
                                                </template>
                                            </div>
                                            <div class="col-md-3 d-flex align-items-center">
                                                <div class="d-block">
                                                    <span x-text="data?.job_code?.code"></span>
                                                    <span class="d-block fw-bold" x-text="data?.job_code?.name"></span>
                                                </div>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span class="d-block " x-text="data?.user?.full_name"></span>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-center">
                                                <div class="d-block">
                                                    <span class="d-block " x-text="data?.state?.name"></span>
                                                    <span class="d-block fw-bold text-start" dir="ltr"
                                                          x-text="data?.subclass"></span>
                                                </div>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span class="d-block "
                                                      x-text="data?.status?data?.status.replaceAll('_',' '):'---'"></span>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.created_at"></span>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.updated_at??'---'"></span>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.operator?.full_name??'---'"></span>
                                            </div>
                                            <div class="col-md d-flex align-items-center">
                                                <span x-text="data?.eoi_logs?.length??'---'"></span>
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

        function EOIReportObject() {
            return {
                parent: $("#eoiReportParent"),
                list: [],
                parameters: {
                    user_id: getUrlParameter('user_id', ''),
                    visa_id: getUrlParameter('visa_id', ''),
                    state_id: getUrlParameter('state_id', ''),
                    subclass: getUrlParameter('subclass', ''),
                    job_code_id: getUrlParameter('job_code_id', ''),
                    operator_id: getUrlParameter('operator_id', ''),
                    status: getUrlParameter('status', ''),
                    invitation_status: getUrlParameter('invitation_status', ''),
                    type: getUrlParameter('type', ''),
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
                    $('.urlAddParameterFilterEOIReport').change(function (e) {
                        urlAddParameter($(e.target).attr('name'), $(e.target).val());
                        if ($(e.target).attr('name') === 'user_id')
                            this.parameters.user_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'operator_id')
                            this.parameters.operator_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'state_id')
                            this.parameters.state_id = $(e.target).val();
                        if ($(e.target).attr('name') === 'subclass')
                            this.parameters.subclass = $(e.target).val();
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
                    axiosGet(`{{ url('/') }}/api/panel/v3/eoi-report`, this.parameters, function (res) {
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
