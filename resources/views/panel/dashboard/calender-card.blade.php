<div class="card">
    <div class="card-body pb-0 " style="    flex: none;">
        <div class=" d-flex justify-content-between">
            <h4 class="header-title  text-dark fw-bold font-15 d-flex align-items-center">
                <i class="fe-calendar me-1"></i>
                <span>
                    {{ __('VisaPick Calender') }}
                </span>
            </h4>
            <button class="btn btn-light max-width-150 btn-full-screen">
                <i class="fe-maximize-2 "></i>
                {{ __("Full width") }}
            </button>
        </div>

        <hr class="my-1">
    </div>
    <div class="card-body">
        <div class="row">
            <div id='loading'>{{ __("loading") }}...</div>
            <div id='top'>
                {{ __("Locales") }}:
                <select id='locale-selector'></select>
            </div>
            <div class="col-md-12">
                <div id="calendar-dashboard"></div>
            </div>
        </div>
    </div><!-- /.card-body -->
</div>


@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/fullcalendar/fullcalendar.min.css') }}">
    <style>
        .fc-event, .fc-event-dot {
            background-color: #0bc7b4;
        }
    </style>
@endpush


@push('js')
    <script src="{{ asset('assets/panel/libs/fullcalendar/lib/moment.min.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/fullcalendar/lib/moment-jalaali.js') }}"></script>
    {{--        <script src="{{ asset('assets/panel/libs/fullcalendar/lib/jquery.min.js') }}"></script>--}}
    <script src="{{ asset('assets/panel/libs/fullcalendar/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/fullcalendar/locale-all.js') }}"></script>
    <script src="{{ asset('assets/panel/libs/fullcalendar/gcal.js') }}"></script>
    <script type="text/javascript">
        let CalenderDashboard = $("#calendar-dashboard");
        var newwindow = null;

        var initialLocaleCode = '{{ app()->getLocale() == 'en' ? 'en' :  'fa' }}';

        var calendar = CalenderDashboard.fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay,listMonth'
            },
            isJalaali: true,
            handleWindowResize: true,
            locale: initialLocaleCode,
            buttonIcons: false, // show the prev/next text
            // default:true,
            navLinks: true, // can click day/week names to navigate views
            editable: true,
            eventLimit: true, // allow "more" link when too many events
            displayEventTime: false, // don't show the time column in list view

            // THIS KEY WON'T WORK IN PRODUCTION!!!
            // To make your own Google API key, follow the directions here:
            // http://fullcalendar.io/docs/google_calendar/
            googleCalendarApiKey: 'AIzaSyDcnW6WejpTOCffshGDDb4neIrXVUA1EAE',

            // US Holidays
            // events: 'mysmartapply.it3@gmail.com',
            events: {!! collect($list)->toJson(JSON_UNESCAPED_UNICODE) !!},

            eventSources: [
                {
                    googleCalendarId: '7nt7andfeif9l2n4dvg7m0691g@group.calendar.google.com',
                    className: 'gcal-event' // an option!
                },
                {
                    googleCalendarId: 'en.ir#holiday@group.v.calendar.google.com',
                    className: 'nice-event'
                }
            ],
            //events: 'en.ir#holiday@group.v.calendar.google.com',
            selectable: true,
            selectHelper: true,
            select: function (start, end) {
                var full_date = start.format().split('-');
                openWindow('https://calendar.google.com/calendar/r/month/' + full_date[0] + '/' + full_date[1] + '/' + full_date[2]);
                return false;
            },

            eventClick: function (event) {
                // opens events in a popup window
                window.open(event.url, 'gcalevent', 'width=1080,height=800');
                return false;
            },

            loading: function (bool) {
                $('#loading').toggle(bool);
            }

        });

        // build the locale selector's options
        $.each($.fullCalendar.locales, function (localeCode) {
            let langArr = ['en', 'fa'];
            if (langArr.includes(localeCode)) {
                $('#locale-selector').append(
                    $('<option>')
                        .attr('value', localeCode)
                        .prop('selected', localeCode == initialLocaleCode)
                        .text(localeCode)
                );
            }

        });

        // when the selected option changes, dynamically change the calendar option
        $('#locale-selector').on('change', function () {
            if (this.value) {
                CalenderDashboard.fullCalendar('option', 'locale', this.value);
                CalenderDashboard.fullCalendar('option', 'isJalaali', (this.value == 'fa' ? true : false));
            }
        });


        function checkChildWindow(win, onclose) {
            var w = win;
            var cb = onclose;
            var t = setTimeout(function () {
                checkChildWindow(w, cb);
            }, 500);
            var closing = false;
            try {
                if (win.closed || win.top == null) //happens when window is closed in FF/Chrome/Safari
                    closing = true;
            } catch (e) { //happens when window is closed in IE
                closing = true;
            }
            if (closing) {
                clearTimeout(t);
                onclose();
            }
        }

        function openWindow(url) {
            var wnd = window.open(url, "window_name", 'width=1080,height=800');
            checkChildWindow(wnd, function () {
                CalenderDashboard.fullCalendar('refetchEvents');
            });
        }
    </script>

@endpush
