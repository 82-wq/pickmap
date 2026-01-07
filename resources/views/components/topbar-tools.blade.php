<li class="d-none d-lg-inline-block"
    id="tools-topbar-dropdown">
    <div class="dropdown">
        <a class="dropdown-toggle border rounded-pill px-0 background-item-topbar border-color-item-topbar-border position-relative text-white d-flex align-items-center gap-1 justify-content-center"
           data-bs-toggle="dropdown"+
           style="padding: 7px 7px !important;"
           href="javascript:void(0);"
           @click="fetchCurrencyPriceData()"
           role="button"
           aria-haspopup="false"
           aria-expanded="false">
            <i class="fe-grid noti-icon"></i>
        </a>
        <div class="dropdown-menu rounded-3 dropdown-menu-end" onclick="event.stopPropagation()" style="width: 650px">
            <div class="p-lg-1">
                <ul class="nav nav-tabs nav-bordered nav-justified" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="#home-b2" data-bs-toggle="tab" aria-expanded="false" class="nav-link text-muted" aria-selected="false" role="tab" tabindex="-1">
                            مترجم گوگل
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#profile-b2" data-bs-toggle="tab" aria-expanded="true" class="nav-link text-muted active" aria-selected="true" role="tab">
                           تبدیل تاریخ
                        </a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane" id="home-b2" role="tabpanel">
                        <form action="#" method="get" class="google-translate-form" id="google-translate-form" style="padding: 20px;" target="_blank">
                            <div class="row">
                                <div class="col-sm-6">
                                    @component('components.form.select',[
                                        'name' => 'from_lang',
                                        'id' => 'from_lang',
                                        'label' => 'از',
                                        'required' => 'required',
                                        'class' => 'language_id',
                                        'attributes' => 'onchange=changeLang("from"); ',
                                        'styleFormGroup' => 'margin-bottom:0!important;'
                                    ])@endcomponent
                                    @component('components.form.textarea',[
                                        'name' => 'from_text',
                                        'id' => 'from_text',
                                        'attributes' => 'rows=10 onkeyup=typeGoogleTranslate("from",this.value); '
                                    ])@endcomponent
                                </div>
                                <div class="col-sm-6">
                                    @component('components.form.select',[
                                        'name' => 'to_lang',
                                        'id' => 'to_lang',
                                        'label' => 'به',
                                        'class' => 'language_id',
                                        'required' => 'required',
                                        'attributes' => 'onchange=changeLang("to"); ',
                                         'styleFormGroup' => 'margin-bottom:0!important;'
                                    ])@endcomponent
                                    @component('components.form.textarea',[
                                       'name' => 'to_text',
                                       'id' => 'to_text',
                                       'attributes' => 'rows=10 onkeyup=typeGoogleTranslate("to",this.value); '
                                   ])@endcomponent
                                </div>
                            </div>
                            <div class="row" id="gt_topbar_result_translate" style="height: 15px"></div>
                        </form>

                    </div>
                    <div class="tab-pane active show" id="profile-b2" role="tabpanel">
                        <form action="#" method="get" class="google-translate-form" id="google-translate-form" style="padding: 20px;" target="_blank">
                            <div class="row">
                                <div class="col-sm-6">
                                    @component('components.form.input',[
                                        'name' => 'from_text',
                                        'id' => 'from_text',
                                        'label' => 'میلادی به شمسی',
                                        'placeholder' => '1995/12/20',
                                        'class' => 'ltr',
                                        'attributes' => 'rows=10 onkeyup=changeDateTopBarTools("jalali",this.value); '
                                    ])@endcomponent
                                    <h3 id="JALALI_TopBar_Tools" class="text-center mt-2"></h3>
                                </div>
                                <div class="col-sm-6">
                                    @component('components.form.input',[
                                        'name' => 'from_text',
                                        'id' => 'from_text',
                                        'label' => 'شمسی به میلادی',
                                        'placeholder' => '1374/12/20',
                                        'class' => 'ltr',
                                        'attributes' => 'rows=10 onkeyup=changeDateTopBarTools("miladi",this.value); '
                                    ])@endcomponent
                                    <h3 id="MILADI_TopBar_Tools" class="text-center mt-2"></h3>
                                </div>
                                <div class="col-sm-12">
                                    <h4 id="diffDateTopBarTools" class="text-center mt-2 " style="    background-color: #f1f1f1 !important;padding: 11px;border-radius: 35px;">
                                        محاسبه سن و تاریخ
                                    </h4>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</li>

