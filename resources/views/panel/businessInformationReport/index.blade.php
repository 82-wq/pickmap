@extends(panelBladeType(), ["page_title"=> __('Business information report')])


@section('content')
    <div class="container-fluid" id="businessInformationReportParent" x-data="businessInformationReportObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Business information report'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.businessInformationReport.filter')

                        <x-check-list-is-empty/>
                        <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                            <table class="table base-table nowrap w-100 overflow-scroll">
                                <thead>
                                <tr>
                                    <th class="fw-normal">
                                        Client/Apply step
                                    </th>
                                    <th class="fw-normal">Invitation 188</th>
                                    <th class="fw-normal">Lodge 188</th>
                                    <th class="fw-normal">Date of Grant</th>
                                    <th class="fw-normal">Length of stay</th>
                                    <th class="fw-normal">First Arrival to state</th>
                                    <th class="fw-normal" title="first year of business">FYOB</th>
                                    <th class="fw-normal" title="second year of business">SYOB</th>

                                    <th class="fw-normal">Ext visa grant 188</th>
                                    <th class="fw-normal">Ext visa expiry 188</th>


                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="item in list" :key="item?.apply?.id">
                                    <tr>
                                        <td>
                                            <a :href="`{{ url('/applies') }}/${item?.apply?.id}?section=business-information&visa_id=${item?.apply?.visa_id}&user_id=${item?.apply?.user_id}&apply_id=${item?.apply?.id}`"
                                               target="_blank" x-text="item?.apply?.user?.full_name"></a>
                                            <hr class="my-1">
                                            <div class="text-wrap" style="max-width:150px;">
                                                <span
                                                    class="badge px-2 py-1 text-wrap"
                                                    :style="`background:${item?.apply?.label?.bg_color};color:${item?.apply?.label?.text_color};`"
                                                    x-text="item?.apply?.label?.en_name"></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span x-text="item?.invitation_date_188??'---'"></span>
                                        </td>
                                        <td>
                                            <span x-text="item?.lodge_date_188??'---'"></span>
                                        </td>
                                        <td>
                                            <span x-text="item?.date_of_grant??'---'"></span>
                                        </td>
                                        <td>
                                            <span x-text="item?.length_of_stay??'---'"></span>
                                        </td>

                                        <td>
                                            <span x-text="item?.first_arrival_to_state??'---'"></span>
                                        </td>

                                        <td>
                                            <span
                                                x-text="item?.first_business_start_operating?.starting_the_first_year_of_business_date??'---'"></span>
                                        </td>
                                        <td>
                                            <span
                                                x-text="item?.first_business_start_operating?.starting_the_second_year_of_business_date??'---'"></span>
                                        </td>


                                        <td>
                                            <span x-text="item?.visa_188_ext_visa_grant_date??'---'"></span>
                                        </td>
                                        <td>
                                            <span x-text="item?.visa_188_ext_visa_expiry_date??'---'"></span>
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
        </div>
    </div>
@endsection


@push('js')
    <script>
        function businessInformationReportObject() {
            return {
                parent: $("#businessInformationReportParent"),
                parameters: {
                    limit: getUrlParameter('limit', 5),
                    page: getUrlParameter('page', 1),
                    user_id: getUrlParameter('user_id'),
                    pagination: 1,
                    date_type: getUrlParameter('date_type', ''),
                    from_date: getUrlParameter('from_date', ''),
                    to_date: getUrlParameter('to_date', ''),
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
                    $('.urlAddParameterFilterBusinessInformationReport').change(function (e) {
                        urlAddParameter($(e.target).attr('name'), $(e.target).val());
                        if ($(e.target).attr('name') === 'user_id')
                            this.parameters.user_id = $(e.target).val();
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
                    axiosPost(`{{ url('/') }}/business-information-report`, this.parameters, function (res) {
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
            }
        }
    </script>
@endpush
