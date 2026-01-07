<div class="loaderParent d-none">
    <div class="loader"></div>
</div>

<div class="loaderParent2 d-none">
    <div class="loader"></div>
</div>

@if(session()->has('flash_message'))
    <div id="toast-container" class="toast-bottom-right">
        <div class="toast toast-{{ session('flash_message.type') }}" aria-live="polite"
             style="position: fixed;bottom: 10px;right: 18px;z-index: 10000" id="success-alert">
            <button type="button" class="toast-close-button" role="button">×</button>
            <div class="toast-message">{{ session('flash_message.message') }} </div>
            {{ session()->forget('flash_message') }}
        </div>
    </div>
@endif


<!-- bundle -->
<script>"use strict";</script>
@vite(['resources/js/app.js'])
<!-- Vendor js -->
<script src="{{asset('assets/panel/js/vendor.min.js')}}"></script>
<!-- third party js -->
<script src="{{asset('assets/panel/libs/datatables/datatables.min.js')}}"></script>
<script src="{{asset('assets/panel/libs/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('assets/panel/libs/dropify/dropify.min.js')}}"></script>
<script src="{{ asset('assets/panel/libs/select2/select2.full.min.js') }}"></script>
<script src="{{ asset('assets/panel/libs/select2/select2.min.js') }}"></script>
<script src="{{ asset('assets/panel/libs/bootstrap-table/bootstrap-table.min.js') }}"></script>
<script src="{{ asset('assets/panel/js/pages/bootstrap-tables.init.js') }}"></script>

{{--<script src="{{asset('assets/panel/libs/multiselect/multiselect.min.js')}}"></script>--}}
<script src="{{asset('assets/panel/libs/jquery-multi-select/js/jquery.multi-select.js')}}"></script>

<script src="{{asset('assets/panel/libs/bootstrap-datepicker/bootstrap-datepicker.min.js ')}}"></script>
<script src="{{asset('assets/panel/libs/tippy.js/tippy.js.min.js')}}"></script>
<!-- third party js ends -->
<script src="{{ asset('assets/panel/libs/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('assets/panel/libs/jquery-confirm/jquery-confirm.min.js') }}"></script>
<script src="{{asset('assets/panel/libs/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{ asset('assets/panel/libs/tinymce/tinymce.min.js') }}"></script>
<script src="{{ asset('assets/panel/libs/tinymce/tinymce_editor.js') }}"></script>
<script src="{{ asset('assets/panel/libs/parsleyjs/parsleyjs.min.js')}}"></script>
<script src="{{asset('assets/panel/libs/bootstrap-maxlength/bootstrap-maxlength.min.js')}}"></script>

{{--froala_editor start--}}
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/codemirror.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/xml.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/froala_editor.min.js') }}"></script>

<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/align.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/code_beautifier.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/code_view.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/draggable.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/image.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/image_manager.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/link.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/lists.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/paragraph_format.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/paragraph_style.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/table.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/video.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/url.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/panel/libs/froala-editor/js/plugins/entities.min.js') }}"></script>
<script type="text/javascript"
        src="{{ asset('assets/panel/libs/froala-editor/js/plugins/font_family.min.js') }}"></script>
{{--froala_editor end--}}


<script src="{{ asset('assets/panel/libs/mehrdad-shirvan/convert-date.js')}}"></script>
<script src="{{ asset('assets/panel/js/app.min.js')}}"></script>
<script src="{{ asset('assets/panel/js/apiList.js') .'?'.time() }}"></script>

