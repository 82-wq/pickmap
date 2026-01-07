@extends(panelBladeType(), ["page_title"=> __('Compass')])

@push('css')
    <style>
        .filter_box input#search {
            padding: 10px !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid" id="StoryIndexParent" x-data="StoryObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Stories'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        @include('panel.compass.filter')

                        <x-check-list-is-empty/>
                        <div x-show="list.length > 0" class="position-relative overflow-x-hidden   rounded-xl">
                            <table class="table base-table nowrap w-100">
                                <thead>
                                <tr>
                                    <th class="fw-normal">کاور</th>
                                    <th class="fw-normal">عنوان</th>
                                    <th class="fw-normal">موقعیت چینش</th>
                                    <th class="fw-normal">نوع استوری</th>
                                    <th class="fw-normal"></th>
                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="item in list" :key="item?.id">
                                    <tr :id="`row-${item.id}`">
                                        <td>
                                            <img :src="item?.cover_url" class="avatar-md rounded-circle" />
                                        </td>
                                        <td>
                                            <span x-text="item?.title"></span>
                                        </td>
                                        <td>
                                            <span x-text="item?.sort"></span>
                                        </td>
                                        <td>
                                            <span x-text="item?.type"></span>
                                        </td>
                                        <td>
                                           <div class="d-flex justify-content-end gap-2">
                                               <a target="_blank" :href="item?.file_link" class="btn btn-soft-primary">
                                                   نمایش فایل
                                               </a>
                                               <button @click="deleteStory(item?.id)" class="btn btn-soft-danger">
                                                   <i class="fa fa-trash-alt"></i>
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
        </div>
        @include('panel.compass.createStoryModal')
    </div>
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        function StoryObject() {
            return {
                parent: $("#StoryIndexParent"),
                parentModal: $("#createStoryModal"),
                parameters: {
                    limit: getUrlParameter('limit', 5),
                    page: getUrlParameter('page', 1),
                    search: getUrlParameter('search'),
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
                is_sending: true,
                init() {
                    this.fetchData();
                },
                fetchData() {
                    let url = `{{ url('/') }}/api/panel/v3/compasses`;
                    axiosGet(url, this.parameters, function (res) {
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
                storeStory() {
                    let parameters = {
                        title: this.parentModal.find("input#title").val(),
                        visa_id: this.parentModal.find("select#visa_id").val(),
                        content: this.parentModal.find("#content").val(),
                        // file: this.parentModal.find("#file")[0].files[0] ?? null,
                        file_link: this.parentModal.find("#file_link").val(),
                        cover: this.parentModal.find("#cover")[0].files[0] ?? null,
                        url: this.parentModal.find("#url").val(),
                        sort: this.parentModal.find("#sort").val(),
                        type: this.parentModal.find("#type").val(),
                        _method: "POST",
                        _token: "{{ csrf_token() }}",
                    };

                    this.is_sending = true;
                    axiosPost(`{{ url('/') }}/api/panel/v3/compasses`, parameters, function (res) {
                        this.fetchData();
                        this.parentModal.find("form").reset();
                        $("#createStoryModal").modal("hide");
                    }.bind(this), function (uploadProgress) {

                    }.bind(this)).then(() => {
                        this.is_sending = false;
                    })
                },
                deleteStory(id){
                    let url = `{{ url('/') }}/api/panel/v3/compasses/${id}`;
                    $.confirm({
                        title: '{{ __("Delete this item?") }}', content: '', buttons: {
                            confirm: {
                                btnClass: 'btn-danger', action: function () {
                                    ajaxSender(url, 'post', 'delete', null, function (response) {
                                        document.getElementById(`row-${object}`).remove();

                                    });
                                }
                            }, cancel: function () {
                            },
                        }
                    });
                }
            }
        }

    </script>
@endpush
