@extends(panelBladeType(), ["page_title"=> isset($ticket) &&  $ticket->subject ? $ticket->subject  :  __('Tickets')])


@section('content')
    <div class="container-fluid" id="TicketShowParent">
        @component('components.html.breadcrumb',[
            'items' => [
                ['url'=>'/tickets','title'=>__("Tickets")]
                ],
            'active'=> __('Ticket number') . ': #' . $ticket->ticket_number,
        ])@endcomponent
        <div class="row">
            <div class="col-lg-4" id="TicketSideBar">


                <div class="card" data-section="user-information">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <div class="">
                                <img src="{{$user->avatar_url}}" alt="image" class="img-fluid avatar-xl rounded">
                            </div>
                            <div class="flex-fill ">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ url('/users-v2').'/'.$user->id.'/edit?user_id='.$user->id }}"
                                       target="_blank"
                                       class="d-block mb-1 text-secondary font-18">{{ $user->full_name }}</a>
                                </div>
                                @if(!empty($ticket->apply_id))
                                    @if(sizeof($user->applies) > 0)
                                        @foreach($user->applies as $apply)
                                            @if($apply->id == $ticket->apply_id)
                                                <a href="/applies/{{ $apply->id }}?section=filenote&visa_id={{ $apply->visa_id }}&user_id={{ $apply->user_id }}&apply_id={{ $apply->id }}"
                                                   target="_blank"
                                                   class="d-flex justify-content-between align-items-center">
                                                    <span class="font-12 text-muted"
                                                          dir="rtl">{{ $apply->visa->full_name }}
                                                        @if(!empty($apply->package))
                                                            <span> - </span>
                                                            <span>
                                                                {{ $apply->package->fa_name }}
                                                            </span>
                                                        @endif
                                                    </span>
                                                    <span class="font-12  ">({{ $apply->file_number }})</span>
                                                </a>
                                                @if($apply->operator)
                                                    <a href="javascript:void(0)"
                                                       class="d-flex justify-content-between align-items-center">
                                                    <span class="font-12 text-muted" dir="rtl">
                                                        نام کارشناس
                                                    </span>
                                                        <span class="font-12   ">
                                                        {{ $apply->operator->full_name }}
                                                    </span>
                                                    </a>
                                                @endif
                                                @if($apply->label)
                                                    <a href="javascript:void(0)"
                                                       class="d-flex justify-content-between align-items-center">
                                                    <span class="font-12 text-muted" dir="rtl">
                                                        مرحله
                                                    </span>
                                                        <span class="font-12  ">
                                                        {{ $apply->label->full_name }}
                                                    </span>
                                                    </a>
                                                @endif
                                            @endif
                                        @endforeach
                                    @endif
                                @endif
                            </div>
                        </div>
                        <div class="">
                            <div class="active" id="headingOne">
                                <h5 class="m-0 position-relative">
                                    <div
                                        class="d-flex align-items-start justify-content-between bg-light rounded-3 px-2 py-2">
                                        <a class="custom-accordion-title text-reset d-block" data-bs-toggle="collapse"
                                           href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            لیست پرونده‌های کاربر

                                        </a>
                                        <i class="mdi mdi-chevron-down accordion-arrow"></i>
                                    </div>
                                </h5>
                            </div>

                            <div id="collapseOne" class="collapse show " aria-labelledby="headingFour"
                                 data-bs-parent="#custom-accordion-one" style="">
                                <div class=" bg-light rounded-3 px-2 py-2">
                                    @if(sizeof($user->applies) > 0)
                                        <div class="row">
                                            @foreach($user->applies as $apply)
                                                <div class="col-12 @if($loop->last) @else  mb-2 @endif">
                                                    <a href="/applies/{{ $apply->id }}?section=filenote&visa_id={{ $apply->visa_id }}&user_id={{ $apply->user_id }}&apply_id={{ $apply->id }}"
                                                       target="_blank"
                                                       class="badge  bg-white text-primary px-1 font-12 rounded-pill d-flex align-items-center justify-content-between py-2 px-2">
                                                        <div>
                                                            <span class="d-block mb-1 font-12 text-right">
                                                                {{ $apply->visa->full_name }}
                                                            </span>
                                                        </div>
                                                        <div class="d-flex gap-1">
                                                            <span class="font-10 text-muted d-block">
                                                                ({{ $apply->file_number }})
                                                            </span>
                                                            <i class="fas fa-angle-left mx-1"></i>
                                                        </div>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

                <div class="card" data-section="ticket-information">
                    <div class="card-body ">
                        <div class="bg-light rounded-3 px-2 py-2 mb-2">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <label for="" class="text-muted font-14 mb-2 d-block">
                                            موضوع:
                                        </label>
                                        <span class="fw-bold text-secondary">{{ $ticket->subject }}</span>
                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <label for="" class="text-muted font-14 mb-2 d-block">
                                            شماره تیکت:
                                        </label>
                                        <span class="fw-bold text-secondary">#{{ $ticket->ticket_number }}</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <label for="" class="text-muted font-14 mb-2 d-block">
                                            تاریخ ایجاد تیکت:
                                        </label>
                                        <span class="fw-bold text-secondary">{{ $ticket->show_created_at }}</span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <label for="" class="text-muted font-14 mb-2 d-block">
                                            واحد مربوطه:
                                        </label>
                                        <span class="fw-bold text-secondary">{{ __($ticket->department) }}</span>
                                    </div>
                                </div>

                                @if($ticket->status == \App\Constants\TicketConstant::Status_Closed && $ticket->applyTimeLabelStartTicket)
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between">
                                            <label for="" class="text-muted font-14 mb-2 d-block">
                                                مرحله پرونده در شروع تیکت:
                                            </label>
                                            <span
                                                class="fw-bold ">{{ $ticket->applyTimeLabelStartTicket->full_name }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if($ticket->status == \App\Constants\TicketConstant::Status_Closed && $ticket->applyTimeOperatorStartTicker)
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between">
                                            <label for="" class="text-muted font-14 mb-2 d-block">
                                                کارشناس پرونده در شروع تیکت:
                                            </label>
                                            <span
                                                class="fw-bold ">{{ $ticket->applyTimeOperatorStartTicker->full_name }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if($ticket->status == \App\Constants\TicketConstant::Status_Closed && $ticket->applyTimeLabelEndTicket)
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between">
                                            <label for="" class="text-muted font-14 mb-2 d-block">
                                                مرحله پرونده در پایان تیکت:
                                            </label>
                                            <span
                                                class="fw-bold ">{{ $ticket->applyTimeLabelEndTicket->full_name }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if($ticket->status == \App\Constants\TicketConstant::Status_Closed && $ticket->applyTimeOperatorEndTicker)
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between">
                                            <label for="" class="text-muted font-14 mb-2 d-block">
                                                کارشناس پرونده در پایان تیکت:
                                            </label>
                                            <span
                                                class="fw-bold ">{{ $ticket->applyTimeOperatorEndTicker->full_name }}</span>
                                        </div>
                                    </div>
                                @endif

                                <div class="col-md-12 ">
                                    <div class="d-flex justify-content-between">
                                        <label for="" class="text-muted font-14 mb-2 d-block">
                                            اولویت:
                                        </label>
                                        @if($ticket->priority == \App\Constants\TicketConstant::Priority_High)
                                            <span class="fw-bold text-danger">{{ __($ticket->priority) }}</span>
                                        @elseif($ticket->priority == \App\Constants\TicketConstant::Priority_Low)
                                            <span class="fw-bold text-info">{{ __($ticket->priority) }}</span>
                                        @elseif($ticket->priority == \App\Constants\TicketConstant::Priority_Medium)
                                            <span class="fw-bold text-warning">{{ __($ticket->priority) }}</span>
                                        @else
                                            <span class="fw-bold text-muted">{{ __($ticket->priority) }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-start mb-2">
                                    <div class="form-check form-switch bg-white px-2 py-2 rounded-3" title='Toggle'
                                         style="max-height: 45px;">
                                        <input type="checkbox" class="form-check-input"
                                               style="margin-right: 0px !important;"
                                               id="is_notif_avalible"
                                               onchange="ChangeNotificationAvalibleTo(this);" {{ isset($current_operator) && $current_operator->is_notif_avalible == 1 ? 'checked=checked':'' }}/>
                                        <label class="form-check-label mb-0" for='switch'>
                                            دریافت نوتیفیکیشن
                                        </label>
                                        <span class="loadingNotification d-none"><x-spinner-15px color="text-primary"/></span>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-md-end mb-2">
                                    <div class="form-check form-switch bg-white px-2 py-2 rounded-3" title='Toggle'
                                         style="max-height: 45px;">

                                        <input type="checkbox" class="form-check-input"
                                               style="margin-right: 0px !important;"
                                               id="is_archive"
                                               onchange="ChangeArchiveTo(this);" {{ isset($current_operator) && $current_operator->is_archive == 1 ? 'checked=checked':'' }}/>

                                        <label class="form-check-label  mb-0" for='switch'>
                                            آرشیو تیکت
                                        </label>
                                        <span class="loadingArchive d-none"><x-spinner-15px
                                                color="text-primary"/></span>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-start">
                                    <div class="form-check form-switch bg-white px-2 py-2 rounded-3" title='Toggle'
                                         style="max-height: 45px;">
                                        <input type="checkbox" class="form-check-input"
                                               style="margin-right: 0px !important;"
                                               id="client_can_send_file"
                                               onchange="ChangeClientCanSendFile(this);" {{ $ticket->client_can_send_file == 1 ? 'checked=checked':'' }}/>
                                        <label class="form-check-label  mb-0" for='switch'>
                                            ارسال فایل از سمت کاربر
                                        </label>
                                        <span class="loadingClientCanSendFile d-none"><x-spinner-15px
                                                color="text-primary"/></span>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex justify-content-md-end mb-2">
                                    <div class="form-check form-switch bg-white px-2 py-2 rounded-3" title='Toggle'
                                         style="max-height: 45px;">

                                        <input type="checkbox" class="form-check-input"
                                               style="margin-right: 0px !important;"
                                               id="is_pin"
                                               onchange="PinTicket(this);" {{ isset($current_operator) && $current_operator->is_pin == 1 ? 'checked=checked':'' }}/>
                                        <label class="form-check-label  mb-0" for='switch'>
                                            پین کردن تیکت
                                        </label>
                                        <span class="loadingIsPin d-none"><x-spinner-15px
                                                color="text-primary"/></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <div class="btn-group w-100">
                                    <a href="javascript:void(0)" type="button"
                                       class="btn   d-flex justify-content-between w-100 dropdown-toggle py-2"
                                       style="background: #294DB60F"
                                       data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <div class="text-right">
                                            <span class="d-block w-100 text-right font-12" style="color: #294DB64D;">وضعیت تیکت</span>
                                            <span class="d-block w-100 text-right text-primary" id="TicketStatusText">
                                                 @if($ticket->status == \App\Constants\TicketConstant::Status_Closed)
                                                    بسته شده
                                                @elseif($ticket->status == \App\Constants\TicketConstant::Status_Answered)
                                                    در انتظار پاسخ کلاینت
                                                @elseif($ticket->status == \App\Constants\TicketConstant::Status_Waiting)
                                                    در انتظار پاسخ ویزاپیک
                                                @endif
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="loadingChangeStatus d-none"><x-spinner-15px
                                                    color="text-primary"/></span>
                                            <img src="{{ asset('assets/panel/images/export-blue.png') }}" alt="">
                                        </div>
                                    </a>
                                    <div class="dropdown-menu">
                                        @hasrole('superAdmin')
                                        @foreach(\App\Constants\TicketConstant::Status as $status)
                                            <a class="dropdown-item"
                                               href="javascript:void(0);"
                                               onclick="ChangeStatusTo(this)"
                                               data-status="{{$status}}">
                                                @if($status == \App\Constants\TicketConstant::Status_Closed)
                                                    بسته شد
                                                @elseif($status == \App\Constants\TicketConstant::Status_Answered)
                                                    در انتظار پاسخ کلاینت
                                                @elseif($status == \App\Constants\TicketConstant::Status_Waiting)
                                                    در انتظار پاسخ ویزاپیک
                                                @endif
                                            </a>
                                        @endforeach
                                        @endhasrole
                                        <a class="dropdown-item  @hasrole('superAdmin') d-none @endhasrole"
                                           href="javascript:void(0);"
                                           onclick="ChangeStatusTo(this)"
                                           data-status="{{\App\Constants\TicketConstant::Status_Closed}}">
                                            بسته شد
                                        </a>
                                        {{--                                        @endrole--}}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="w-100">
                                    <a href="javascript:void(0)" type="button"
                                       class="btn d-flex justify-content-between w-100 dropdown-toggle py-2"
                                       style="background: #EC78290F"
                                       data-bs-target="#ticketAssignModal" data-bs-toggle="modal"
                                    >
                                        <div class="text-right justify-content-start ">
                                            <span class="d-block text-right font-12" style="color: #EC78294D;text-align: right;">تخصیص تیکت</span>
                                            <span class="d-flex gap-1 text-right text-wrap flex-wrap justify-content-start" style="color:#EC7829;">
                                                @if(isset($assignTicketTo) && sizeof($assignTicketTo) > 0)
                                                    @foreach($assignTicketTo as $assignTo)
                                                        <span>
                                                            {{ $assignTo->to_user->full_name . ($loop->last?'':', ') }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                    به: ...
                                                @endif
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-start">
                                            <img src="{{ asset('assets/panel/images/export-orange.png') }}" alt="">
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <div class="card">
                    <div class="card-body active" id="headingNine">
                        <h5 class="m-0 position-relative">
                            <div class="d-flex align-items-start justify-content-between">
                                <a class="custom-accordion-title text-reset d-block" data-bs-toggle="collapse"
                                   href="#collapseNine" aria-expanded="true" aria-controls="collapseNine">
                                    {{ __('Attachments file') }}
                                    <i class="mdi mdi-chevron-down accordion-arrow"></i>
                                </a>
                                <span class="bg-soft-warning text-warning badge font-14"
                                      id="AttachmentsFileListCount"></span>
                            </div>
                        </h5>
                    </div>

                    <div id="collapseNine" class="collapse show " aria-labelledby="headingFour"
                         data-bs-parent="#custom-accordion-one" style="">
                        <div class="card-body">
                            <div id="AttachmentsFileList"></div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <p>توضیحات ادمین</p>
                        <div class="mb-2">
                            <div id="ticketSendAdminNoteBox" class="comment-area-box">
                                <div class="position-relative"
                                     style="border: 1px solid #E1E7EA;padding: 0 10px 28px;border-radius: 15px;">
                                    <textarea rows="5" class="form-control border-0 bg-white pb-1"
                                              id="contentAdminNote"
                                              style="line-height: 30px;background: #fff !important;border-bottom: 1px solid #E1E7EA !important;height: 103px"
                                              maxlength="1000"
                                              placeholder="توضیحات خود را بنویسید"></textarea>
                                </div>
                                <div class="p-2 d-flex justify-content-between align-items-center">
                                    <div></div>
                                    <button type="button" onclick="SendAdminNoteMessage(this);"
                                            class="btn btn-sm btn-primary">
                                        <i class="fa fa-plus"></i>
                                        ذخیره یاداشت
                                        <span class="loadingAdminNote d-none"><x-spinner-15px
                                                color="text-white"/></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="" id="TicketAdminNoteList" style="padding: 0px 0px;">

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body border-bottom border-light">
                        <form action="javascript:void(0);" id="ticketSendMessageBox" class="comment-area-box">
                            <div class="position-relative">
                                <textarea rows="7" class="form-control border-0 rounded-top froala-editor"
                                          id="content"
                                          placeholder="توضیحات خود را بنویسید"></textarea>
                            </div>
                            <div class="p-2 bg-white d-flex justify-content-between  gap-2 align-items-center">
                                <div id="fileAttachList"></div>
                                <div class="d-flex justify-content-end gap-2 align-items-center">
                                    <div class="d-sm-inline-block d-none">
                                        <a href="javascript:void(0)" title="به روز رسانی لیست"
                                           onclick="reloadingMessages();"
                                           class="btn btn-soft-primary btn-xs mb-0 py-1">
                                            <i class="mdi mdi-refresh"></i>
                                            <span class="reloadingMessages d-none"><x-spinner-15px
                                                    color="text-white"/></span>
                                        </a>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0)"
                                           data-bs-target="#ticketTemplateModal"
                                           data-bs-toggle="modal"
                                           class="btn btn-soft-primary btn-xs mb-0 py-1">
                                            <i class="mdi mdi-refresh"></i>
                                            <span class="d-sm-inline-block d-none">پیام‌های آماده</span>
                                        </a>
                                    </div>
                                    <div>
                                        <label class="btn btn-soft-primary btn-xs mb-0 py-1">
                                            <i class="mdi mdi-upload"></i>
                                            <span class="d-sm-inline-block d-none">آپلود فایل</span>
                                            <input type="file" name="file" multiple onchange="ShowFilesPreview(event)"
                                                   id="TicketChooseFile"
                                                   class="d-none TicketChooseFile">
                                        </label>
                                    </div>
                                    <button type="button" onclick="SendMessage(this);"
                                            class="btn btn-sm btn-primary">
                                        <i class="mdi mdi-send me-1"></i>{{ __("Send") }}
                                        <span class="loadingSendMessage d-none"><x-spinner-15px
                                                color="text-white"/></span>
                                        <span id="uploadProgressStatus" class="text-white px-1"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="conversation-list " data-simplebar="init">
                            <div id="TicketMessageList" style="padding: 0px 15px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('panel.ticket.ticketAssignModal')
        @include('panel.ticket.ticketCreateFileNoteModal')
        @include('panel.ticket.ticketTemplateModal')

        @endsection

        @push('css')
            <style>
                .line-after-to-bottom:after {
                    content: ' ';
                    position: absolute;
                    height: 17px;
                    width: 2px;
                    background: #98a6ad;
                    right: 3px;
                    bottom: -16px;
                }

                .messageSection .data-time-color {
                    color: #CED6DB;
                    transition: all ease 0.5s;
                }

                .messageSection .content-color {
                    color: #8499A6;
                    transition: all ease 0.5s;
                }

                .messageSection .content-color {
                    color: #3d444b;
                }

                .messageSection:hover .data-time-color {
                    color: #56595c
                }

                .messageSection .btn-download {
                    border: 1px dashed #E1E7EA;
                    border-radius: 15px;
                }

                .show-on-hover-item {
                    opacity: 0;
                    transition: all ease 0.5s;
                }

                .show-on-hover-main:hover .show-on-hover-item {
                    opacity: 1;
                }
            </style>
        @endpush

        @push('js')
            <script>
                let TicketShowParent = $("#TicketShowParent");
                let TicketSideBar = TicketShowParent.find("#TicketSideBar");
                let TicketMessageList = TicketShowParent.find("#TicketMessageList");
                let TicketAdminNoteList = TicketShowParent.find("#TicketAdminNoteList");
                let AttachmentsFileList = TicketShowParent.find("#AttachmentsFileList");
                let ticketSendMessageBox = TicketShowParent.find("#ticketSendMessageBox");
                let TicketID = {{$ticket->id}};
                const uploadProgressStatus = $('#uploadProgressStatus');

                // let AttachedFiles = null;

                function auto_grow(element) {
                    element.style.height = "auto";
                    element.style.height = (element.scrollHeight) + "px";
                }

                $(document).ready(function () {
                    getTicketMessages();
                    getTicketAdminNote();
                });

                setInterval(getTicketMessages, 15000);
                setInterval(getTicketAdminNote, 20000);

                function reloadingMessages() {
                    openLoading(true, 'reloadingMessages');
                    getTicketMessages();
                    getTicketAdminNote();
                }

                function getTicketAdminNote() {
                    let URL = `{{ url('/') }}/api/panel/v3/ticket-admin-note`;
                    let para = `&ticket_id=${TicketID}`
                    // TicketAdminNoteList.html(loadingHtml());
                    ajaxSender(URL, 'get', 'get', para, function (res) {
                        let data = res.data;
                        TicketAdminNoteList.html(GenerateRows(data));

                        function GenerateRows(data) {
                            if (data.length == 0) return '';
                            let row = ``;
                            data.map((item) => row += GenerateRow(item));
                            return row;

                            function GenerateRow(data) {
                                return `<div class="rounded-3 p-2 mb-2" style="background: #F5F7F8">
                                <div style="white-space: pre-wrap" class="d-block mb-3">${data?.content}</div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex gap-1 justify-content-start align-items-center">
                                        <img src="${data?.user?.avatar_url}" class="avatar-xs rounded-circle" alt="${data?.user?.full_name}">
                                        <span>${data?.user?.full_name}</span>
                                    </div>
                                    <div class="d-flex gap-1 justify-content-end align-items-center">
                                        <span>${data?.created_at}</span>
                                        <span>-</span>
                                        <span>${data?.created_at_time}</span>
                                    </div>
                                </div>
                            </div>`;
                            }

                        }
                    });
                }

                function getTicketMessages() {
                    let URL = `{{ url('/') }}/api/panel/v3/tickets/${TicketID}?_t=${Math.random() * (9999 - 1111) + 1111}`;
                    ajaxSender(URL, 'get', 'get', '', function (res) {
                        let data = res.data;
                        let files = data.filter((item) => item.files != null);
                        TicketMessageList.html(GenerateRows(data));
                        AttachmentsFileList.html(GenerateAttachmentsFileRows(files));
                        openLoading(false, 'reloadingMessages');

                        function GenerateAttachmentsFileRows(data) {
                            let counter = 0;
                            if (data.length == 0) return '';
                            let row = ``;
                            $.each(data, function (Messagekey, MessageValue) {
                                $.each(MessageValue.files, function (fileKey, fileValue) {
                                    counter++;
                                    row += `
                            <div class="card mb-1 shadow-none border">
                                <div class="p-2">
                                    <div class="row align-items-center">
                                        <div class="mb-1">
                                            <img src="${MessageValue?.user?.avatar_url}" alt="" class="img-fluid avatar-xs rounded">
                                            <span class="font-12 text-muted fw-400">${MessageValue.user.full_name}</span>
                                        </div>
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <div class="avatar-sm" style="width: 75px;">
                                                <span class="avatar-title badge-soft-primary text-primary rounded">
                                                    ${fileValue.type}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col ps-0">
                                            <a href="${fileValue?.show_url}" class="text-muted fw-bold file_attachments_text_style">
                                                ${fileValue?.show_url}
                                            </a>
                                            <span class="d-block font-10 text-muted ${MessageValue.role == 'support' ? ' text-end ' : ' text-start'}">${MessageValue?.created_at} - ${MessageValue?.created_at_time}</span>
                                        </div>
                                        <div class="col-auto">
                                            <!-- Button -->
                                            <a href="javascript:void(0);"
                                                onclick="openWindow('${fileValue?.show_url}')"
                                                class="btn btn-link font-16 text-muted d-block">
                                                <i class="dripicons-download"></i>
                                            </a>
                                            <span>(${fileValue.size})</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `
                                });
                            });
                            $("#AttachmentsFileListCount").html(counter);

                            return row;
                        }

                        function GenerateRows(data) {
                            if (data.length == 0) return '';
                            let row = ``;
                            data.map((item) => row += GenerateRow(item));
                            return row;

                            function GenerateRow(data) {

                                return `
                               <div class="messageSection show-on-hover-main d-flex  ${data.role == 'support' ? 'justify-content-start' : 'justify-content-end'}">
                                    <div class="col-md-8 px-3 py-2 mb-2 rounded-3 overflow-hidden" style="background: ${data.role == 'support' ? '#F2FCF5' : '#F2F4FB'}">
                            <div class="d-flex align-items-center justify-content-between mb-2 gap-1">
                                <div>
                                    <img src="${data?.user?.avatar_url}" title="${data.user.full_name}" alt="${data.user.full_name}" class="img-fluid avatar-sm rounded-circle">
                                    <span class="font-12 text-muted fw-400">${data.user.full_name}</span>
                                </div>
                                <div class="show-on-hover-item"><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#ticketCreateFileNoteModal" class="font-12" data-ticket_id="${data.id}">
ارسال به فایل‌نوت
</a></div>
                            </div>
                            <div class="mb-3" style="white-space: pre-wrap">${data?.content}</div>
                            ${data.files != null ? generateFiles(data.files) : ''}
                            <div class="d-flex justify-content-end gap-1 font-11 data-time-color" style="">


                                    <a class="cursor-pointer ${(data?.role == 'client' ? 'd-none' : '')}" href="javascript:void(0)" data-id="${data?.id}" onclick="DeleteMessage(this)">
                                                <i class="fa fa-trash-alt"></i>
                                            </a>


                                <span>${data?.created_at_time_jalali}</span>
                                    <span>-</span>
                                    <span>${data?.created_at_jalali}</span>
                                    <span>${data.is_read == 1
                                    ? `<i class="fas fa-check-double text-success"></i>`
                                    : `<i class="far fa-clock text-info"></i>`}</span>

                            </div>
                        </div>
                            </div>
                            `;


                                function generateFiles(data) {
                                    if (data.length == 0) return '';
                                    let row = ``;
                                    data.map((item) => row += generateFile(item));
                                    return row;

                                    function generateFile(data) {
                                        let icon = ``;
                                        if (data?.type == "image") {
                                            icon = `{{ asset('assets/panel/images/jpg.png') }}`
                                        } else if (data?.type == "pdf") {
                                            icon = `{{ asset('assets/panel/images/pdf.png') }}`
                                        } else if (data?.type == "doc") {
                                            icon = `{{ asset('assets/panel/images/doc.png') }}`
                                        } else if (data?.type == "video") {
                                            icon = `{{ asset('assets/panel/images/media.png') }}`
                                        } else if (data?.type == "audio") {
                                            icon = `{{ asset('assets/panel/images/mp3.png') }}`
                                        }
                                        return ` <div class="mb-2 bg-white p-2 rounded-3">
                               <div class="d-flex justify-content-between align-items-center ">
                                    <div class="d-flex justify-content-start gap-2 align-items-center">
                                        <img src="${icon}" style="width:24px;height:24px" alt="">
                                        <div class="d-flex justify-content-start  align-items-center">
                                            <span class="file_attachments_text_style_2">${data?.name}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2  align-items-center">
                                        <span>(${data.size})</span>
                                        <a href="javascript:void(0);" target="_blank"
                                                onclick="openWindow('${data?.show_url}')" class="rounded-3 btn-download px-2 d-flex align-items-center justify-content-center gap-1">
                                            <img src="{{ asset('assets/panel/images/download-icon.png') }}" style="width: 18px;height: 18px;" alt="">
                                            <span class="text-dark">دانلود</span>
                                        </a>
                                    </div>
                                </div>
                            </div>`;

                                    }

                                }


                            }

                        }
                    });
                }

                function SendMessage() {

                    let ticketMessage = $(ticketSendMessageBox).find("textarea#content").val();
                    if (ticketMessage == null || ticketMessage == '') return false;
                    openLoading(true, 'loadingSendMessage');
                    let fd = new FormData();
                    fd.append('user_id', `{{ auth()->user()->id }}`);
                    fd.append('ticket_id', TicketID);
                    fd.append('role', 'support');
                    fd.append('content', ticketMessage);
                    fd.append('_method', "POST");
                    fd.append('_token', "{{ csrf_token() }}");
                    let files = $('#TicketChooseFile')[0].files;
                    if (files.length > 0) {
                        for (i = 0; i < files.length; i++) {
                            fd.append(`file[]`, files[i]);
                        }
                        fd.append('file_number', files.length);
                    }

                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/ticket-messages`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        xhr: function () {
                            let xhr = new window.XMLHttpRequest();
                            xhr.upload.addEventListener("progress", function (evt) {
                                if (evt.lengthComputable) {
                                    let percentComplete = (evt.loaded / evt.total) * 100;
                                    uploadProgressStatus.html(Math.round(percentComplete) + '%')
                                    if (percentComplete === 100) {
                                        uploadProgressStatus.html('');
                                    }
                                }
                            }, false);
                            return xhr;
                        },
                        success: function (response) {
                            openLoading(false, 'loadingSendMessage');
                            $(ticketSendMessageBox).find("textarea#content").val('')
                            TicketShowParent.find('#fileAttachList').html('');
                            TicketSideBar.find('#TicketStatusText').html('پاسخ داده شده');
                            resetFormById('ticketSendMessageBox');
                            getTicketMessages();
                        },
                        error: function (data) {
                            openLoading(false, 'loadingSendMessage');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });
                }

                function SendAdminNoteMessage() {
                    let ticketMessage = ConvertLinkToHyperlinks($(TicketSideBar).find("textarea#contentAdminNote").val())
                    if (ticketMessage == null || ticketMessage == '') return false;
                    openLoading(true, 'loadingAdminNote');
                    let fd = new FormData();
                    fd.append('user_id', `{{ auth()->user()->id }}`);
                    fd.append('ticket_id', TicketID);
                    fd.append('content', ticketMessage);
                    fd.append('_method', "POST");
                    fd.append('_token', "{{ csrf_token() }}");
                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/ticket-admin-note`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            openLoading(false, 'loadingAdminNote');
                            $(TicketSideBar).find("textarea#contentAdminNote").val('')
                            getTicketAdminNote();
                        },
                        error: function (data) {
                            openLoading(false, 'loadingAdminNote');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });

                }

                function ConvertLinkToHyperlinks(content) {
                    const urlRegex = /(((https?:\/\/)|(www\.))[^\s]+)/g;
                    const detectURL = content.match(urlRegex);
                    let resultPost = content;
                    if (detectURL) {
                        detectURL.forEach(url => {
                            resultPost = resultPost.replace(url, '<a target="_blank" href= "' + url + '" role="link" rel="nofollow" > ' + url.trim() + '</a>')
                        })
                    }
                    return resultPost;
                }


                function ChangeStatusTo(object) {
                    let status = $(object).attr('data-status');
                    openLoading(true, 'loadingChangeStatus');
                    let fd = new FormData();
                    fd.append('ticket_id', TicketID);
                    fd.append('status', status);
                    fd.append('type', 'status');
                    fd.append('_method', "PATCH");
                    fd.append('_token', "{{ csrf_token() }}");
                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/tickets/${TicketID}`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            let data = response.data;
                            TicketShowParent.find("#TicketStatusText").html(data.status_translate);
                            openLoading(false, 'loadingChangeStatus');
                            flash("{{ __("Update successfully") }}", 'success');
                        },
                        error: function (data) {
                            openLoading(false, 'loadingChangeStatus');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });
                }

                function ChangeArchiveTo() {
                    let is_archive = $("input#is_archive").is(":checked");
                    openLoading(true, 'loadingArchive');
                    let fd = new FormData();
                    fd.append('ticket_id', TicketID);
                    fd.append('is_archive', is_archive ? 1 : 0);
                    fd.append('type', 'is_archive');
                    fd.append('_method', "PATCH");
                    fd.append('_token', "{{ csrf_token() }}");
                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/tickets/${TicketID}`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            openLoading(false, 'loadingArchive');
                            flash("{{ __("Update successfully") }}", 'success');
                        },
                        error: function (data) {
                            openLoading(false, 'loadingArchive');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });
                }
                function PinTicket() {
                    let is_pin = $("input#is_pin").is(":checked");
                    openLoading(true, 'loadingIsPin');
                    let fd = new FormData();
                    fd.append('ticket_id', TicketID);
                    fd.append('is_pin', is_pin ? 1 : 0);
                    fd.append('type', 'is_pin');
                    fd.append('_method', "PATCH");
                    fd.append('_token', "{{ csrf_token() }}");
                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/tickets/${TicketID}`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            openLoading(false, 'loadingIsPin');
                            flash("{{ __("Update successfully") }}", 'success');
                        },
                        error: function (data) {
                            openLoading(false, 'loadingIsPin');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });
                }

                function ChangeNotificationAvalibleTo() {
                    let is_notif_avalible = $("input#is_notif_avalible").is(":checked");
                    openLoading(true, 'loadingNotification');
                    let fd = new FormData();
                    fd.append('ticket_id', TicketID);
                    fd.append('is_notif_avalible', is_notif_avalible ? 1 : 0);
                    fd.append('type', 'is_notif_avalible');
                    fd.append('_method', "PATCH");
                    fd.append('_token', "{{ csrf_token() }}");
                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/tickets/${TicketID}`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            openLoading(false, 'loadingNotification');
                            flash("{{ __("Update successfully") }}", 'success');
                        },
                        error: function (data) {
                            openLoading(false, 'loadingNotification');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });
                }

                function ChangeClientCanSendFile() {
                    let client_can_send_file = $("input#client_can_send_file").is(":checked");
                    openLoading(true, 'loadingClientCanSendFile');
                    let fd = new FormData();
                    fd.append('ticket_id', TicketID);
                    fd.append('client_can_send_file', client_can_send_file ? 1 : 0);
                    fd.append('type', 'client_can_send_file');
                    fd.append('_method', "PATCH");
                    fd.append('_token', "{{ csrf_token() }}");
                    $.ajax({
                        url: `{{ url('/') }}/api/panel/v3/tickets/${TicketID}`,
                        type: 'post',
                        data: fd,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            openLoading(false, 'loadingClientCanSendFile');
                            flash("{{ __("Update successfully") }}", 'success');
                        },
                        error: function (data) {
                            openLoading(false, 'loadingClientCanSendFile');
                            $.each(data.responseJSON.errors, function (key, value) {
                                flash(value[0], 'error');
                            });
                        },
                    });
                }

                function ShowFilesPreview(event) {
                    let AttachedFiles = event.target.files;
                    if (AttachedFiles.length === 0) return false;
                    let rows = '';
                    for (i = 0; i < AttachedFiles.length; i++) {
                        let item = AttachedFiles[i];
                        let sizeInKb = item.size / 1024;
                        if (sizeInKb > 1024) {
                            sizeInKb = `${(sizeInKb / 1024).toFixed(2)}mb`;
                        } else {
                            sizeInKb = `${sizeInKb.toFixed(2)}kb`;
                        }
                        rows += `<span class="d-block mb-1" dir="rtl">${item.name}-(${sizeInKb})</span>`;

                        {{--<a href="javascript:void(0);" onclick="deleteAttachedFile(this)" data-index="${i}" alt="{{ __("Delete") }}" data-name="${item.name}" class="badge rounded-circle border border-danger">x</a>--}}
                    }
                    TicketShowParent.find('#fileAttachList').html(rows);
                }

                function DeleteMessage(object) {
                    $.confirm({
                        title: '{{__("Delete this item?")}}', content: '', buttons: {
                            confirm: {
                                btnClass: 'btn-danger',
                                text: '{{ __("Delete") }}',
                                action: function () {
                                    let URL = `{{ url('/') }}/api/panel/v3/ticket-messages/${$(object).attr('data-id')}`;
                                    ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                        getTicketMessages(1);
                                    });
                                }
                            },
                            cancel: {
                                btnClass: 'btn-light',
                                text: '{{ __("No") }}',
                                action: function () {
                                },
                            }
                        }
                    });
                }
            </script>
    @endpush