<script>
    $(document).ready(function (){
        $("div[style='z-index: 9999; width: 100%; position: relative; left: auto; right: 0px;']");
        delayToRun(function (){
            // console.log($("div[style='z-index: 9999; width: 100%; position: relative; left: auto; right: 0px;']"))
        },2000)
    })
    $.extend(true, $.fn.dataTable.defaults, {
        "language": {
            "url": "{{ asset('assets/panel/libs/datatables') .'/'. config('app.locale') }}.json"
        },
    });

    $('.datepicker').datepicker({
        format: "{{ UserCustomFormat(true) }}",
        todayHighlight: true,
        orientation: "bottom",
        autoclose: true,
        startDate: "1990/01/01",
        endDate: "2099/12/12",
    });

    $.fn.datepicker.defaults.format = "{{ UserCustomFormat(true) }}";

    {{--$scope.DateFormat = "{{ UserCustomFormat(true) }}";--}}

    delayToRun(function () {
        $('input[data-provide="datepicker"]').attr('min', '1990/01/01');
        $('input[data-provide="datepicker"]').attr('max', '2099/12/12');
    }, 5000)


</script>
<script>
    function copyToClipboard(Element) {
        var copyText = Element.innerHTML.trim();
        navigator.clipboard.writeText(copyText).then(() => {
            flash('{{ __("Copied to clipboard") }}');
        });
    }

    $('input[maxlength], textarea[maxlength]').maxlength({
        placement: 'bottom-left-inside'
    });


</script>

<!-- The core Firebase JS SDK is always required and must be listed first -->
{{--<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js" ></script>--}}
{{--<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js"></script>--}}

<!-- TODO: Add SDKs for Firebase products that you want to use
    https://firebase.google.com/docs/web/setup#available-libraries -->

<script >

    {{--// Your web app's Firebase configuration--}}
    {{--var firebaseConfig = {--}}
    {{--    apiKey: "AIzaSyCp80XKQT4Tdw8VcJkTWv0-PyhSYZqYtBY",--}}
    {{--    authDomain: "pickmap-new.firebaseapp.com",--}}
    {{--    projectId: "pickmap-new",--}}
    {{--    storageBucket: "pickmap-new.appspot.com",--}}
    {{--    messagingSenderId: "53952687001",--}}
    {{--    appId: "1:53952687001:web:b8265f21bb6fa5b87e4108",--}}
    {{--};--}}
    {{--// Initialize Firebase--}}
    {{--firebase.initializeApp(firebaseConfig);--}}

    {{--const messaging = firebase.messaging();--}}

    {{--function initFirebaseMessagingRegistration() {--}}
    {{--    console.log('notif check ... ')--}}
    {{--    messaging.requestPermission().then(function () {--}}
    {{--        return messaging.getToken()--}}
    {{--    }).then(function (token) {--}}

    {{--        $.ajax({--}}
    {{--            url: "{{ route('fcmToken') }}",--}}
    {{--            dataType: "json",--}}
    {{--            type: "post",--}}
    {{--            data: `_token={{csrf_token()}}&token=${token}`,--}}
    {{--            success: function (data) {--}}
    {{--                // console.log(data)--}}
    {{--                // flash('Registration complete!','success')--}}
    {{--            },--}}
    {{--        });--}}
    {{--    }).catch(function (err) {--}}
    {{--        console.log(`Token Error :: ${err}`);--}}
    {{--    });--}}
    {{--}--}}

    {{--initFirebaseMessagingRegistration();--}}

    {{--messaging.onMessage(function ({data: {body, title}}) {--}}
    {{--    new Notification(title, {body});--}}
    {{--});--}}
</script>
<script>
    (function () {
        let editorInstance2 = new FroalaEditor('.froala-editor', {
            enter: FroalaEditor.ENTER_P,
            toolbarButtons: [
                ['bold', 'italic', 'underline', 'insertLink', "quote", "alignLeft", "alignCenter", "alignRight", "alignJustify", "formatOL", "formatUL", "indent", "outdent", "paragraphFormat", 'strikethrough', 'subscript', 'superscript', 'outdent', 'indent', 'clearFormatting', 'html'],
                ['undo', 'redo']],
            placeholderText: null,
            direction: 'rtl',
            language: 'fa',
            fontFamily: {
                "IRANSans": 'IRANSans',
            },
            fontFamilySelection: true,
            key: '102030405060',
        })


    })();
</script>

@stack('js')