@push('js')
    <script src="{{asset('assets/panel/libs/persiandate/persiandate.umd.min.js')}}"></script>
    <script>
        let gt_topbar_result_translate = document.getElementById('gt_topbar_result_translate');
        function changeDateTopBarTools(type, text) {
            if (text.trim().length === 10) {
                if (type === 'jalali') {
                    let jalali = new Date(text).toLocaleDateString('fa-IR');
                    // var years = new Date(new Date() - new Date(text)).getFullYear() - 1970;
                    $("#diffDateTopBarTools").html(dateDiffTopBarTools(new Date(), new Date(text)));
                    $("#JALALI_TopBar_Tools").html(jalali);
                } else {
                    let p = new PersianDate();
                    let miladi = p.calendar('g').fromJalali(text).toString(); // 2021/03/21
                    $("#diffDateTopBarTools").html(dateDiffTopBarTools(new Date(), new Date(miladi)));
                    $("#MILADI_TopBar_Tools").html(miladi);
                }
            }
            else{
                $("#diffDateTopBarTools").html("محاسبه شن و تاریخ");
                $("#JALALI_TopBar_Tools").html("");
                $("#MILADI_TopBar_Tools").html("");
            }
        }
        function dateDiffTopBarTools(startingDate, endingDate) {
            let startDate = new Date(new Date(startingDate).toISOString().substr(0, 10));
            if (!endingDate) {
                endingDate = new Date().toISOString().substr(0, 10); // need date in YYYY-MM-DD format
            }
            let endDate = new Date(endingDate);
            if (startDate > endDate) {
                const swap = startDate;
                startDate = endDate;
                endDate = swap;
            }
            const startYear = startDate.getFullYear();
            const february = (startYear % 4 === 0 && startYear % 100 !== 0) || startYear % 400 === 0 ? 29 : 28;
            const daysInMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            let yearDiff = endDate.getFullYear() - startYear;
            let monthDiff = endDate.getMonth() - startDate.getMonth();
            if (monthDiff < 0) {
                yearDiff--;
                monthDiff += 12;
            }
            let dayDiff = endDate.getDate() - startDate.getDate();
            if (dayDiff < 0) {
                if (monthDiff > 0) {
                    monthDiff--;
                } else {
                    yearDiff--;
                    monthDiff = 11;
                }
                dayDiff += daysInMonth[startDate.getMonth()];
            }

            return yearDiff + 'Y ' + monthDiff + 'M ' + dayDiff + 'D';
        }

        function changeLang(type) {
            if (type === 'from') {
                GoogleTranslateForm(
                    document.getElementById('to_text').value,
                    document.getElementById('to_lang').value,
                    document.getElementById('from_lang').value,
                    'from_text');

            } else if (type === 'to') {
                GoogleTranslateForm(
                    document.getElementById('from_text').value,
                    document.getElementById('from_lang').value,
                    document.getElementById('to_lang').value,
                    'to_text');
            } else {
                console.log('error');
            }

        }

        function typeGoogleTranslate(type, text) {
            if (type === 'from') {
                GoogleTranslateForm(text, document.getElementById('from_lang').value, document.getElementById('to_lang').value, "to_text");
            } else if (type === 'to') {
                GoogleTranslateForm(text, document.getElementById('to_lang').value, document.getElementById('from_lang').value, "from_text");
            } else {
                console.log('error');
            }
        }


        function GoogleTranslateForm(text, from, to, id) {
            if(text == null) {
                return false;
            }
            delayToRun(function () {
                gt_topbar_result_translate.innerHTML = '<div class="d-flex align-items-center"><div class="spinner-border text-danger m-2" style="width: 15px;height: 15px;" role="status"></div><span>Loading ...</span></div>';
                var data = 'text=' + text + '&from=' + from.toLowerCase() + '&to=' + to.toLowerCase();
                ajaxSender('{{ url('/api/micro-service/translate') }}', 'post', 'post', data, function (res) {
                    gt_topbar_result_translate.innerHTML = '<span></span>';
                    document.getElementById(id).value = res.data.translateText;
                });

            }, 300);
        }
    </script>
@endpush
