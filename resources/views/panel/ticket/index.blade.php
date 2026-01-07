@extends(panelBladeType(), ["page_title"=> __('Tickets')])

@push('css')
    <style>
        .filter_box input#search{
            padding: 10px !important;
        }
        .search_in_select{
            position: absolute;
            bottom: 27px;
            left: 25px;
            background: unset;
            border: unset;
            width: 85px;
            border-right: 1px solid #ccc;
            padding: 2px 10px;
        }
        .search_in_select:focus{
            outline: unset;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid" id="TicketIndexParent">
        @component('components.html.breadcrumb',[
            'active'=> __('Tickets'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.ticket.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row d-xs-none">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-md-2 text-md-start">
                                            <h5>تیکت</h5>
                                        </div>


                                        <div class="col-md-2 text-md-start">
                                            <h5>کلاینت</h5>
                                        </div>


                                        <div class="col-md-2 text-md-start">
                                            <h5>
                                                مرحله/ویزا
                                            </h5>
                                        </div>

                                        <div class="col-md-2 text-md-start">
                                            <h5>
                                                کارشناس
                                            </h5>
                                        </div>


                                        <div class="col-md-1 text-md-start">
                                            <h5>دپارتمان</h5>
                                        </div>


                                        <div class="col-md  text-md-end">
                                            <h5>آخرین به روزرسانی</h5>
                                        </div>

                                        <div class="col-md text-md-end">
                                            <h5>{{ __("Status") }}</h5>
                                        </div>



                                        <div class="col-md text-md-end">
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
                                   <div  class="d-flex justify-content-start align-items-center gap-2">
                                       <ul class="pagination pagination-success mb-0 simple-pagination"
                                           id="pagination"></ul>
                                       <span class="reloadingMessages d-none"><x-spinner-15px color="text-primary"/></span>
                                   </div>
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
    @include('panel.ticket.ticketTemplateModal')
@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        let TicketIndexParent = $("#TicketIndexParent")
        let listItemsParent = TicketIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetTicketList(1);
        });

        function reloadingMessages() {
            openLoading(true, 'reloadingMessages');
            GetTicketList(1);
        }

        $('.urlAddParameterFilterTicket').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetTicketList(1);
        });

        function SetSearchAndReload() {
            urlAddParameter('search', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            GetTicketList(1);
        }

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
                    GetTicketList(current_page);
                }
            });
        }

        function GetTicketList(current_page) {
            let url = '/api/panel/v3/tickets';
            let parameter = GetParameterFromUrl();
            // listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            openLoading(true, 'reloadingMessages');
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let draw = response.draw;
                let recordsFiltered = response.recordsFiltered;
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
                    let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item ${value.status == 'closed' ? 'bg-light' : ' '}" >
                                    <div class="col-md-2 align-items-center">
                                            <div>
                                              <a href="/tickets/${value.id}" target="_self" class="text-secondary fw-bold mb-0" dir="rtl">${value?.short_subject}</a>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <a href="/tickets/${value.id}" target="_self" class="text-muted fw-bold mb-0" dir="rtl">${value?.ticket_number}#</a>
                                                ${
                                                    value.messagesUnReadForClient > 0
                                                        ? `<span class="badge badge-soft-danger mx-1" title="تعداد پیام           های خوانده نشده">${value.messagesUnReadForClient}</span>`
                                                        : ''
                                                }
                                            </div>


                                    </div>
                                    <div class="col-md-2 d-flex align-items-center">
                                             <div>
                                                <a href="/users-v2/${value?.user_id}/edit?user_id=${value?.user_id}&section=identityInformation" target="_blank" class="text-primary fw-bold mb-1 d-block" dir="rtl">${value?.user?.full_name}</a>
                                                <span>${value?.user?.national_code??''}</span>
                                            </div>
                                    </div>
                                    <div class="col-md-2 align-items-center">
                                        ${
                                            value?.apply?.label != null
                                            ? `<div>
                                            <span class="font-12">
                                                ${value?.apply?.label?.full_name??''}
                                            </span>
                                        </div>`
                                            : ''
                                        }

                                        <div class="d-flex justify-start align-items-center gap-2">
                                             ${
                                                    value?.apply_id != null
                                                        ? (
                                                            `<p class="font-1 font-12 text-muted mb-0">
                                                                <a target="_blank"  href="https://visapickmap.com/applies/${value?.apply?.id}?section=filenote&visa_id=${value?.apply?.visa?.id}&user_id=${value?.user_id}&apply_id=${value?.apply?.id}">
                                                                    ${value?.apply?.visa?.full_name}
                                                                </a>
                                                            </p> ${generateApplyStatus(value?.apply?.status)}`
                                                        )
                                                        : ''
                                                }
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-center">
                                        ${
                        value?.apply?.operator != null
                        ? `     <div>
                                                <a href="javascipt:void(0)" target="_blank" class="text-primary fw-bold mb-1 d-block" dir="rtl">${value?.apply?.operator?.full_name}</a>
                                            </div>` : ''
                    }

                                    </div>
                                    <div class="col-md-1 d-flex align-items-center justify-content-start">
                                        <p class="text-secondary fw-bold mb-1">${value?.department_translate}</p>
                                    </div>


                                    <div class="col-md d-flex align-items-center justify-content-end">
                                        <div>
                                            <p class="text-secondary fw-bold mb-1 font-12" dir="ltr">${value?.updated_at_jalali}</p>
                                            <p class="text-muted font-10 fw-bold mb-0" dir="ltr">(${value?.updated_at})</p>
                                        </div>
                                    </div>
                                     <div class="col-md d-flex align-items-center justify-content-end">
                                         <p class="text-primary fw-bold mb-1">${generateStatusBadge(value.status, value?.status_translate)}</p>
                                    </div>
                                    <div class="col-md d-flex gap-2 align-items-center justify-content-end">
                                        <a href="/tickets/${value.id}" target="_self" class="btn btn-soft-primary"><i class="fa fa-eye"></i></a>
                                        @role('superAdmin')
                    <a href="javascript:void(0)" onclick="DeleteTicket(this);" data-href="/tickets/${value.id}" data-id="${value.id}"  class="btn btn-soft-danger"><i class="fa fa-trash-alt"></i></a>
                                        @endrole
                    </div>
                </div>
`;
                    return row;
                }

                function generateApplyStatus(status){
                    let text = status;
                    let className = 'bg-secondary';
                    if (status == 'in_progress') {
                        text = 'in progress';
                        className = 'bg-primary';
                    } else if (status == 'granted') {
                        className = 'bg-success';
                    } else if (status == 'refused') {
                        className = 'bg-info';
                    } else if (status == 'pend') {
                        className = 'bg-warning';
                    } else if (status == 'rescinded') {
                        className = 'bg-danger';
                    }
                    return `<span class="font-12 text-capitalize fw-normal badge ${className}">${text}</span>`;

                }

                function generateStatusBadge(status, status_translate) {
                    if (status == "{{ \App\Constants\TicketConstant::Status_Waiting }}") {
                        return `<span class="font-10 text-success bg-soft-success px-2 rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Answered }}") {
                        return `<span class="font-10 text-info bg-soft-info  px-2 rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Closed }}") {
                        return `<span class="font-10 text-dark bg-soft-secondary px-2 rounded-3">${status_translate}</span>`;
                    }else{
                        return `<span class="font-10 text-dark bg-soft-secondary px-2 rounded-3">${status}</span>`;
                    }
                }

                function generatePriorityBadge(priority, priority_translate) {
                    if (priority == "{{ \App\Constants\TicketConstant::Priority_Low }}") {
                        return `<span class="font-10 text-info bg-soft-info  px-2 rounded-3">${priority_translate}</span>`;
                    } else if (priority == "{{ \App\Constants\TicketConstant::Priority_Medium }}") {
                        return `<span class="font-10 text-success bg-soft-success px-2 rounded-3">${priority_translate}</span>`;
                    } else if (priority == "{{ \App\Constants\TicketConstant::Priority_High }}") {
                        return `<span class="font-10 text-danger bg-soft-danger px-2 rounded-3 pulseBunceDanger">${priority_translate}</span>`;
                    }
                }

            }

        }

        function DeleteTicket(object) {
            let url = '{{url('/')}}/api/panel/v3/tickets/' + $(object).attr('data-id');
            $.confirm({
                title: '{{ __("Are you sure to delete this item?") }}',
                content: '',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        title: '{{ __("Delete") }}',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            ajaxSender(url, 'post', 'DELETE', '', function (res) {
                                flash('{{__("delete successfully")}}', 'success');
                                $(object).closest('div.item').remove();
                            });
                        }
                    },
                    cancel: {
                        title: '{{ __("Cancel") }}',
                        text: '{{ __("Cancel") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
    </script>
@endpush
