<div class="card" id="TicketIndexParent">
    <div class="card-body">
        <div class="row">
            <div class="col-12">
                <div class="filter">
                    <div id="actions" class="row filter_box" xmlns="">
                        <div>
                            <div class="d-flex  justify-content-between mb-4">
                                <div class="col-3">
                                    <input type="text" class="form-control border-radius-15px SetSearchAndReload" oninput="delayToRun(function(){SetSearchAndReload()},1000);"
                                           placeholder="{{ __("Search tickets ...") }}"
                                           name="search"
                                           id="search">
                                </div>
                                <div>

                                    <button onclick="reloadingMessages();" class="btn border-primary btn-soft-primary" >
                                        به روزرسانی لیست
                                        <span class="reloadingMessages d-none"><x-spinner-15px
                                                color="text-primary"/></span>
                                    </button>
                                    <button type="button" class="btn border-primary btn-primary" data-bs-target="#createUserTicketModal" data-id="0"  data-bs-toggle="modal">
                                        {{ __("Create new ticket") }}
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                @hasrole('superAdmin')
                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        'items' => \App\Constants\TicketConstant::Departments,
                                        'filter' => true,
                                        'label' => 'Department',
                                        'name' => 'department',
                                        'class' => 'urlAddParameterFilterTicket ',
                                    ])@endcomponent
                                </div>
                                @endhasrole
                                <div class="col-sm-3">
                                    @component('components.form.select',[
                                        'items' => \App\Constants\TicketConstant::Status,
                                        'filter' => true,
                                        'label' => 'Status',
                                        'name' => 'status',
                                        'class' => 'urlAddParameterFilterTicket ',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-2 mb-2">
                                    @component('components.form.select',[
                                        'items' => [1=>__("Pined"),0=>__("Not pin")],
                                        'itemsKeyValue' => true,
                                        'filter' => true,
                                        'label' => 'Is pin',
                                        'name' => 'is_pin',
                                        'class' => 'urlAddParameterFilterTicket ',
                                        "styleFormGroup"=>'margin-bottom:0px!important;',
                                         'selected' => request()->get('is_pin','')
                                    ])@endcomponent
                                </div>

                                <div class="col-sm-2 text-start" dir="ltr">
                                    <label class="d-block mb-4"></label>
                                    <a href="{{ route('applies.show',['apply'=>$apply->id]) }}?section=ticket&visa_id={{ request()->get("visa_id") }}&user_id={{ request()->get("user_id") }}&apply_id={{ $apply->id }}"
                                       class="btn btn-outline-danger">
                                        {{ __("Del filter") }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="w-100">
                    <div class="row">
                        <div class="col-12" id="listItems">

                        </div>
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

@include('panel.apply.edit.ticket.createUserTicketModal')
@include('panel.apply.edit.ticket.showUserTicketModal')
@include('panel.apply.edit.ticket.userTicketCreateFileNoteModal')
@include('panel.apply.edit.ticket.ticketTemplateModal')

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
            let url = '/api/panel/v3/tickets?is_apply_section=1&';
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

                function generateRow(data) {
                    // console.log(value)
                    let row = `<div class="card bg-light border" id="ticket_item_${data.id}">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex justify-content-start align-items-center gap-2">
                                            <h4 class="m-0">${data?.short_subject}</h4>
                                            <span>${generateStatusBadge(data.status, data?.status_translate)}</span>
                                        </div>
                                        <div class="d-flex justify-content-end align-items-center gap-2">
                                            ${data.messagesUnReadForClient > 0
                                                ? `<span class="badge badge-soft-danger rounded-circle font-16" title="تعداد پیام های خوانده نشده">
                                                ${data.messagesUnReadForClient}
                                            </span>`
                                                : ``}
                                            <span>
                                                <a href="javascript:void(0)" data-id="${data.id}" data-bs-target="#showUserTicketModal" data-bs-toggle="modal">
                                                    <i class="fas fa-comments font-18 text-primary"></i>
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-md-3">
                                            <label for="" class="text-muted d-block mb-0  mx-0">شماره تیکت</label>
                                            <span class="text-secondary">${data?.ticket_number}#</span>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="" class="text-muted d-block mb-0  mx-0">مربوط به بخش</label>
                                            <span class="text-secondary">${data?.department_translate}</span>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="" class="text-muted d-block mb-0 mx-0">تاریخ آخرین پیام</label>
                                            <span class="text-secondary" dir="ltr">${data?.updated_at_jalali}</span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-check form-switch px-0" title='Toggle'
                                                 style="max-height: 45px;">
                                                <input type="checkbox" class="form-check-input"
                                                       style="margin-right: 0px !important;"
                                                       id="client_can_send_file_${data?.id}"
                                                         data-id="${data?.id}"
                                                       onchange="ChangeClientCanSendFile(this);" ${ data?.client_can_send_file == 1 ? 'checked=checked':'' }/>
                                                <label class="form-check-label  mb-0" for='switch'>
                                                    ارسال فایل از سمت کاربر
                                                </label>
                                                <span class="loadingClientCanSendFile_${data?.id} d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check form-switch px-0" title='Toggle'
                                                 style="max-height: 45px;">
                                                <input type="checkbox" class="form-check-input"
                                                       style="margin-right: 0px !important;"
                                                       id="is_notif_avalible_${data?.id}"
                                                        data-id="${data?.id}"
                                                       onchange="ChangeNotificationAvalibleTo(this);" ${ data?.current_operator?.is_notif_avalible == 1 ? 'checked=checked':'' }/>
                                                <label class="form-check-label  mb-0" for='switch'>
                                                    دریافت نوتیفیکیشن
                                                </label>
                                                <span class="loadingNotification_${data?.id} d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check form-switch px-0" title='Toggle'
                                                 style="max-height: 45px;">
                                                <input type="checkbox" class="form-check-input"
                                                       style="margin-right: 0px !important;"
                                                       id="is_archive_${data?.id}"
                                                        data-id="${data?.id}"
                                                       onchange="ChangeArchiveTo(this);" ${ data?.current_operator?.is_archive == 1 ? 'checked=checked':'' }/>
                                                <label class="form-check-label  mb-0" for='switch'>
                                                    آرشیو تیکت
                                                </label>
                                                <span class="loadingArchive_${data?.id} d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check form-switch px-0" title='Toggle'
                                                 style="max-height: 45px;">
                                                <input type="checkbox" class="form-check-input"
                                                       style="margin-right: 0px !important;"
                                                       id="is_pin_${data?.id}"
                                                        data-id="${data?.id}"
                                                       onchange="ChangePinTo(this);" ${ data?.current_operator?.is_pin == 1 ? 'checked=checked':'' }/>
                                                <label class="form-check-label  mb-0" for='switch'>
                                                    پین کردن
                                                </label>
                                                <span class="loadingPin_${data?.id} d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-check form-switch px-0" title='Toggle'
                                                 style="max-height: 45px;">
                                                <input type="checkbox" class="form-check-input"
                                                       style="margin-right: 0px !important;"
                                                       id="status_closed_${data?.id}"
                                                       data-status="closed"
                                                        data-id="${data?.id}"
                                                       onchange="ChangeStatus(this);" ${ data?.status == 'closed' ? 'checked=checked':'' }/>
                                                <label class="form-check-label  mb-0" for='switch'>
                                                    بستن تیکت
                                                </label>
                                                <span class="loadingClosed_${data?.id} d-none"><x-spinner-15px
                                                        color="text-primary"/></span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>`
                    return row;
                }

                function generateStatusBadge(status, status_translate) {
                    if (status == "{{ \App\Constants\TicketConstant::Status_Waiting }}") {
                        return `<span class="badge badge-soft-success rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Answered }}") {
                        return `<span class="badge  badge-soft-info  rounded-3">${status_translate}</span>`;
                    } else if (status == "{{ \App\Constants\TicketConstant::Status_Closed }}") {
                        return `<span class="badge badge-soft-secondary rounded-3">${status_translate}</span>`;
                    }
                }
            }

        }


        function ChangePinTo(object) {
            let id = $(object).attr('data-id');
            let is_pin = $(object).is(":checked");
            openLoading(true, `loadingPin_${id}`);
            let fd = new FormData();
            fd.append('ticket_id', id);
            fd.append('is_pin', is_pin ? 1 : 0);
            fd.append('type', 'is_pin');
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets/${id}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loadingPin_${id}`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loadingPin_${id}`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
        function ChangeArchiveTo(object) {
            let id = $(object).attr('data-id');
            let is_archive = $(object).is(":checked");
            openLoading(true, `loadingArchive_${id}`);
            let fd = new FormData();
            fd.append('ticket_id', id);
            fd.append('is_archive', is_archive ? 1 : 0);
            fd.append('type', 'is_archive');
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets/${id}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loadingArchive_${id}`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loadingArchive_${id}`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function ChangeNotificationAvalibleTo(object) {
            let id = $(object).attr('data-id');
            let is_notif_avalible = $(object).is(":checked");
            openLoading(true, `loadingNotification_${id}`);
            let fd = new FormData();
            fd.append('ticket_id', id);
            fd.append('is_notif_avalible', is_notif_avalible ? 1 : 0);
            fd.append('type', 'is_notif_avalible');
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets/${id}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loadingNotification_${id}`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loadingNotification_${id}`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function ChangeClientCanSendFile(object) {
            let id = $(object).attr('data-id');
            let client_can_send_file = $(object).is(":checked");
            openLoading(true, `loadingClientCanSendFile_${id}`);
            let fd = new FormData();
            fd.append('ticket_id', id);
            fd.append('client_can_send_file', client_can_send_file ? 1 : 0);
            fd.append('type', 'client_can_send_file');
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets/${id}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loadingClientCanSendFile_${id}`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loadingClientCanSendFile_${id}`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function ChangeStatus(object){
            let id = $(object).attr('data-id');
            let status_closed = $(object).is(":checked");
            openLoading(true, `loadingClosed_${id}`);
            let fd = new FormData();
            fd.append('ticket_id', id);
            fd.append('status', 'closed');
            fd.append('type', 'status');
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: `{{ url('/') }}/api/panel/v3/tickets/${id}`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loadingClosed_${id}`);
                    GetTicketList(current_page);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loadingClosed_${id}`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
