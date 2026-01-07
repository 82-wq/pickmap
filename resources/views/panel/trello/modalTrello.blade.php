@push('css')
    <style>
        .transform-select-label{transform: translate(0px, 39px) !important;}
    </style>
@endpush
<div class="container">
    <div class="row mb-3">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-6">
                        <span>
                            {{ __("People who worked on this case") }}:
                        </span>
                    <div class="project-members d-inline-block mx-2">
                        <div class="avatar-group">
                            @if(isset($expert) && !empty($expert['list'][0]))
                                @foreach($expert['list'] as $ex)
                                    <a href="#" class="avatar-group-item" data-toggle="tooltip" data-placement="top" title="{{$ex['full_name']}}" data-original-title="{{$ex['full_name']}}">
                                        <img src="{{$ex['avatar_url']}}" class="rounded-circle avatar-sm" alt="{{$ex['full_name']}}">
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="float-right">
                        <div class="btn-group dropdown mt-1 show float-left">
                            @if(isset($labels) && $labels['selected'] != null)
                                <button type="button"
                                        style="min-width:450px;background: {{ $labels['selected']['bg_color'] }};color: {{ $labels['selected']['text_color'] }};direction: {{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }};"
                                        class="btn waves-effect waves-light">
                                    {{ $labels['selected'] != null ? $labels['selected']['name'] : __("Unknown") }}
                                </button>
                            @else
                                <button type="button"
                                        class="btn btn-primary waves-effect waves-light " style="direction: rtl;">
                                    {{ __("Unknown") }}
                                </button>
                            @endif

                            <div class="btn-group dropstart">
                                <div class="btn-group">
                                    <div class="dropstart" role="group">
                                        <button type="button" class="btn btn-light dropdown-toggle dropdown-toggle-split waves-effect waves-light" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="mdi mdi-chevron-down"></i></button>
                                        <div class="dropdown-menu transform-select-label" style="position: absolute; will-change: transform; top: 39px; right:  0;transform: translate(0px, 39px) !important;">
                                            @if(isset($labels) && !empty($labels['list'][0]))
                                                @foreach($labels['list'] as $label)
                                                    <a href="javascript:void(0);" onclick="sendTrelloLabel(this,{{ $label['id'] }});"
                                                       style="background: {{ $label['bg_color'] }};color: {{ $label['text_color'] }};direction: {{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }};"
                                                       data-text-color="{{ $label['text_color'] }}"
                                                       data-bg-color="{{ $label['bg_color'] }}"
                                                       data-text="{{ $label['name'] }}"
                                                       class="dropdown-item">
                                                        {{ $label['name'] }}
                                                        @if($label['is_check'])<i class='fe-check'></i>@endif
                                                    </a>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
{{--    @if(isset($steps) && !empty($steps['list'][0]))--}}
{{--        <div class="row mb-3">--}}
{{--            <div class="col-sm-12">--}}
{{--                <p class=" d-block text-left mb-2 px-2 font-18">--}}
{{--                    {{ __("The progress") }}--}}
{{--                </p>--}}
{{--            </div>--}}
{{--            <div class="col-sm-12">--}}
{{--                <div class="d-flex align-items-center">--}}
{{--                    <div class="col-sm-1">--}}
{{--                            <span class="text-center d-block m-auto align-content-between font-15">--}}
{{--                                {{ number_format($steps['calculations']['progress']) }}%--}}
{{--                            </span>--}}
{{--                    </div>--}}
{{--                    <div class="col-sm-11">--}}
{{--                        <div class="visa_process w-100 bg-light h-10px rounded-2">--}}
{{--                            <div class="bg-success h-10px rounded transition_50"--}}
{{--                                 id="trello_progress_bar"--}}
{{--                                 style="width: {{ $steps['calculations']['progress'] }}%; height: 10px">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}
{{--        <hr>--}}
{{--        <div class="row mb-3">--}}
{{--            <div class=" col-sm-12">--}}
{{--                <div id="accordion">--}}
{{--                    @foreach($steps['list'] as $k=>$parent)--}}
{{--                        <div class="card mb-0 ">--}}
{{--                            <div class="card-header mb-2 border-radius-1_5rem overflow-hidden shadow-sm border border-light bg-light p-0" id="heading{{ $k }}">--}}
{{--                                <h5 class="m-0">--}}
{{--                                    <a href="#collapse{{ $k }}" class="text-dark collapsed p-2 d-block" data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseOne">--}}
{{--                                        {{ $parent['name'] }}--}}
{{--                                    </a>--}}
{{--                                </h5>--}}
{{--                            </div>--}}
{{--                            <div id="collapse{{ $k }}" class="border-radius-1_5rem mb-2 overflow-hidden  collapse {{ $parent_id_show == $parent['id'] ? 'show' : '' }}" aria-labelledby="heading{{ $k }}" data-parent="#accordion">--}}
{{--                                <div class="card-body">--}}
{{--                                    @if(!empty($parent['children'][0]))--}}
{{--                                        @foreach($parent['children'] as $k=>$v)--}}
{{--                                            <div class="row p-2 trello_hover_item_bg_color">--}}
{{--                                                <div class="col-sm-9 ">--}}
{{--                                                    <div class="checkbox checkbox-primary cursor-pointer">--}}
{{--                                                        <input id="Trello_item_{{ $v['id'] }}" type="checkbox"--}}
{{--                                                               name="item"--}}
{{--                                                               value="{{ $v['is_check'] ? '1' : '0' }}"--}}
{{--                                                               {{ $v['is_check'] ? 'checked' : '' }}--}}
{{--                                                               onchange="sendTrelloItem(this,{{ $v['id'] }},{{ $parent['id'] }});">--}}
{{--                                                        <label for="Trello_item_{{$v['id']}}" id="Label_Trello_item_{{$v['id']}}" class="font-14 {{ $v['is_check'] ? 'checkedItem' : '' }} ">--}}
{{--                                                            {{ $v['name'] }}--}}
{{--                                                        </label>--}}
{{--                                                    </div>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-sm-3 text-center">--}}
{{--                                                    @if(!empty($v['expert']))--}}
{{--                                                    <span>{!! $v['expert_avatar'] !!}  {{ $v['created_at'] }}</span>--}}
{{--                                                    @endif--}}
{{--                                                    <i class="fe-user font-16 fw-bold cursor-pointer" title="{{ $v['expert'] }}"></i>--}}
{{--                                                    <i class="fe-clock font-16 fw-bold cursor-pointer" title="{{ $v['created_at'] }}"></i>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        @endforeach--}}
{{--                                    @endif--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    @endforeach--}}

{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    @endif--}}

    <hr>
    <div class="row my-4" id="trello_message_box">
        <div class="col-sm-12">
            <div class="form-box">
                <form method="post">
                            <span class="input-icon icon-right">
                                <textarea rows="5" class="form-control edit-text"
                                          dir="auto"
                                          id="trello_message"
                                          placeholder="{{ __("Send fresh message") }}"></textarea>
                            </span>
                    <div class="pt-1 float-right">
                        <button type="button" onclick="sendTrelloMessage();" class="btn btn-primary waves-effect waves-light">
                            {{ __("Send") }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @if(isset($notes) && !empty($notes['list'][0]))
        @foreach($notes['list'] as $key => $note)
            <div class="row mb-3">
                <div class="col-sm-1 ">
                    <img src="{{ $note['avatar_url'] }}"
                         class=" img-circle rounded-circle border border-1 border-light d-block m-auto shadow-sm"
                         width="50px" height="50px"
                         alt="avatar" title="meysam">
                </div>
                <div class="col-sm-11 m-auto">
                    <div class="row mb-1">
                        <div class="col-sm-12">
                         <span class="d-inline-block font-16 font-weight-bold">
                            {{ $note['full_name'] }}
                         </span>
                            <span class="d-inline-block font-12 mx-2" dir="ltr">{{ $note['created_at'] }}
                         </span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="shadow-sm border border-light  p-2 rounded">
                                {{ $note['text'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif


</div>


<script>

    function sendTrelloLabel(boject, id) {
        var parameter = 'type=label&user_id={{$user_id}}&visa_id={{$visa_id}}&label_id=' + id;
        $.ajax({
            url: '{{ route('trello.store') }}',
            type: 'post',
            _method: 'POST',
            data: parameter + '&_token={{ csrf_token() }}',
            success: function (data) {
                changeLAbelApply(boject.getAttribute('data-bg-color'), boject.getAttribute('data-text-color'), boject.getAttribute('data-text'));
                showTrelloModel();
            },
        });
    }

    function sendTrelloItem(object, step_id, parent_id) {
        if (object.value == false) {
            value = 1;
        } else {
            value = 0;
        }

        var parameter = 'type=step&step_id=' + step_id + '&step_status=' + value + '&user_id={{$user_id}}&visa_id={{$visa_id}}';
        $.ajax({
            url: '{{ route('trello.store') }}',
            type: 'post',
            _method: 'POST',
            data: parameter + '&_token={{ csrf_token() }}',
            success: function (data) {
                showTrelloModel(parent_id);
            },
        });
    }


    function sendTrelloMessage() {
        var text = document.getElementById('trello_message').value;
        var parameter = 'type=note&user_id={{$user_id}}&visa_id={{$visa_id}}&text=' + text;
        $.ajax({
            url: '{{ route('trello.store') }}',
            type: 'post',
            _method: 'POST',
            data: parameter + '&_token={{ csrf_token() }}',
            success: function (data) {
                showTrelloModel();
            },
        });
    }


</script>