<li class="dropdown notification-list topbar-dropdown d-xs-none">
    <a class="nav-link dropdown-toggle waves-effect waves-light" href="{{route('chats.index') }}">
        <i class="mdi mdi-chat font-22"></i>
        <span class="badge bg-danger rounded-circle noti-icon-badge" style="padding: 5px 6px 2px"
              id="chat_counter">0</span>
    </a>
    {{--    <div class="dropdown-menu dropdown-menu-end dropdown-lg" style="">--}}
    {{--        <div class="dropdown-item noti-title">--}}
    {{--            <h5 class="m-0">--}}
    {{--                {{ __("Chats") }}--}}
    {{--            </h5>--}}
    {{--        </div>--}}
    {{--        <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: auto; min-height: 350px; height: 350px">--}}
    {{--            <div class="slimscroll noti-scroll" style="overflow: hidden; width: auto; min-height: 350px;" id="chat_content"></div>--}}
    {{--        </div>--}}
    {{--        <a href="{{ route('chats.index') }}" class="dropdown-item text-center text-primary notify-item notify-all">--}}
    {{--            {{ __("View all") }}--}}
    {{--        </a>--}}
    {{--    </div>--}}
</li>

@push('js')
    <script>
        let chat_counter = document.getElementById('chat_counter');
        let chat_content = document.getElementById('chat_content');

        $(document).ready(function () {
            getChatList();
        });

        function getChatList() {
            ajaxSender('{{ url('chats/create') }}', 'get', 'get', null, function (response) {
                chat_counter.innerHTML = response.data.chat_count;
                // chat_content.innerHTML = chatGenerate(response.data.chat_list);
            });
        }

        {{--function chatGenerate(data) {--}}
        {{--    let item = '';--}}
        {{--    $.each(data, function (key, value) {--}}
        {{--        let jj = '<a href="{{ route('chats.index') }}/' + value.user.id + '" class="dropdown-item notify-item active">';--}}
        {{--        jj += '<div class="notify-icon">';--}}
        {{--        jj += '<img src="' + value.user.avatar_url + '" class="img-fluid rounded-circle" style="width: 50px;height: 50px" alt="' + value.user.full_name + '">';--}}
        {{--        jj += '</div>';--}}
        {{--        jj += '<p class="notify-details">' + value.user.full_name + '</p>';--}}
        {{--        if (value.type === 'text') {--}}
        {{--            jj += '<p class="text-muted mb-0 user-msg"><small>' + value.content + '</small></p>';--}}
        {{--        } else {--}}
        {{--            jj += '<p class="text-muted mb-0 user-msg"><small>{{ __("File Send") }}</small></p>';--}}
        {{--        }--}}
        {{--        jj += '</a>';--}}
        {{--        item += jj;--}}
        {{--    });--}}
        {{--    return item;--}}
        {{--}--}}

        let intervalId = window.setInterval(function () {
            getChatList();
        }, 100000);
    </script>
@endpush

