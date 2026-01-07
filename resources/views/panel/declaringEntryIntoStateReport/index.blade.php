@extends(panelBladeType(), ["page_title"=> __('Notification to DOHA reminder')])


@section('content')
    <div class="container-fluid" id="declaringEntryIntoStateReportParent" x-data="declaringEntryIntoStateReportObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Notification to DOHA reminder'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        @include('panel.declaringEntryIntoStateReport.filter')

                        <x-check-list-is-empty/>
                        <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                            <table class="table base-table nowrap w-100">
                                <thead>
                                <tr>
                                    <th class="fw-normal">{{__("Client")}}</th>
                                    <th class="fw-normal">{{__("Date")}}</th>
                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="item in list" :key="item?.apply?.id">
                                    <tr>
                                        <td>
                                            <a :href="`{{ url('/applies') }}/${item?.apply?.id}?section=business-information&visa_id=${item?.apply?.visa_id}&user_id=${item?.apply?.user_id}&apply_id=${item?.apply?.id}`"
                                               target="_blank" x-text="item?.apply?.user?.full_name"></a>
                                        </td>
                                        <td>
                                            <span x-text="item?.first_arrival_to_state"></span>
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
        function declaringEntryIntoStateReportObject() {
            return {
                parent: $("#declaringEntryIntoStateReportParent"),
                parameters: {
                    limit: getUrlParameter('limit', 5),
                    page: getUrlParameter('page', 1),
                    user_id: getUrlParameter('user_id'),
                    pagination: 1,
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
                    $('.urlAddParameterFilter').change(function (e) {
                        urlAddParameter($(e.target).attr('name'), $(e.target).val());
                        if ($(e.target).attr('name') === 'user_id')
                            this.parameters.user_id = $(e.target).val();
                        this.parameters.page = 1;
                        this.fetchData();
                    }.bind(this));
                },
                fetchData() {
                    this.is_fetchData = true;
                    axiosPost(`{{ url('/') }}/declaring-entry-into-state-report`, this.parameters, function (res) {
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
