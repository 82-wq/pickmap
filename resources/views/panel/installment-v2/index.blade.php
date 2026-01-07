@extends(panelBladeType(), ["page_title"=> __('Installments')])

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/persian_calender/jspc-gray.css') }}">

    <style>
        .h-scale-02 {
            transition: all ease 0.5s;
            transform: scale(1);
            border: 1px solid transparent;
        }

        .h-scale-02:hover {
            transform: scale(1.03);
            box-shadow: 0px 0px 16px 0px #dddddd;
            border: 1px solid #fff;
        }

        .installment-details-badge {
            margin-left: 10px;
        }

        .installment-details-badge span.num-badge {
            position: absolute;
            top: -8px;
            background: #f70101;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            text-align: center;
            left: -8px;
            color: #ffffff;
        }

        .filter-installment-item {
            transform: scale(1);
            transition: all ease 0.5s;
        }

        .filter-installment-item.active {
            transform: scale(1.5);
        }

        .f-grayscale-08 {
            filter: grayscale(0.8);
        }

        .filter-installment-item.disabled{
            filter: grayscale(0.9);
            opacity: 0.4;
        }

        .percalSection a.pcalBtn {
            position: absolute;
            top: 16px;
            right: 16px;
        }

        input[type='text'], input[type='number'], input[type='date'] {
            height: 50px !important;
            border-radius: 10px !important;
        }

        #resultThead th {
            padding-right: 0 !important;
        }

        div.picker {
            z-index: 10 !important;
        }

        div.monthYearPicker {
            z-index: 12 !important;
        }

        div.monthYearPicker {
            z-index: 12 !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Installments') ,
        ])@endcomponent
        <div class="row" id="InstallmentIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="filter">
                            @include('panel.installment-v2.filter')
                        </div>
                        <div class="w-100 px-2">
                            <div class="row">
                                <div class="col">

                                    <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

{{--                                        <div class="col-1 text-start">--}}
{{--                                            <h5>{{__("ID")}}</h5>--}}
{{--                                        </div>--}}


                                        <div class="col-2 text-start">
                                            <h5>{{__("Client")}}</h5>
                                        </div>

{{--                                        <div class="col-1 text-start">--}}
{{--                                            <h5>تعلیق</h5>--}}
{{--                                        </div>--}}

                                        <div class="col-2 text-start">
                                            <h5>{{__("Visa Name")}}</h5>
                                        </div>

                                        <div class="col  text-start">
                                            <h5>{{__("Date")}}</h5>
                                        </div>

                                        <div class="col-2 text-start">
                                            <h5>{{__("Title")}}</h5>
                                        </div>


                                        <div class="col text-start px-0">
                                            <h5>{{__("Price")}}</h5>
                                        </div>
                                        <div class="col text-start px-0">
                                            <h5>{{__("GST")}}</h5>
                                        </div>
                                        <div class="col text-start px-0">
                                            <h5>{{__("SCH")}}</h5>
                                        </div>
                                        <div class="col text-start px-0">
                                            <h5>{{__("Total Price")}}</h5>
                                        </div>
                                        <div class="col-1 text-start px-0">
                                            <h5>
                                                {{__("Installment details")}}
                                            </h5>
                                        </div>


                                        <div class="col-1 text-start px-0">
                                            <h5>{{__("Status")}}</h5>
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
                                        "class" => "urlAddParameterFilterInstallment ",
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

