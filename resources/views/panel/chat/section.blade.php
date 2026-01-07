@push('css')
    <style>

        .timeline {
            border-collapse: collapse;
            border-spacing: 0;
            display: table;
            margin-bottom: 50px;
            position: relative;
            table-layout: fixed;
            width: 100%
        }

        .timeline .time-show {
            margin-bottom: 30px;
            margin-right: -75px;
            margin-top: 30px;
            position: relative;
            text-align: right
        }

        .timeline .time-show a {
            color: #fff
        }

        .timeline:before {
            background-color: rgba(173, 181, 189, .3);
            bottom: 0;
            content: "";
            left: 50%;
            position: absolute;
            top: 30px;
            width: 2px;
            z-index: 0
        }

        .timeline .timeline-icon {
            -webkit-border-radius: 50%;
            background: #98a6ad;
            border-radius: 50%;
            color: #fff;
            display: block;
            height: 21px;
            right: -54px;
            margin-top: -11px;
            position: absolute;
            text-align: center;
            top: 50%;
            width: 21px
        }

        .timeline .timeline-icon i {
            color: #f7f7f7
        }

        .timeline .time-icon:before {
            font-size: 16px;
            margin-top: 5px
        }

        h3.timeline-title {
            color: #98a6ad;
            font-size: 20px;
            font-weight: 400;
            margin: 0 0 5px;
            text-transform: uppercase
        }

        .timeline-item {
            display: table-row
        }

        .timeline-item:before {
            content: "";
            display: block;
            width: 50%
        }

        .timeline-item .timeline-desk .arrow {
            border-bottom: 8px solid transparent;
            border-right: 8px solid #fff !important;
            border-top: 8px solid transparent;
            display: block;
            height: 0;
            left: -7px;
            margin-top: -10px;
            position: absolute;
            top: 50%;
            width: 0
        }

        .timeline-item.alt:after {
            content: "";
            display: block;
            width: 50%
        }

        .timeline-item.alt .timeline-desk .arrow-alt {
            border-bottom: 8px solid transparent;
            border-left: 8px solid #fff !important;
            border-top: 8px solid transparent;
            display: block;
            height: 0;
            left: auto;
            margin-top: -10px;
            position: absolute;
            right: -7px;
            top: 50%;
            width: 0
        }

        .timeline-item.alt .timeline-desk .album {
            float: left;
            margin-top: 20px
        }

        .timeline-item.alt .timeline-desk .album a {
            float: left;
            margin-left: 5px
        }

        .timeline-item.alt .timeline-icon {
            left: auto;
            right: -58px
        }
        .timeline-item.alt:before {
            display: none
        }

        .timeline-item.alt .panel {
            margin-left: 0;
            margin-right: 45px
        }

        .timeline-item.alt .panel .panel-body p + p {
            margin-top: 10px !important
        }

        .timeline-item.alt h4 {
            text-align: right
        }

        .timeline-item.alt p {
            text-align: right
        }

        .timeline-item.alt .timeline-date {
            text-align: right
        }

        .timeline-desk {
            display: table-cell;
            vertical-align: top;
            width: 50%;
            direction: rtl
        }

        .timeline-desk h4 {
            font-size: 16px;
            font-weight: 300;
            margin: 0
        }

        .timeline-desk .panel {
            background: #fff;
            display: block;
            margin-bottom: 5px;
            margin-left: 45px;
            position: relative;
            text-align: left;
            padding: 20px;
            border-radius: 7px
        }

        .timeline-desk h5 span {
            color: #f7f7f7;
            display: block;
            font-size: 12px;
            margin-bottom: 4px
        }

        .timeline-desk p {
            color: #98a6ad;
            font-size: 14px;
            margin-bottom: 0
        }

        .timeline-desk .album {
            margin-top: 12px
        }

        .timeline-desk .album a {
            float: left;
            margin-right: 5px
        }

        .timeline-desk .album img {
            height: 36px;
            width: auto;
            border-radius: 3px
        }

        .timeline-desk .notification {
            background: none repeat scroll 0 0 #fff;
            margin-top: 20px;
            padding: 8px
        }
    </style>
@endpush

<div class="card">
    <div class="card-body">
        <h5><b>{{ __('Text message') }}</b></h5>
        <form action="{{ route('chats.store') }}" enctype="multipart/form-data" class="uploadfile" method="post">
            @csrf
            <input type="hidden" name="user_id" value="{{ request()->get('user_id') }}">
            @component('components.form.textarea',[
                'name' => 'content',
                'id' => 'textarea',
                'placeholder' => __('You can only enter 300 characters'),
                'value' => old('content'),
                'attributes' => 'rows=8 maxlength=300'
            ])@endcomponent

            @component('components.form.input',[
                'name' => 'image',
                'type' => 'file',
            ])@endcomponent

            <div class="d-flex justify-content-between">
                <button class="btn btn-success float-right mt-2">{{ __('Send') }}</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="timeline" id="results" dir="ltr"></div>
        <div class="ajax-loading text-center">
            <img alt="loading" src="{{ asset('assets/panel/images/loading.gif') }}">
        </div>
    </div>
</div>





@push('js')
    <script type="text/javascript">
        let page = 1;
        load_more(page);

        $(window).scroll(function () {
            if ($(window).scrollTop() + $(window).height() > $(document).height() - 100) {
                page++;
                load_more(page);
            }
        });

        function load_more(page) {
            $(".ajax-loading").show();
            const pagination = 'page=' + page;
            ajaxSender('{{ route('chats.show',['chat'=>$apply->user_id]) }}', "GET", "GET", pagination, function (response) {
                if (response.data.data.length === 0) {
                    $('.ajax-loading').html("{{ __('Nothing found') }}");
                    return;
                }
                let text = '';
                let result = '';
                for (i = 0; i < response.data.data.length; i++) {
                    result = response.data.data[i];
                    if (result.is_support === 1) {
                        text += '<article class=" timeline-item alt"><div class="timeline-desk"><div class="panel"><div class="panel-body"><span class="arrow-alt"></span><span class="timeline-icon bg-danger"><i class="mdi mdi-circle"></i></span><div class="col-md-12"><h4 class="text-danger pull-left">' + result.creator.full_name + '</h4><p class="timeline-date text-muted pull-right"><small>' + result.created_at + '</small></p></div><div class="col-md-12"><p class="text-left">' + checkText(result.type, result.content) + '</p></div></div></div></div></article>';
                    } else {
                        text += '<article class=" timeline-item"><div class="timeline-desk"><div class="panel"><div class="panel-body"><span class="arrow-alt"></span><span class="timeline-icon bg-success"><i class="mdi mdi-circle"></i></span><div class="col-md-12"><h4 class="text-success pull-right">' + result.user.full_name + '</h4><p class="timeline-date text-muted pull-left"><small>' + result.created_at + '</small></p></div><div class="col-md-12"><p class="text-left">' + checkText(result.type, result.content) + '</p></div></div></div></div></article>';
                    }
                }
                $(".ajax-loading").hide(); //hide loading animation once data is received
                $("#results").append(text); //append data into #results
            });


        }

        function checkText(type, text) {
            if (type === 'image') {
                return '<img style="padding-top:5px;width: 100%" src="/' + text + '" class="img-responsive"  alt=""/>';
            } else {
                return '<span style="padding-top:5px;" >' + text + '</span>';
            }
        }
    </script>
@endpush