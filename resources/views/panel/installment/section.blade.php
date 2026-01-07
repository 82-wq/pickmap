@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/persian_calender/jspc-gray.css') }}">

    <style>
        .percalSection a.pcalBtn {
            position: absolute;
            top: 16px;
            right: 16px;
        }

        div#installmentChangeStatus_date_jalali_pDatePicker {
            top: 283px;
            left: 1136px;
            z-index: 1080;
            width: 170px;
            height: 220px;
            position: fixed;
        }
    </style>
@endpush

<div class="card">
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-sm-12 d-flex justify-content-end">
                <a href="{{ MakeFilterDeleteUrl('installments','installment') }}"
                   class="btn btn-outline-danger btn-block mx-1">
                    {{ __("Del filter") }}
                </a>
                @include('components.html.button',[
                    'modal' => true,
                    'target' => 'CreateInstallmentModal',
                    'btnClass'  =>  'btn-danger ',
                    'icon' => 'fe-plus',
                    'title' => 'Pay to VisaPick',
                ])
                @include('components.html.button',[
                    'modal' => true,
                    'target' => 'createBorrowModal',
                    'btnClass'  =>  'btn-info ',
                    'icon' => 'fe-plus',
                    'title' => 'Deposit to the organizations',
                ])
                @include('components.html.button',[
                    'modal' => true,
                    'target' => 'createAssessmentModal',
                    'btnClass'  =>  'btn-primary ',
                    'icon' => 'fe-plus',
                    'title' => 'Pay to assessment',
                ])
                @include('components.html.button',[
                    'modal' => true,
                    'target' => 'createThirdPartyModal',
                    'btnClass'  =>  'btn-success ',
                    'icon' => 'fe-plus',
                    'title' => 'Pay to Third Party',
                ])

            </div>
        </div>
        <div class="row filter_box">
            <div class="col-md-2 col-12">
                <x-category-installment-list filter="{{ False }}" class="urlAddParameterFilterInstallment"
                                             table="installments"
                                             type="installment" id="categoryIdInstallmentCreate2"/>
            </div>

            <div class="col-md-2 col-12">
                @component('components.form.select',[
                    "items" => \App\Constants\InstallmentConstant::Installment_Type,
                    "label" => "Installment Type",
                    "name" => "installment_type",
                    "id" => "installmentTypeFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInstallment ",
                    "selected" => request()->get('installment_type',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.select',[
                    "items" => \App\Constants\InstallmentConstant::Status,
                    "label" => "Status",
                    "name" => "status",
                    "id" => "statusFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInstallment ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.select',[
                    "items" => ['1'=>__("Yes"),''=>__("No")],
                    "itemsKeyValue" => true,
                    "label" => "Has GST",
                    "name" => "has_gst_percentage",
                    "id" => "has_gst_percentageFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInstallment ",
                    "selected" => request()->get('has_gst_percentage',''),
                ])@endcomponent
            </div>

            <div class="col-md-2 col-12 d-none">
                @component('components.form.select',[
                    "items" => \App\Constants\InstallmentConstant::Units,
                    "label" => "Unit",
                    "name" => "unit",
                    "id" => "unitFilterInstallment",
                    'filter' => true,
                    "class" => "urlAddParameterFilterInstallment ",
                    "selected" => request()->get('unit',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.input',[
                    "label" => "از تاریخ",
                    "type" => "date",
                    "name" => "start_date_at",
                    "class" => "urlAddParameterFilterInstallment ",
                     "inputStyle" => 'padding:13px 10px!important;',
                    "value" => request()->get('start_date_at',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                @component('components.form.input',[
                    "label" => "تا تاریخ",
                    "type" => "date",
                    "name" => "end_date_at",
                    "class" => "urlAddParameterFilterInstallment ",
                    "inputStyle" => 'padding:13px 10px!important;',
                    "value" => request()->get('end_date_at',''),
                ])@endcomponent
            </div>

        </div>

        <div id="InstallmentList" class="mx-2">

        </div>

        {{--        @include('components.html.datatable',['columns'=>$columns,'route' => MakeUrl('installments.index')])--}}
    </div>
</div>
@push('js')
    <script src="{{ asset('assets/panel/libs/persian_calender/js-persian-cal.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            fetchInstallments();
        });

        $('.urlAddParameterFilterInstallment').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            fetchInstallments();
        });

        function fetchInstallments() {

            let url = `{{ url('/') }}/api/panel/v3/installments`;
            let parameters = GetParameterFromUrl();
            $("#InstallmentList").html(loadingHtml());
            ajaxSender(url, 'get', 'get', parameters, function (res) {
                let data = res.data;
                $("#InstallmentList").html(generateRows(data));


                function generateRows(data) {
                    if (data.length === 0) return emptyList("چیزی یافت نشد!", "light");
                    let row = ``;
                    data?.map((item) => row += generateRow(item));
                    return row;

                    function generateRow(data) {
                        let DELETE_URL = `{{ url('/') }}/api/panel/v3/installments/${data?.id}`
                        return `<div class="row card-body border bg-light border-light rounded-3 mb-3">
                <div class="col-md-7">
                       <div class="d-flex justify-content-start align-items-center gap-2">
                            <p class="m-0 fw-bold" data-id="${data?.id}" data-bs-toggle="modal"
                               data-bs-target="#showInstallmentModal">${data?.full_name}
                            </p>
                             <span>
                                ${generateCategory(data?.category_type)}
                            </span>
                            <span>
                                ${generateStatus(data?.status)}
                            </span>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="d-flex justify-content-end align-items-center gap-2 mb-2">

                        <div class="d-flex justify-content-end align-items-center gap-1">
                            <a class="action-icon btn-modal"
                               href="javascript:void(0);"
                               data-id="${data?.id}"
                               data-bs-toggle="modal"
                               data-bs-target="#showInstallmentModal">
                                <i class="fa fa-info font-14"></i>
                            </a>
                            <a class="action-icon "
                               href="javascript:void(0);"
                               data-id="${data?.id}"
                               data-bs-toggle="modal"
                               data-bs-target="#editInstallmentModal">
                                <i class="fa fa-pen-alt font-14"></i>
                            </a>
                            <a class="action-icon"
                               data-id="${data?.id}"
                               href="javascript:void(0);"
                               data-href="${DELETE_URL}"
                               title="delete"
                               id="btn_row_${data?.id}"
                               onclick="deleteInstallmentRow(this)">
                                <i class="fa fa-trash-alt font-14"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <p>
                        <span class="text-muted"> مرحله پرداخت مشتری:</span>
                        <span>${data?.payment_step ?? '---'}</span>
                    </p>
                </div>
                <div class="col-md-4">
                    <p class="text-start">
                        <span class="text-muted">مرحله برداشت ویزاپیک:</span>
                        <span>${data?.invoice_step ?? '---'}</span>
                    </p>
                </div>

                <div class="col-md-4">
                    <p class="ltr text-start mb-0">
                        <span class="text-muted">مبلغ کل:</span>
                        <span>${data?.show_full_price} دلار</span>
                    </p>
                </div>

                <div class="col-md-3">
                    <p class="rtl text-start mb-0">
                        <span class="text-muted">شناسه پرداخت:</span>
                        <span class="ltr cursor-pointer" onclick="CopyToClipboard('${data?.deposit_id}')">
                            ${
                            data?.deposit_id
                                ? `${data?.deposit_id} <i class="fa fa-copy"></i>`
                                :'---'
                        }

                        </span>
                    </p>
                </div>

                <div class="col-md-3">
                    <p class="ltr text-start mb-0">
                        <span class="text-muted">مبلغ:</span>
                        <span>${data?.price}</span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p class="ltr text-start mb-0">
                        <span>${data?.gst_percentage}%</span>
                        <span class="text-muted">:GST</span>
                    </p>
                </div>
                <div class="col-md-3">
                    <p class="ltr text-start mb-0">
                        <span>${data?.sure_charge}%</span>
                        <span class="text-muted">:SCH</span>
                    </p>
                </div>
            </div>`;
                    }

                    function generateCategory(data) {
                        let bg = 'bg-soft-secondary text-secondary';
                        let text = '---';
                        if (data == 'assessment') {
                            bg = 'bg-soft-primary text-primary';
                            text = 'اسسمنت'
                        } else if (data == 'installment') {
                            bg = 'bg-soft-danger text-danger';
                            text = 'پرداخت به ویزاپیک'
                        } else if (data == 'borrow') {
                            bg = 'bg-soft-info text-info';
                            text = 'واریز به سازمان مربوطه'
                        } else if (data == 'thirdparty') {
                            bg = 'bg-soft-success text-success';
                            text = 'واریز به شخص ثالث'
                        }

                        return `<span class="font-14 fw-normal  badge ${bg}">${text}</span>`;
                    }

                    function generateStatus(data) {
                        let bg = 'bg-soft-secondary text-secondary';
                        let text = '---';
                        if (data == 'Unpaid') {
                            bg = 'bg-soft-secondary text-secondary';
                            text = 'پرداخت‌نشده'
                        } else if (data == 'AskingForPayment') {
                            bg = 'bg-soft-danger text-danger';
                            text = 'در انتظار پرداخت کلاینت'
                        } else if (data == 'Pending') {
                            bg = 'bg-soft-info text-info';
                            text = 'در انتظار'
                        } else if (data == 'DifficultyPaying') {
                            bg = 'bg-soft-danger text-danger';
                            text = 'مشکلی در پرداخت'
                        } else if (data == 'PaidAndReceipt') {
                            bg = 'bg-soft-success text-success';
                            text = 'پرداخت‌شده'
                        } else if (data == 'InvoiceAndReceipt') {
                            bg = 'bg-soft-success text-success';
                            text = 'برداشت ویزاپیک'
                        } else if (data == 'BorrowAndReceipt') {
                            bg = 'bg-soft-secondary text-secondary';
                            text = 'واریز به سازمان مربوطه'
                        } else if (data == 'PaidThirdParty') {
                            bg = 'bg-soft-success text-success';
                            text = 'واریز به شخص ثالث'
                        }

                        return `<span class="font-14 fw-normal  badge ${bg}">${text}</span>`;
                    }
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
                    let QS = '&' + item.key + '=' + item.value;
                    QueryString += QS;
                })
                return QueryString;
            }
        }

        function deleteInstallmentRow(object) {
            $.confirm({
                title: 'Delete this item?', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger', action: function () {
                            ajaxSender($(object).attr('data-href'), 'post', 'delete', null, function (response) {
                                flash(response.message, 'success');
                                $(object).closest('div.row').remove();
                                fetchInstallments();
                            });
                        }
                    }, cancel: function () {
                    },
                }
            });
        }
    </script>
@endpush
@include('panel.installment.createInstallmentModal')
@include('panel.installment.showInstallmentModal')
@include('panel.installment.editInstallmentModal')

@include('panel.installment.createBorrowModal')
@include('panel.installment.createAssessmentModal')
@include('panel.installment.createThirdPartyModal')


