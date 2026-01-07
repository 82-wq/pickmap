@extends(panelBladeType(), ["page_title"=> __('Chat')])


@push('css')
    <style>
        .chat-input:focus {
            outline: none !important;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Chat') ,
        ])@endcomponent
        <div class="row">
            <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">
                <div class="card">
                    <div class="card-body">

                        <div class="d-flex align-items-start mb-3">
                            <img src="{{ auth()->user() }}" class="me-2 rounded-circle" height="42"
                                 width="42"
                                 alt="Brandon Smith">
                            <div class="w-100">
                                <h5 class="mt-0 mb-0 font-15">
                                    <a href="#" class="text-reset">{{ auth()->user()->full_name }}</a>
                                </h5>
                                <p class="mt-1 mb-0 text-muted font-14">
                                    <small class="mdi mdi-circle text-success"></small>{{ __("Online") }}
                                </p>
                            </div>
                        </div>

                        <!-- start search box -->
                        <form class="search-bar mb-3 bg-light border border-soft-secondary rounded-3">
                            <div class="position-relative ps-3 pe-2">
                                <input type="text"
                                       class="js-filter-input chat-input bg-transparent border-0 outline-0 w-100"
                                       placeholder="{{ __("Client name") }} ...">
                                <span class="mdi mdi-magnify fs-3 position-absolute top-20 start-10"></span>
                            </div>
                        </form>
                        <!-- end search box -->

                        <h6 class="font-13 text-muted text-uppercase mb-2">
                            <i class="fe-users"></i>
                            {{ __("Contacts") }}
                        </h6>

                        <!-- users -->
                        <div class="row">
                            <div class="col">
                                <div data-simplebar style="max-height: 520px;">
                                    <div class="js-box-content" id="contact-list"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-9 col-lg-8 col-md-8 col-sm-6">
                <div class="card" id="chat-box">
                    <div class="card-body py-2 px-3 border-bottom border-light">
                        <div class="row justify-content-between py-1">
                            <div class="col-sm-7">
                                <div class="d-flex align-items-start ">
                                    <img src="{{ asset('assets/panel/images/chat.gif') }}" id="user_avatar"
                                         class="me-2 rounded-circle" width="32" height="32" alt="...">
                                    <div>
                                        <h5 class="mt-0 mb-0 font-15">
                                            <a href="#" class="text-reset" id="user_full_name"></a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div id="tooltips-container">
                                    <a href="javascript: void(0);" id="user_mobile_number"
                                       class="text-reset font-19 py-1 px-2 d-inline-block">
                                        <i class="fe-phone-call" data-bs-container="#tooltips-container"
                                           data-bs-toggle="tooltip" data-bs-placement="top" title="Voice Call"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="min-height: 645px;">
                        <ul class="conversation-list" id="chat_list" data-simplebar
                            style="min-height: 480px;max-height: 480px;overflow-y: scroll">
                            <img src="{{ asset('assets/panel/images/chat.gif') }}" alt="" class="d-block m-auto w-50">
                        </ul>

                        <div class="row d-none" id="chatFormBox">
                            <div class="col">
                                <div class="mt-2 bg-light p-3 rounded">
                                    <form id="chat-form" class="formAjax"
                                          enctype="multipart/form-data"
                                          data-form-reset="true"
                                          data-reload-function="true"
                                          data-function-name="getChat"
                                          data-function-run-delay="0"
                                          method="post"
                                          action="{{ route('chats.store') }}" id="chat-form">
                                        @csrf
                                        @method('POST')
                                        <input type="hidden" name="user_id" class="message_user_id">
                                        <input type="file"
                                               style="visibility: hidden;"
                                               name="image"
                                               onchange="uploadFile();"
                                               id="chatChooseFile">
                                        <div class="row">
                                            <div class="col mb-2 mb-sm-0">
                                                <textarea
                                                    rows="5"
                                                    type="text"
                                                    name="content"
                                                    id="chat-content"
                                                    class="form-control border-0 rounded-3" required
                                                    placeholder="{{ __("Enter your text (ENTER -> send, SHIFT+ENTER -> break line)") }}">
                                                </textarea>
                                            </div>
                                            <div class="col-sm-auto">
                                                <div class="btn-group">

                                                    <a href="#" class="btn btn-secondary"
                                                       onclick="$('input#chatChooseFile').click();">
                                                        <i class="fe-paperclip"></i>
                                                    </a>
                                                    <button type="submit" class="btn btn-success chat-send w-100">
                                                        <i class="fe-send"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <!-- end col -->
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <p id="chat_result_message" class="m-auto"></p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('assets/panel/libs/mustache/mustache.min.js') }}"></script>
    <script id="contact_list_template" type="text/template">
        <a href="javascript:void(@{{ user_id }})" onclick="loadChat(@{{ user_id }})"
           class="text-body js-box-content-item"
           data-fa="@{{ full_name }}" data-en="@{{ full_name }}" data-search="@{{ search_name }}">
            <div class="d-flex align-items-start p-2">
                <img src="@{{ avatar_url }}" class="me-2 rounded-circle" height="42" width="42" alt=""/>
                <div class="w-100">
                    <h5 class="mt-0 mb-0 font-14">
                        <span class="float-end text-muted fw-normal font-12">
                            @{{#last_chat_message.time}}
                                @{{ last_chat_message.time }}
                            @{{/last_chat_message.time}}
                        </span>
                        <span class="userName">@{{ full_name }}</span>
                    </h5>
                    <p class="mt-1 mb-0 text-muted font-14">
                        <span class="w-25 float-end text-end">
                             @{{#chat_count}}
                                <span class="badge badge-soft-danger">@{{ chat_count }}</span>
                             @{{/chat_count}}
                        </span>
                        <span class="w-75">
                            @{{#last_chat_message.short_content}}
                                @{{ last_chat_message.short_content }}
                            @{{/last_chat_message.short_content}}
                        </span>
                    </p>
                </div>
            </div>
        </a>
    </script>
    <script id="chat_row_template" type="text/template">
        <li class="clearfix @{{#is_support}} @{{/is_support}} @{{^is_support}} odd  @{{/is_support}}">
            <div class="chat-avatar">
                <img src="@{{  sender.avatar_url  }}" alt="@{{ sender.full_name }}" class="rounded rounded-circle"
                     width="32px" height="32px"/>
                <i>@{{ time }}</i>
            </div>
            <div class="conversation-text">
                <div class="text-wrap">
                    <i>@{{ sender.full_name }} @{{ date }}</i>
                    <p>@{{ content }}</p>
                    <p></p>
                </div>
            </div>
        </li>
    </script>
    <script>
        let chatForm;
        let user_id = "{{ request()->get('id',0) }}";
        const chatParent = $("#chat-box");
        const chat_result_message = $("#chat_result_message");

        $(document).ready(function () {
            chatForm = document.getElementById('chat-form')
            getContactList();
            if (user_id !== 0) {
                loadChat(user_id)
            }

            $("#chat-content").keypress(function (e) {
                if(e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    $(this).closest("form").submit();
                }
            });
        });

        function loadChat(userId) {
            user_id = userId;
            $(chatParent).find("#chat_list").html(loadingGif());
            delayToRun(function () {
                getChat();
            }, 0);
            $("#chatFormBox").removeClass('d-none').removeAttr('style');
        }

        function getChat() {
            const fullPath = "{{ route('chats.show', ':path') }}";
            const fullUrl = fullPath.replace(':path', user_id);
            ajaxSender(fullUrl, 'get', 'get', '', function (response) {
                const data = response.data;
                $(chatParent).find("#user_id").val(data.id);
                $(".message_user_id").val(data.id);
                $(chatParent).find("#user_avatar").attr('src', data.avatar_url);
                $(chatParent).find("#user_full_name").html(data.full_name);
                $(chatParent).find("#user_mobile_number").attr('href', 'tel:' + data.country_code + data.mobile);
                $(chatParent).find("#chat_list").html(generateChatList(data.chat_list));

                //scroll down of chat list
                var objDiv = document.getElementById("chat_list");
                objDiv.scrollTop = objDiv.scrollHeight;
                getChatCount();
                $("#chat-content").val('');
            });
        }


        function generateChatList(data) {
            let box = '';
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    box += '<li class="clearfix ' + (value.is_support ? ' odd ' : '') + '">';
                    box += '<div class="chat-avatar">';
                    box += '<img src="' + value.sender.avatar_url + '" alt="' + value.sender.full_name + '" class="rounded rounded-circle" width="40px" height="40px"/>';
                    box += '<i class="d-none">' + value.time + '</i>';
                    box += '</div>';

                    box += '<div class="conversation-text">';
                    box += '<div class="ctext-wrap">';
                    box += '<i>' + value.sender.full_name + '</i>';
                    if (value.type == "image") {

                        $('<img src="' + value.content + '" />').on('load', function () {
                            console.log('image: ' + value.content);
                        });
                        box += '<img src="' + value.content + '" alt="image" class="w-75 d-block m-auto" />';
                    } else {
                        box += '<p>' + value.content + '</p>';
                    }
                    box += '<p class="d-block m-0 ltr text-end pt-2">' + value.date + ' ' + value.time + '</p>';
                    box += '</div>';
                    box += '</div>';
                    box += '</li>';
                });
            } else {
                box = '<img src="{{ asset('assets/panel/images/chat.gif') }}" alt="" class="d-block m-auto w-50">'
            }

            return box;
        }


        function searchInList() {
            var filter = input.value.toUpperCase();
            var lis = document.getElementsByTagName('li');
            for (var i = 0; i < lis.length; i++) {
                var name = lis[i].getElementsByClassName('name')[0].innerHTML;
                if (name.toUpperCase().indexOf(filter) == 0)
                    lis[i].style.display = 'list-item';
                else
                    lis[i].style.display = 'none';
            }
        }


        function getContactList() {
            ajaxSender("{{ route('chats.index') }}", 'get', 'get', '', function (response) {
                $("#contact-list").html(generateMustacheList(response.data.chat_list, 'contact_list_template'));
            });
        }


        function generateMustacheList(data, templateId) {
            var template = $('#' + templateId).html();
            var box = '';
            if (data.length > 0) {
                $.each(data, function (key, value) {
                        box += Mustache.render(template, value);
                    }
                );
            } else {
                box = '<img src="{{ asset('assets/panel/images/chat.gif') }}" alt="" class="d-block m-auto">'
            }

            return box;
        }


        function performClick(elemId) {
            var elem = document.getElementById(elemId);
            if (elem && document.createEvent) {
                var evt = document.createEvent("MouseEvents");
                evt.initEvent("click", true, false);
                elem.dispatchEvent(evt);
            }
        }


        function uploadFile() {
            chat_result_message.html('{{ __("Sending ...") }}');
            var fd = new FormData();
            var files = $('#chatChooseFile')[0].files;

            // Check file selected or not
            if (files.length > 0) {
                fd.append('image', files[0]);
                fd.append('user_id', $(".message_user_id").val());
                $.ajax({
                    url: '{{ route('chats.store') }}',
                    type: 'post',
                    data: fd,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        chat_result_message.html('');

                        getChat();

                    },
                });
            }
        }


        function getChatCount() {
            ajaxSender('{{ url('chats/create') }}', 'get', 'get', null, function (response) {
                chat_counter.innerHTML = response.data.chat_count;
                getContactList();
            });
        }
    </script>

@endpush