@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/panel/libs/persian_calender/js-persian-cal.min.js') }}"></script>

    <script>
        let InstallmentIndexParent = $("#InstallmentIndexParent")
        let listItemsParent = InstallmentIndexParent.find('#listItems')
        let current_page = "{{ request()->get('page','1') }}";
        let limit = "{{ request()->get('limit','10') }}";
        $(document).ready(function () {
            GetInstallmentList(1);
            new AMIB.persianCalendar('from_date_filter', {
                initialDate: "{{ request()->get('from_date_filter',date_to_jdate(\Carbon\Carbon::now()->timezone("Asia/Tehran"),false,'Y/m/d')) }}",
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#from_date_filter").val(val);
                    urlAddParameter('from_date_filter', val);
                    urlAddParameter('page', 1);
                    GetInstallmentList(1);

                }
            });
            new AMIB.persianCalendar('to_date_filter', {
                initialDate: "{{ request()->get('to_date_filter',date_to_jdate(\Carbon\Carbon::now()->timezone("Asia/Tehran"),false,'Y/m/d')) }}",
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#to_date_filter").val(val);
                    urlAddParameter('to_date_filter', val);
                    urlAddParameter('page', 1);
                    GetInstallmentList(1);
                }
            });
        });

        $('.urlAddParameterFilterInstallment').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            GetInstallmentList(1);
        });

        function SetSearchAndReload() {
            urlAddParameter('search', $('.SetSearchAndReload').val());
            urlAddParameter('page', 1);
            GetInstallmentList(1);
        }

        function SetSearchNationalCodeAndReload() {
            urlAddParameter('national_code', $('.SetSearchNationalCodeAndReload').val());
            urlAddParameter('page', 1);
            GetInstallmentList(1);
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
                    GetInstallmentList(current_page);
                }
            });
        }


        function GetInstallmentList(current_page) {
            let url = '/api/panel/v3/installments?pagination=1';
            let parameter = GetParameterFromUrl();
            // listItemsParent.html(loadingHtml("50%"));
            //console.log(parameter)
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response.data;
                let draw = response.draw;
                let recordsFiltered = response.recordsFiltered;
                let recordsTotal = response.meta.total;
                listItemsParent.html(generateList(data));
                $("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(limit)), parseInt(current_page));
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
                    let USER_APPLY_LINK = `{{url('/')}}/applies/${value.apply_id}?section=installment&visa_id=${value.visa_id}&user_id=${value.user_id}&apply_id=${value.apply_id}`
                //         <div class="col-1 d-flex align-items-center">
                //         <span>${value?.stopped_by_finance ? `<img src="/assets/panel/images/close-icon.png" />` : ``}</span>
                // </div>
                    let row = `<div id="accordion${value?.id}" class="mb-2 px-2 py-1 border border-2 border-light text-dark item">
                                <div class="row align-items-center " >

                                    <div class="col-2 d-flex align-items-center">
                                        <span>
                                            <a href="${USER_APPLY_LINK}" target="_blank">${value?.user?.full_name}</a>
                                            <span class="d-block ">${value?.user?.national_code}</span>
                                        </span>
                                    </div>

                                    <div class="col-2 d-flex align-items-center">
                                          <span>${value?.visa?.just_name}</span>
                                    </div>
                                    <div class="col d-flex align-items-center">
                                          <span>${value?.updated_at_jalali}</span>
                                    </div>
                                    <div class="col-2 d-flex align-items-center">
                                          <span>${value?.full_name}</span>
                                    </div>
                                    <div class="col d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1">${preDollar(numberFormat(value?.price??0))}</p>
                                    </div>
                                    <div class="col d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1">${value?.gst_percentage}%</p>
                                    </div>
                                    <div class="col d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1">${value?.sure_charge}%</p>
                                    </div>
                                    <div class="col d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1">
                                            ${preDollar(numberFormat(value?.show_full_price??0))}
                                        </p>
                                    </div>
                                    <div class="col-1 d-flex align-items-center gap-2">
                                        ${generateInstallmentDetailsIcon(
                        value?.installment_deposit_to_Bank_count,
                        value?.installment_bank_cheque_count,
                        value?.installment_cash_count)}
                                    </div>
                                    <div class="col-1 d-flex align-items-center">
                                        <p class="text-secondary fw-bold mb-1">${generateStatus(value?.status, value?.status_fa)}</p>
                                    </div>
                                    <div class="col d-flex align-items-center justify-content-end">
                                        <div class="" id="heading${value?.id}">
                                            <a onclick="FetchDataToQuickShow(this)"
                                               data-id="${value?.id}"
                                               data-loading-class="loadingQuickShow_${value?.id}"
                                                data-target-id="installment_quick_show_${value?.id}"
                                                class="text-dark d-flex justify-content-between px-3 py-2 font-20"
                                               data-bs-toggle="collapse" href="#collapse${value?.id}" aria-expanded="false">
                                                <span><i class="fas fa-angle-up"></i></span>
                                            </a>
                                        </div>
                                        <a href="/v2/installments/${value?.id}" target="_blank" class="btn btn-soft-primary"><i class="fa fa-eye"></i></a>
                                    </div>
                                </div>
                                <div id="collapse${value?.id}" class="collapse" aria-labelledby="heading${value?.id}"
                                 data-bs-parent="#accordion${value?.id}" style="">
                                    <div class="card-body installment_quick_show" id="installment_quick_show_${value?.id}">
                                        <div class="row">
                                              <span class="loadingQuickShow_${value?.id} d-none"><x-spinner-15px color="text-primary"/></span>
                                        </div>
                                        <div class="InstallmentDepositToBank-list"></div>
                                        <div class="InstallmentBankCheque-list"></div>
                                        <div class="InstallmentCash-list"></div>
                                    </div>
                                </div>
</div>
`;
                    return row;
                }

                function generateInstallmentDetailsIcon(installment_deposit_to_Bank_count, installment_bank_cheque_count, installment_cash_count) {
                    let cashIMG = `{{ asset('assets/panel/images/icons/cash.svg') }}`;
                    let chequeIMG = `{{ asset('assets/panel/images/icons/cheque.svg') }}`;
                    let depositIMG = `{{ asset('assets/panel/images/icons/deposit.svg') }}`;
                    let row = '';
                    //installment_deposit_to_Bank_count > 0
                    row += `<div class="position-relative installment-details-badge cursor-pointer filter-installment-item ${installment_deposit_to_Bank_count == 0 ? ' disabled ' : ''}" data-filter-by="deposit"
                    ${installment_deposit_to_Bank_count > 0 ? ` onclick="filterBy(this);" ` : ''}  title="واریز به حساب">
                                    <img src="${depositIMG}" alt="">
                                    ${installment_deposit_to_Bank_count > 0 ? `<span class="num-badge">${installment_deposit_to_Bank_count}</span>` : ''}

                                </div>`;

                    //installment_bank_cheque_count > 0
                    row += `<div class="position-relative installment-details-badge cursor-pointer filter-installment-item ${installment_bank_cheque_count == 0 ? ' disabled ' : ''}" data-filter-by="cheque"
                    ${installment_bank_cheque_count > 0 ? ` onclick="filterBy(this);" ` : ''}  title="دریافت چک">
                                   <img src="${chequeIMG}" alt="">
                                    ${installment_bank_cheque_count > 0 ? `<span class="num-badge">${installment_bank_cheque_count}</span>` : ''}

                                </div>`;
                    //installment_cash_count > 0
                    row += `<div class="position-relative installment-details-badge cursor-pointer filter-installment-item  ${installment_cash_count == 0 ? ' disabled ' : ''}" data-filter-by="cash"
                    ${installment_cash_count > 0 ? ` onclick="filterBy(this);" ` : ''}  title="دریافت نقدی">
                                    <img src="${cashIMG}" alt="">
                                    ${installment_cash_count > 0 ? `<span class="num-badge">${installment_cash_count}</span>` : ''}

                                </div>`;

                    return row;
                }

                function generateStatus(status, status_fa) {
                    let row = '';
                    if (status == "Unpaid") {
                        row = `<span class="font-14 fw-normal badge bg-danger" >${status_fa}</span>`;
                    } else if (status == "AskingForPayment") {
                        row = `<span class="font-14 fw-normal badge bg-danger" >${status_fa}</span>`;
                    } else if (status == "Pending") {
                        row = `<span class="font-14 fw-normal badge bg-info" >${status_fa}</span>`;
                    } else if (status == "DifficultyPaying") {
                        row = `<span class="font-14 fw-normal badge bg-danger" >${status_fa}</span>`;
                    } else if (status == "PaidAndReceipt") {
                        row = `<span class="font-14 fw-normal badge bg-primary" >${status_fa}</span>`;
                    } else if (status == "InvoiceAndReceipt") {
                        row = `<span class="font-14 fw-normal badge bg-success" >${status_fa}</span>`;
                    } else if (status == "BorrowAndReceipt") {
                        row = `<span class="font-14 fw-normal badge bg-secondary" >${status_fa}</span>`;
                    } else if (status == "PaidThirdParty") {
                        row = `<span class="font-14 fw-normal badge bg-secondary" >${status_fa}</span>`;
                    } else {
                        row = `<span class="font-14 fw-normal badge bg-soft-secondary" >${status_fa ?? status}</span>`;
                    }
                    return row;
                }

            }
        }

        function FetchDataToQuickShow(object) {
            let target = $(object).attr('data-target-id');
            let parent = $("#" + target);
            let loadingClass = $(object).attr('data-loading-class');
            let ID = $(object).attr('data-id');
            let URL = `/api/panel/v3/installments/${ID}`;
            let parameter = GetParameterFromUrl();
            openLoading(true, loadingClass);
            ajaxSender(URL, 'get', 'get', parameter, function (res) {
                let data = res.data;

                parent.find(".InstallmentDepositToBank-list")
                    .html(generateInstallmentDepositToBankRows(data?.installmentDepositToBank ?? []))
                parent.find(".InstallmentBankCheque-list")
                    .html(generateInstallmentBankChequeRows(data?.installmentBankCheque ?? []))
                parent.find(".InstallmentCash-list")
                    .html(generateInstallmentCashRows(data?.installmentCash ?? []))

                openLoading(false, loadingClass);


                function generateInstallmentDepositToBankRows(data) {
                    if (data.length == 0) return '';
                    let row = ``;
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        return ` <div class="row mb-2 px-2 py-2 rounded-3 h-scale-02 details-item deposit" style="background-color: #f3f7f9 !important">
                                                <div class="col-12 mb-1">
                                                    <div class="d-flex justify-content-start align-items-center gap-2">
                                                        <h5>
                                                        واریز به حساب
                                                        </h5>
                                                        ${
                                                            data?.is_pose ? `<span class="badge badge-soft-primary">
                                                            واریز از طریق کارتخوان
                                                        </span>` : ''
                                                        }

                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('بانک واریز شده', data?.bank_account?.name)}
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('نام دریافت کننده/ذینفع', data?.bank_account?.account_owner)}
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('تاریخ واریز شمسی', data?.date_of_deposit_jalali)}
                                                </div>
                                                <div class="col-md-2">
                                                 ${generateLabelValue('تاریخ واریز میلادی', data?.show_date_of_deposit)}
                                                 </div>

                                                <div class="col-md-2">
                                                 ${generateLabelValue('مبلغ واریز شده (ریال)', (data?.amount && numberFormat(data?.amount)))}
                                                </div>
                                                <div class="col-md-2">
                                                 ${generateLabelValue('مبلغ واریز شده (دلار)', (data?.amount_dollar && numberFormat(data?.amount_dollar)))}
                                                </div>
                                            </div>`;
                    }
                }

                function generateInstallmentBankChequeRows(data) {
                    if (data.length == 0) return '';
                    let row = ``;
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        return ` <div class="row mb-2 px-2 py-2 rounded-3 h-scale-02 details-item cheque" style="background-color: #f3f7f9 !important">
                                                <div class="col-12 mb-1">
                                                    <h5>
                                                        دریافت چک
                                                    </h5>
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('نام دریافت کننده/ذینفع', data?.bank_account?.name)}
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('صادره در وجه', data?.bank_account?.account_owner)}
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('تاریخ دریافت چک', data?.receive_date)}
                                                </div>
                                                <div class="col-md-2">
                                                 ${generateLabelValue('تاریخ سررسید چک', data?.due_date)}
                                                 </div>
                                                <div class="col-md-2">
                                                 ${generateLabelValue('تاریخ وصول چک', data?.receipt_date)}
                                                 </div>

                                                <div class="col-md-2">
                                                 ${generateLabelValue('مبلغ چک (ریال)', numberFormat(data?.amount))}
                                                </div>
                                            </div>`;
                    }
                }

                function generateInstallmentCashRows(data) {
                    if (data.length == 0) return '';
                    let row = ``;
                    data.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        return ` <div class="row mb-2 px-2 py-2 rounded-3 h-scale-02  details-item cash" style="background-color: #f3f7f9 !important">
                                                <div class="col-12 mb-1">
                                                    <h5>
                                                        دریافت نقدی
                                                    </h5>
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('نام دریافت کننده/ذینفع', data?.recipient_user?.full_name)}
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('دریافت به صورت', data?.amount_unit_receive_translation)}
                                                </div>
                                                <div class="col-md-2">
                                                ${generateLabelValue('مبلغ دریافت شده (دلاری)', numberFormat(data?.amount_dollar))}
                                                </div>
                                                <div class="col-md-2">
                                                 ${generateLabelValue('مبلغ دریافت شده (ریالی)', numberFormat(data?.amount_rial))}
                                                 </div>
                                                <div class="col-md-2">
                                                 ${generateLabelValue('تاریخ دریافت (شمسی)', data?.receive_jalali_date)}
                                                 </div>

                                                <div class="col-md-2">
                                                 ${generateLabelValue('تاریخ دریافت (میلادی)', data?.receive_miladi_date)}
                                                </div>
                                            </div>`;
                    }
                }


                function generateLabelValue(label, value) {
                    let rand = Math.floor(Math.random() * (99999999 - 11111111 + 1)) + 11111111;
                    return `<div>
                                <label for="i${rand}" class="text-muted d-block m-0 font-12">${label}</label>
                                <span id="i${rand}" class="text-secondary d-block font-14">${value}</span>
                            </div>`
                }
            });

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
        }

        function filterBy(object) {
            let parent = $(object).closest('div.item');
            let QuickShowBoxParent = parent.find(".installment_quick_show");
            if ($(object).hasClass('active')) {
                $('.filter-installment-item').removeClass('active');
                $('.filter-installment-item').removeClass('f-grayscale-08');
                QuickShowBoxParent.find(".details-item").removeClass("d-none");
            } else {
                $('.filter-installment-item').removeClass('active');
                $('.filter-installment-item').addClass('f-grayscale-08');
                $(object).addClass('active');
                $(object).removeClass('f-grayscale-08');
                QuickShowBoxParent.find(".details-item").addClass("d-none");
                QuickShowBoxParent.find('.' + $(object).attr('data-filter-by')).removeClass("d-none");
            }
        }
    </script>
@endpush



