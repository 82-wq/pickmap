@extends(panelBladeType(), ["page_title"=> __('Notifications')])


@section('content')
    <div class="container-fluid" id="UserNotificationIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Notifications'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="w-100 px-2">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">



                                        <div class="col-3 text-start">
                                            <h5>{{__("Title")}}</h5>
                                        </div>


                                        <div class="col-5 text-start d-xs-none">
                                            <h5>{{__("Content")}}</h5>
                                        </div>

                                        <div class="col-2 text-start d-xs-none">
                                            <h5>{{__("Created at")}}</h5>
                                        </div>

                                        <div class="col-1 text-start">
                                            <h5>{{ __("Is read") }}</h5>
                                        </div>


                                        <div class="col-1 text-end">
                                            <h5></h5>
                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12" id="listItems"></div>
                            </div>
                            <div class="page-options d-flex flex-wrap align-items-center mt-4">
                                <div class="flex-fill">
                                    <ul class="pagination pagination-success mb-0 simple-pagination" id="pagination"></ul>
                                </div>
                                <div id="numberResult"></div>
                                <div class="d-flex gap-2">
                                    <label for="limit"></label>
                                    @component('components.form.select',[
                                        "items" => [5,10,20,30,40,50,100,200,500],
                                        "name" => "limit",
                                        "id" => "limit",
                                        "class" => "urlAddParameterFilterTicket ",
                                        "selected" => request()->get('limit','10'),
                                    ])@endcomponent
                                    <style>
                                        .page-options .form-group {
                                            margin-bottom: 0 !important;
                                        }
                                    </style>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('panel.ticket.createTicketModal')
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        let UserNotificationIndexParent = $("#UserNotificationIndexParent")
        let listItemsParent = UserNotificationIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function (){
           GetUserNotificationList(1);
        });


        function paginate(max, currentPage, callback) {
            var maxPage = Math.ceil(max);
            $('#pagination').pagination({
                items: maxPage,
                currentPage: currentPage,
                cssStyle: '',
                prevText: '<span aria-hidden="true">&laquo;</span>',
                nextText: '<span aria-hidden="true">&raquo;</span>',
                onPageClick: function (page, evt) {
                    current_page = page;
                    history.pushState(null, null, URL_add_parameter(location.href, 'page', current_page));
                    GetUserNotificationList(current_page);
                }
            });
        }

        function GetUserNotificationList(current_page) {
            let url = '/api/panel/v3/user-notifications';
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let recordsTotal = response.meta.total;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
                openLoading(false, 'reloadingMessages');
            })

            function GetParameterFromUrl() {
                let QueryString = '';
                let urlParams = new URLSearchParams(window.location.search);
                let all = [];
                urlParams.forEach((value, key) => {
                    let obj = [];
                    obj.key = key;
                    obj.value = value;
                    all.push(obj);
                });
                QueryString = '';
                all.forEach((item, index) => {
                    if (item.key == 'limit') limit = item.value;
                    let QS = '&' + item.key + '=' + item.value;
                    // if(item.key == 'visa_id') $(".visa_id").val(item.value).change().trigger();
                    QueryString += QS;
                })
                return QueryString;
            }

            function generateList(data) {
                if (data.length == 0) return emptyList('{{ __("Empty") }}');
                let row = '';
                data.map((item) => row += generateRow(item))
                return row;

                function generateRow(value) {
                    // console.log(value)
                    let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item ${value.is_read == 1 ? 'bg-light' : ' '}" >

                                    <div class="col-3 d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1">${value?.title}</p>
                                    </div>
                                    <div class="col-5 d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1" data-content="${value?.content.toString()}">${value?.content}</p>
                                    </div>
                                    <div class="col-2 d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1" dir="ltr">${value?.created_at_jalali}
<span class="me-2">${value?.created_at_time_jalali}</span>
</p>
                                    </div>


                                    <div class="col-1 d-flex align-items-center">
                                        ${
                                            value?.is_read == 1
                                                ? `<span class="icon"><i class="fas fa-check text-success"></i></span>`
                                                : `<span class="icon"><i class="far fa-eye-slash text-secondary"></i></span>`
                                        }
                                    </div>
                                    <div class="col-1 d-flex gap-2 align-items-center justify-content-end">
                                        <a href="${value?.link}" data-id="${value?.id}" class="btn btn-soft-primary">
                                            <i class="fa fa-link"></i>
                                        </a>
                                        <a href="javascript:void(0)" onclick="setReadUserNotificationPage(this);" data-id="${value?.id}" class="btn btn-soft-primary is_read ${value.is_read == 1 ? 'd-none' : ''}">
                                        خواندم
                                        <span class="loading d-none">${loadingSpinner()}</span>
                                        </a>
                                    </div>
                                </div>
`;
                    return row;
                }


            }
        }

        function setReadUserNotificationPage(object){
            let id = $(object).attr('data-id');
            let URL = `{{ url('/') }}/api/panel/v3/user-notifications/${id}?id=${id}`;
            $(object).closest('div.item').find('.loading').removeClass('d-none');
            ajaxSender(URL,'PATCH','post','',function (res){
                if(res?.data?.is_read == 1){
                    $(object).closest('div.item').addClass('bg-light');
                    $(object).closest('div.item').find('a.is_read').addClass('d-none');
                    $(object).closest('div.item').find('.icon').html('<span><i class="fas fa-check text-success"></i></span>');
                    $(object).closest('div.item').find('.loading').addClass('d-none');

                }
            });
        }
    </script>
@endpush
