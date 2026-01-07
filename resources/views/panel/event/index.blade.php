@extends(panelBladeType(), ["page_title"=> __('Events')])

@section('content')
	<div class="container-fluid" id="EventIndexParent">
		@component('components.html.breadcrumb',[
    		'active'=> __('Events') ,
    	])@endcomponent
		<div class="row">
			<div class="col-12">
				<div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.event.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                        <div class="col-3 text-start">
                                            <h5>عنوان نظرسنجی</h5>
                                        </div>


                                        <div class="col-3 text-start">
                                            <h5>ویزا</h5>
                                        </div>


                                        <div class="col-3 text-start d-xs-none">
                                            <h5>
                                                مرحله
                                            </h5>
                                        </div>

                                        <div class="col-1 text-start d-xs-none">
                                            <h5>
                                                ثبت نامی ها
                                            </h5>
                                        </div>

                                        <div class="col text-end">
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
                                    <ul class="pagination pagination-success mb-0 simple-pagination"
                                        id="pagination"></ul>
                                </div>
                                <div id="numberResult"></div>
                                <div class="d-flex gap-2">
                                    <label for="limit"></label>
                                    @component('components.form.select',[
                                        "items" => [5,10,20,30,40,50,100,200,500],
                                        "name" => "limit",
                                        "id" => "limit",
                                        "class" => "urlAddParameterFilterSurvey ",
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
	@include('panel.event.createEventModal')
@endsection
@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script>

        let EventIndexParent = $("#EventIndexParent")
        let listItemsParent = EventIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetEventList(1);
        });


        $('.urlAddParameterFilterEvent').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetEventList(1);
        });

        function SetSearchAndReload() {
            urlAddParameter('search', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            GetEventList(1);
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
                    GetEventList(current_page);
                }
            });
        }

        function GetEventList(current_page) {
            let url = '/api/panel/v3/events';
            let parameter = GetParameterFromUrl();
            listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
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
                                    <div class="col-3 align-items-center">
                                         ${value?.name??'---'}
                                    </div>
                                     <div class="col-3 align-items-center">
                                         ${value?.visa?.full_name??'---'}
                                    </div>
                                     <div class="col-3 align-items-center">
                                         ${value?.label?.full_name??'---'}
                                    </div>


                                    <div class="col-1 d-flex align-items-center justify-content-start">
                                        <p class="text-secondary fw-bold mb-1">${value?.event_register}</p>
                                    </div>



                                    <div class="col d-flex gap-2 align-items-center justify-content-end">
                                         ${
                        value?.is_active == 1
                            ? `<span><i class="fa fa-check" title="فعال"></i></span>`
                            : `<span><i class="fas fa-ban" title="غیر فعال"></i></span>`
                    }

                     ${
                        value?.hide_for_client == 1
                            ? `<span class="text-danger"><i class="fas fa-user-lock" title="این ایونت را به کلاینت نشان نده"></i></span>`
                            : `<span  class="text-success"><i class="fas fa-users" title="نمایش برای همه"></i></span>`
                    }
                                        <a href="javascript:void(0)" data-bs-target="#createEventModal" data-bs-toggle="modal" data-id="${value.id}" class="btn btn-soft-primary">
                                            <i class="fa fa-pencil-alt"></i>
                                        </a>
                                        <a href="/events/${value.id}" target="_self" class="btn btn-primary"><i class="fa fa-eye"></i>
                                        </a>
                                        @role('superAdmin')
                    <a href="javascript:void(0)" onclick="DeleteEvent(this);" data-href="/events/${value.id}" data-id="${value.id}"  class="btn btn-soft-danger"><i class="fa fa-trash-alt"></i></a>
                                        @endrole
                    </div>
                </div>
`;
                    return row;
                }

                function generateStatusBadge(status, status_translate) {
                    if (status == "{{ \App\Constants\TicketConstant::Status_Waiting }}") {
                        return `<span class="font-10 text-success bg-soft-success px-2 rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Answered }}") {
                        return `<span class="font-10 text-info bg-soft-info  px-2 rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Closed }}") {
                        return `<span class="font-10 text-dark bg-soft-secondary px-2 rounded-3">${status_translate}</span>`;
                    } else {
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

        function DeleteEvent(object) {
            let url = '{{url('/')}}/api/panel/v3/events/' + $(object).attr('data-id');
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
