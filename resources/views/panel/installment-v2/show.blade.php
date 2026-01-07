@extends(panelBladeType(), ["page_title"=> __('Installments')])

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/persian_calender/jspc-gray.css') }}">
    <style>
        #description::placeholder {
            direction: rtl !important;
            text-align: right !important;
        }

        .item_number {
            height: 30px;
            width: 30px;
            display: inline-block;
            background: #f3f7f9;
            border-radius: 100%;
            border: 1px solid #ddd;
            text-align: center;
            align-content: center;
            z-index: 10;
        }

        .item_number.linebefore:before {
            content: ' ';
            /*background: #e1e4e6;*/
            width: 2px;
            height: 190px;
            position: absolute;
            top: -193px;
            z-index: 1;
            border-right: 5px dashed #e1e4e6;
        }

        .item_number.linebeforelong:before {
            content: ' ';
            /*background: #e1e4e6;*/
            width: 2px;
            height: 265px;
            position: absolute;
            top: -265px;
            z-index: 1;
            border-right: 5px dashed #e1e4e6;
        }

        input[type='text'], input[type='number'], input[type='date'] {
            height: 50px !important;
            border-radius: 10px !important;
        }

        .percalSection a.pcalBtn {
            position: absolute;
            top: 16px;
            right: 16px;
        }

        #InstallmentShowPageParent input[type="text"], #InstallmentShowPageParent input[type="date"], #InstallmentShowPageParent input[type="number"], #InstallmentShowPageParent input[type="datetime"], #InstallmentShowPageParent input[type="datetime-local"], #InstallmentShowPageParent textarea, #InstallmentShowPageParent .datepicker {
            font-size: 14px !important;
        }

        .installment-presses-box {
        }

        .installment-presses-box .presses-item {
            width: 100%;
        }

        .installment-presses-box .presses-item .presses-item-text {
            display: block;
            text-align: center;
            width: 100%;
        }

        .installment-presses-box .presses-item .presses-item-check {
            height: 25px;
            width: 25px;
            background: #CCCCCC;
            border-radius: 50%;
            display: block;
            margin: 2px auto 10px;
            position: relative;
        }

        .installment-presses-box .presses-item .presses-item-check:after {
            content: ' ';
            width: 290px;
            height: 1px;
            background: #cccccc;
            display: block;
            position: absolute;
            top: 42%;
            right: 0px;
            z-index: 0;
        }

        .installment-presses-box .presses-item:last-child .presses-item-check:after {
            display: none;
        }

        .installment-presses-box .presses-item .presses-item-check.active {
            background: #17b04d;
        }

        .installment-presses-box .presses-item .presses-item-check.active:after {
            background: #17b04d !important;
        +
        }

        .installment-presses-box .presses-item .presses-item-check.active:before {
            content: '√';
            color: #ffffff;
            position: absolute;
            top: 4px;
            right: 9px;
            z-index: 10;
        }

        @media screen AND (max-width: 1870px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 290px;
            }
        }

        @media screen AND (max-width: 1786px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 270px;
            }
        }

        @media screen AND (max-width: 1600px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 240px;
            }
        }

        @media screen AND (max-width: 1470px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 212px;
            }
        }

        @media screen AND (max-width: 1326px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 187px;
            }
        }

        @media screen AND (max-width: 1064px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 140px;
            }
        }

        @media screen AND (max-width: 918px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 135px;
            }
        }

        @media screen AND (max-width: 766px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 60px;
                right: 200%;
            }
        }

        @media screen AND (max-width: 670px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 60px;
                right: 150%;
            }
        }

        @media screen AND (max-width: 620px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 40px;
                right: 40px;
            }
        }

        @media screen AND (max-width: 500px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 15px;
                right: 40px;
            }
        }

        @media screen AND (max-width: 440px) {
            .installment-presses-box .presses-item .presses-item-check:after {
                width: 0px;
                right: 0px;
            }
        }

        div#installmentChangeStatus_date_jalali_pDatePicker {
            z-index: 1000 !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'items' => [
                    ['url'=>url('/v2/installments'),'title'=>__("Installments")]
                ],
            'active'=> __('Installment Details') ,
        ])@endcomponent
        <div class="card" id="InstallmentShowPageParent">

            <div class="card-body px-4 d-none" id="ApplyFinanceStatusAlert">
                <div class="alert alert-danger rounded-md py-3 font-20 d-block">
                    <img src="/assets/panel/images/close-icon.png" alt="">
                    وضعیت اجرایی پرونده به حالت تعلیق درآمده است.
                </div>
            </div>
            <div class="card-body px-4">
                <div class="d-flex align-items-center justify-content-between mb-5">
                    <h4>
                        <i class="fas fa-retweet me-1" onclick="FetchInstallmentData()"></i>
                        مراحل پیشرفت قسط
                        <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>


                    </h4>
                    <div class="d-flex align-items-start justify-content-end  gap-2">
                        <div style="width: 250px!important;">
                            <select name="labelInstalment"
                                    class="form-control select2"
                                    style="width: 250px!important;"
                                    {{--                                    onchange="UpdateInstallmentLabel(this)"--}}
                                    id="labelInstalment"></select>
                        </div>
                        <div class="position-relative ApplyFinanceStatus-link d-none">
                            <a class="nav-link arrow-none waves-effect waves-light border rounded-md "
                               href="javascript:void(0)"
                               onclick="$(this).closest('.ApplyFinanceStatus-link').find('.ApplyFinanceStatus-body').toggleClass('d-none')">
                                <i class="far fa-bell noti-icon" style="transform: rotateY(180deg);"></i>
                                <span>
                                         تغییر وضعیت پرونده
                                    </span>
                            </a>
                            <div class="rounded-3 bg-white ApplyFinanceStatus-body d-none"
                                 style="box-shadow: 0px 3px 10px 15px #f7f7f7;position: absolute;left: 0; top:55px;z-index: 15">
                                <form href="javascript:void(0)" class="row"
                                      onclick="event.stopPropagation(); event.preventDefault();"
                                      style="width: 500px;padding: 25px" id="ApplyFinanceStatus-section">
                                    <div class="col-md-12 mb-2">
                                        @component('components.form.select',[
                                            'name' => 'stopped_by_finance',
                                            'items' => [0=>__("In progress - Finance"),1=>__("Stopped - Finance")],
                                            'itemsKeyValue' => true,
                                            'pleasechoose' => true,
                                            'label' => 'تغییر وضعیت پرونده به؟',
                                            'required' => 'required',
                                            'styleFormGroup' => 'margin-bottom:0px!important; '
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-12 ">
                                        <button type="button" class="btn btn-primary waves-effect submit"
                                                onclick="UpdateInstallmentFinanceStatus(this);">
                                            تغییر وضعیت
                                            <span class="loadingApplyFinanceStatus d-none"><x-spinner-15px
                                                    color="text-white"/></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="position-relative InstallmentChangeStatus-link">
                            <a class="nav-link arrow-none waves-effect waves-light border rounded-md "
                               href="javascript:void(0)"
                               onclick="$(this).closest('.InstallmentChangeStatus-link').find('.InstallmentChangeStatus-body').toggleClass('d-none')">
                                <i class="far fa-bell noti-icon" style="transform: rotateY(180deg);"></i>
                                <span>
                                        تغییر وضعیت
                                    </span>
                            </a>
                            <div class="rounded-3 bg-white InstallmentChangeStatus-body d-none"
                                 style="box-shadow: 0px 3px 10px 15px #f7f7f7;position: absolute;left: 0; top:55px;z-index: 15">
                                <form href="javascript:void(0)" class="row"
                                      onclick="event.stopPropagation(); event.preventDefault();"
                                      style="min-height: 350px;overflow-y: scroll;width: 500px;padding: 25px"
                                      id="InstallmentChangeStatus-section">
                                    <div class="col-md-12 mb-2">
                                        @component('components.form.select',[
                                            'name' => 'installmentChangeStatus_status',
                                            'id' => 'statusInstallmentChangeStatusModal',
                                            'items' => \App\Constants\InstallmentConstant::INSTALMENT_STATUSES,
                                            'label' => 'Status',
                                            'pleasechoose' => true,
                                            'required' => 'required',
                                            'styleFormGroup' => 'margin-bottom:0px!important; '
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-6 mb-2 percalSection"
                                         onclick="event.stopPropagation(); event.preventDefault();">
                                        <div class="d-flex justify-content-between">
                                            <label class="m-0">
                                                تاریخ شمسی
                                            </label>
                                            <span class="btn-convert"
                                                  onclick="ConvertDateJalaliToMiladi($('input#installmentChangeStatus_date_jalali').val(),'installmentChangeStatus_date');">
                                                            {{ __("convert to miladi") }}
                                                        </span>
                                        </div>
                                        @component('components.form.input',[
                                              'name' => 'installmentChangeStatus_date_jalali',
                                              'autocomplete' => 'off',
                                              'class' => 'percal ',
                                              'required'=> 'required',
                                              'placeholder'=> 'YYYY/MM/DD',
                                              'styleFormGroup' => 'margin-bottom:0px!important; ',
                                          ])@endcomponent
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <div class="d-flex justify-content-between">
                                            <label class="m-0">
                                                تاریخ میلادی
                                            </label>
                                            <span class="btn-convert"
                                                  onclick="ConvertDateMiladiToJalali($('input#installmentChangeStatus_date').val(),'installmentChangeStatus_date_jalali');">
                                                            {{ __("convert to shamsi") }}
                                                        </span>
                                        </div>
                                        @component('components.form.input',[
                                              'name' => 'installmentChangeStatus_date',
                                              'autocomplete' => 'off',
                                              'class' => 'datepicker ',
                                              'required'=> 'required',
                                              'attributes' => 'data-date-format=dd/mm/yyyy ',
                                              'styleFormGroup' => 'margin-bottom:0px!important; ',
                                          ])@endcomponent
                                    </div>
                                    <div class="col-md-12 payment_receipt d-none">
                                        @component('components.form.input',[
                                            'name' => 'installmentChangeStatus_payment_receipt',
                                            'type' => 'file',
                                            'label' => 'Upload deposit receipt',
                                            'class' => 'rounded-3 ',
                                            'inputStyle' => 'height: 53px;',
                                            'attributes' => 'onchange=getFileName(this) '
                                        ])@endcomponent
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        @component('components.form.textarea',[
                                              'name' => 'installmentChangeStatus_description',
                                              'label' => 'توضیحات برای ارسال به کلاینت',
                                              'class' => 'border-light',
                                              'attributes' => 'rows=10 style=line-height:25px; ',
                                              'styleFormGroup' => 'margin-bottom:0px!important; '
                                          ])@endcomponent
                                    </div>
                                    <div class="col-md-12 ">
                                        <button type="button" class="btn btn-primary waves-effect submit"
                                                onclick="UpdateInstallmentChangeStatus(this);">
                                            تغییر وضعیت
                                            <span class="loadingChangeStatus d-none"><x-spinner-15px
                                                    color="text-white"/></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary waves-effect submit"
                                onclick="saveInstallment(this);">
                            {{ __("Save and update") }}
                            <span class="loadingSave d-none"><x-spinner-15px color="text-white"/></span>
                        </button>


                    </div>
                </div>
                <div class="row mb-5">
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">نام کلاینت</label>
                        <p id="client_name" class="text-secondary font-18">...</p>
                    </div>
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">کد ملی</label>
                        <p id="client_national_code" class="text-secondary font-18">...</p>
                    </div>
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">نوع قسط</label>
                        <p id="client_installment_type" class="text-secondary font-18">...</p>
                    </div>
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">عنوان قسط</label>
                        <p id="client_installment_category" class="text-secondary font-18">...</p>
                    </div>
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">ویزا</label>
                        <p id="client_visa" class="text-secondary font-18">...</p>
                    </div>
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">قیمت</label>
                        <p id="client_installment_price" class="text-secondary font-18">...</p>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex justify-content-start gap-2">
                            <div>
                                <label for="client_name" class="text-muted font-16 mb-0 mx-0">GST</label>
                                <p id="client_installment_gst" class="text-secondary font-18">...</p>
                            </div>
                            <div>
                                <label for="client_name" class="text-muted font-16 mb-0 mx-0">SCH</label>
                                <p id="client_installment_sch" class="text-secondary font-18">...</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="client_name" class="text-muted font-16 mb-0 mx-0">مبلغ کل</label>
                        <p id="client_installment_final_price" class="text-secondary font-18">...</p>
                    </div>
                </div>
                <div class="row mb-5 mx-5">
                    <div
                        class="col-md-10 m-auto w-100 d-inline-flex justify-content-between installment-presses-box {{ auth()->user()->lang == 'fa' ? 'rtl' : 'ltr' }}"
                        id="installment-presses-box">
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-9 ps-0">
                        <label for="description" title="توضیحات" class="">
                            توضیحات حسابدار (برای کلاینت ارسال نمیشود)
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  id="description"
                                  dir="auto"
                                  style="line-height: 1.5"
                                  placeholder="...توضیحات خود را بنویسید"
                                  class="form-control rounded-3 "
                                  aria-hidden="true"></textarea>
                    </div>
                    <div class="col-md-3 d-grid align-items-end align-content-end">
                        <div class="d-flex justify-content-between w-100">
                            <label for="">
                                تاریخ یادآوری
                            </label>
                            <div class="form-check form-switch" title='Toggle'>
                                <input type="checkbox" class="form-check-input" id="status_reminder_date"
                                       onchange="changeReminder(this);"/>
                            </div>
                        </div>
                        <div class=" w-100">
                            <input type="text" class="form-control text-center datepicker border" autocomplete="off"
                                   name="reminder_date" id="reminder_date">
                        </div>
                    </div>
                </div>
                <div class="mb-4" id="installmentLog">
                    <div class="row">
                        <div class="col">

                            <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">

                                <div class="col-sm-1 text-start">
                                    <h5>ردیف</h5>
                                </div>


                                <div class="col-sm-2  text-start">
                                    <h5>تاریخ</h5>
                                </div>


                                <div class="col-sm-2  text-start">
                                    <h5>توضیحات</h5>
                                </div>


                                <div class="col-sm-1 text-start ">
                                    <h5>لینک</h5>
                                </div>


                                <div class="col-sm-2 text-start">
                                    <h5>ایجاد کننده</h5>
                                </div>

                                <div class="col-sm-2  text-start">
                                    <h5>تاریخ ایجاد</h5>
                                </div>


                                <div class="col text-end">
                                    <h5>وضعیت</h5>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12" id="installmentLogListItems"></div>
                    </div>
                    <div class="page-options d-flex flex-wrap align-items-center mt-4">
                        <div class="flex-fill">
                            <ul class="pagination pagination-success mb-0 simple-pagination" id="pagination"></ul>
                        </div>
                        <div id="numberResult"></div>
                        <div class="d-flex align-items-center gap-2">

                            <label for="limit"></label>
                            <span class="loading d-none"><x-spinner-15px color="text-primary"/></span>

                            @component('components.form.select',[
                                    "items" => [5,10,20,30,40,50,100,200,500],
                                    "name" => "limit",
                                    "id" => "limit",
                                    "class" => "urlAddParameterFilterInstallment ",
                                    "selected" => request()->get('limit','5'),
                                ])@endcomponent
                            <style>
                                .page-options .form-group {
                                    margin-bottom: 0 !important;
                                }
                            </style>
                        </div>
                    </div>


                </div>

                <hr>

                <div>
                    <h4 class="my-4">
                        جزئیات دریافت قسط
                    </h4>

                </div>

                <div class="InstallmentDepositToBank-Section mb-4" id="InstallmentDepositToBank-Section">
                    <div id="accordionOne" class="mb-3">
                        <div class="card bg-light border mb-1">
                            <div class="" id="headingOne">
                                <a class="text-dark d-flex justify-content-between px-3 py-2 font-20"
                                   data-bs-toggle="collapse" href="#collapseOne" aria-expanded="false">
                                    <span>واریز به حساب</span>
                                    <span><i class="fas fa-angle-up"></i></span>
                                </a>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                 data-bs-parent="#accordionOne">
                                <div class="card-body">
                                    <div id="InstallmentDepositToBank-list">

                                    </div>
                                    <hr>
                                    <div
                                        class="w-100 d-flex gap-3 justify-content-between align-items-center InstallmentDepositToBankItem InstallmentDetailsSection"
                                        id="InstallmentDepositToBank-0">
                                        <div class="flex-fill">
                                            <div class="row">
                                                <div class="col-sm-3 mb-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <label class="m-0" for="third_party_yes">
                                                            بانک واریز شده
                                                        </label>
                                                        <div>
                                                            <label for="is_pose" class="d-flex text-sm align-items-center gap-1">
                                                                <input type="checkbox" name="is_pose" id="is_pose">
                                                               <span> واریز از طریق کارتخوان</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <select
                                                        class="form-control select2 bank_account_id bank_account_id_new"
                                                        name="bank_account_id" id="bank_account_id"
                                                        onchange="PutDataBankAccount(this);"></select>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label class="m-0">
                                                        نام دریافت کننده/ذینفع
                                                    </label>
                                                    <input class="form-control rounded-2 account_owner disabled"
                                                           disabled="disabled" name="account_owner" id="account_owner"
                                                           type="text">
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="m-0">
                                                        شماره حساب ذینفع
                                                    </label>
                                                    <input class="form-control rounded-2 account_number disabled"
                                                           disabled="disabled" id="account_number" name="account_number"
                                                           type="text">
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="d-flex justify-content-between">
                                                        <label class="m-0">
                                                            تاریخ واریز شمسی
                                                        </label>
                                                        <span class="btn-convert"
                                                              onclick="ConvertDateJalaliToMiladi($('input#date_of_deposit_jalali_0').val(),'date_of_deposit_0');">
                                                            {{ __("convert to miladi") }}
                                                        </span>
                                                    </div>

                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2  date_of_deposit_jalali ltr"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            placeholder="YYYY/MM/DD" name="date_of_deposit_jalali"
                                                            id="date_of_deposit_jalali_0">
                                                        <span class="loadingJalali_0 position-absolute d-none"
                                                              style="top: 16px;right: 16px;">
                                                            <x-spinner-15px color="text-primary"/>
                                                        </span>
                                                    </div>

                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="d-flex justify-content-between">
                                                        <label class="m-0">
                                                            تاریخ واریز میلادی
                                                        </label>
                                                        <span class="btn-convert"
                                                              onclick="ConvertDateMiladiToJalali($('input#date_of_deposit_0').val(),'date_of_deposit_jalali_0');">
                                                            {{ __("convert to shamsi") }}
                                                        </span>
                                                    </div>
                                                    <input class="form-control rounded-2 datepicker date_of_deposit"
                                                           placeholder="YYYY/MM/DD" name="date_of_deposit"
                                                           id="date_of_deposit_0" type="text" data-provide="datepicker">
                                                </div>
                                                <div class="col-sm-3">
                                                    <label class="m-0">
                                                        مبلغ واریز شده (دلاری)
                                                    </label>
                                                    <input class="form-control rounded-2 ltr" dir="ltr"
                                                           name="amount_dollar"
                                                           id="amount_dollar"
                                                           onkeyup="returnNumberFormat(this)" type="text">
                                                </div>
                                                <div class="col-sm-3">
                                                    <label class="m-0">
                                                        مبلغ واریز شده (ریال)
                                                    </label>
                                                    <input class="form-control rounded-2 ltr" dir="ltr" name="amount"
                                                           id="amount"
                                                           onkeyup="returnNumberFormat(this)" type="text">
                                                </div>
                                                <div class="col-sm-11">
                                                    <label class="m-0">
                                                        توضیحات
                                                    </label>
                                                    <input class="form-control rounded-2" id="description"
                                                           name="description" type="text">
                                                </div>
                                                <div
                                                    class="col-sm-1 gap-3 d-flex align-items-center justify-content-end"
                                                    style="padding-top: 17px;">
                                                    <button type="button" class="btn btn-primary waves-effect submit"
                                                            onclick="saveInstallmentDepositToBank(this);">
                                                        {{ __("Save") }}
                                                        <span class="loadingSaveInstallmentDepositToBank d-none"><x-spinner-15px
                                                                color="text-white"/></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="InstallmentBankCheque-Section mb-4" id="InstallmentBankCheque-Section">
                    <div id="accordionTow" class="mb-3">
                        <div class="card bg-light border mb-1">
                            <div class="" id="headingTwo">
                                <a class="text-dark d-flex justify-content-between px-3 py-2 font-20"
                                   data-bs-toggle="collapse" href="#collapseTwo" aria-expanded="false">
                                    <span>دریافت چک</span>
                                    <span><i class="fas fa-angle-up"></i></span>
                                </a>
                            </div>

                            <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo"
                                 data-bs-parent="#accordionTow" style="">
                                <div class="card-body">
                                    <div id="InstallmentBankCheque-list">

                                    </div>
                                    <hr>
                                    <div
                                        class="w-100 d-flex gap-3 justify-content-between align-items-center InstallmentBankChequeItem InstallmentDetailsSection"
                                        id="InstallmentBankCheque-0">
                                        <div class="flex-fill">
                                            <div class="row">
                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0" for="third_party_yes">
                                                        نام بانک دریافت کننده/ذینفع
                                                    </label>
                                                    <select
                                                        class="form-control select2 bank_account_id bank_account_id_new"
                                                        name="bank_account_id" id="bank_account_id_check"
                                                        onchange="PutDataBankAccount(this);"></select>
                                                </div>
                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        مبلغ چک (ریال)
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="form-control rounded-2 ltr amount"
                                                            dir="ltr" type="text"
                                                            onkeyup="returnNumberFormat(this)"
                                                            data-id="0"
                                                            name="amount"
                                                            id="amount">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6 mb-2">
                                                    <label class="m-0">
                                                        شماره چک/شناسه صیادی
                                                    </label>
                                                    <input class="form-control rounded-2 cheque_number ltr" dir="ltr"
                                                           name="cheque_number" id="cheque_number_0"
                                                           type="text">
                                                </div>

                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        تاریخ دریافت چک
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2 ltr receive_date"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            placeholder="YYYY/MM/DD" name="receive_date"
                                                            id="receive_date_0">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        تاریخ سررسید چک
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2 ltr due_date"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            placeholder="YYYY/MM/DD" name="due_date"
                                                            id="due_date_0">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0" for="third_party_yes">
                                                        وضعیت نهایی چک
                                                    </label>
                                                    <select
                                                        class="form-control select2 bank_account_id cheque_status_new"
                                                        name="status" id="cheque_status"
                                                        onchange="PutDataBankAccount(this);"></select>
                                                </div>

                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        تاریخ تغییر وضعیت
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2 ltr status_date"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            placeholder="YYYY/MM/DD" name="status_date"
                                                            id="status_date_0">
                                                    </div>
                                                </div>

                                                <div class="col-sm-11">
                                                    <label class="m-0">
                                                        توضیحات
                                                    </label>
                                                    <input class="form-control rounded-2 description" id="description"
                                                           name="description" type="text">
                                                </div>
                                                <div
                                                    class="col-sm-1 gap-3 d-flex align-items-center justify-content-end"
                                                    style="padding-top: 17px;">
                                                    <button type="button" class="btn btn-primary waves-effect submit"
                                                            onclick="saveInstallmentBankCheque(this);">
                                                        {{ __("Save") }}
                                                        <span class="loadingSaveInstallmentBankCheque d-none"><x-spinner-15px
                                                                color="text-white"/></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="InstallmentCash-Section" id="InstallmentCash-Section">
                    <div id="accordionThree" class="mb-3">
                        <div class="card bg-light border mb-1">
                            <div class="" id="headingThree">
                                <a class="text-dark d-flex justify-content-between px-3 py-2 font-20"
                                   data-bs-toggle="collapse" href="#collapseThree" aria-expanded="false">
                                    <span>دریافت نقدی</span>
                                    <span><i class="fas fa-angle-up"></i></span>
                                </a>
                            </div>

                            <div id="collapseThree" class="collapse show" aria-labelledby="headingThree"
                                 data-bs-parent="#accordionThree" style="">
                                <div class="card-body">
                                    <div id="InstallmentCash-list">

                                    </div>
                                    <hr>
                                    <div
                                        class="w-100 d-flex gap-3 justify-content-between align-items-center InstallmentCashItem InstallmentDetailsSection"
                                        id="InstallmentCash-0">
                                        <div class="flex-fill">
                                            <div class="row">
                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0" for="third_party_yes">
                                                        نام دریافت‌کننده/ذینفع
                                                    </label>
                                                    <select
                                                        class="form-control select2 recipient_user_id  recipient_user_id_new"
                                                        name="recipient_user_id" id="recipient_user_id_0"></select>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label class="m-0">
                                                        دریافت به صورت
                                                    </label>
                                                    <select
                                                        class="form-control select2 amount_unit_receive amount_unit_receive_new"
                                                        name="amount_unit_receive" id="amount_unit_receive_0"></select>
                                                </div>
                                                <div class="col-sm-2">
                                                    <label class="m-0">
                                                        مبلغ دریافت شده (دلاری)
                                                    </label>
                                                    <div class="position-relative">
                                                        <input
                                                            class="form-control rounded-2 ltr amount_dollar"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            onkeyup="returnNumberFormat(this)"
                                                            placeholder="" name="amount_dollar"
                                                            id="amount_dollar_0">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <label class="m-0">
                                                        معادل دلار استرالیا
                                                    </label>
                                                    <div class="position-relative">
                                                        <input
                                                            class="form-control rounded-2 ltr amount_dollar_aud"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            onkeyup="returnNumberFormat(this)"
                                                            placeholder="" name="amount_dollar_aud"
                                                            id="amount_dollar_aud_0">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <label class="m-0">
                                                        مبلغ دریافت شده (ریالی)
                                                    </label>
                                                    <div class="position-relative">
                                                        <input
                                                            class="form-control rounded-2 ltr amount_rial"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            onkeyup="returnNumberFormat(this)"
                                                            placeholder="" name="amount_rial"
                                                            id="amount_rial_0">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="d-flex justify-content-between">
                                                        <label class="m-0">
                                                            تاریخ دریافت (شمسی)
                                                        </label>
                                                        <span class="btn-convert"
                                                              onclick="ConvertDateJalaliToMiladi($('input#receive_jalali_date_0').val(),'receive_miladi_date_0');">
                                                            {{ __("convert to miladi") }}
                                                        </span>
                                                    </div>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2  receive_jalali_date ltr"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            placeholder="YYYY/MM/DD" name="receive_jalali_date"
                                                            id="receive_jalali_date_0">
                                                        <span class="loadingJalali_0 position-absolute d-none"
                                                              style="top: 16px;right: 16px;">
                                                            <x-spinner-15px color="text-primary"/>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="d-flex justify-content-between">
                                                        <label class="m-0">
                                                            تاریخ دریافت (میلادی)
                                                        </label>
                                                        <span class="btn-convert"
                                                              onclick="ConvertDateMiladiToJalali($('input#receive_miladi_date_0').val(),'receive_jalali_date_0');">
                                                            {{ __("convert to shamsi") }}
                                                        </span>
                                                    </div>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="form-control rounded-2 ltr receive_miladi_date datepicker"
                                                            dir="ltr" type="text"
                                                            data-id="0"
                                                            placeholder="YYYY/MM/DD" name="receive_miladi_date"
                                                            id="receive_miladi_date_0" data-provide="datepicker">
                                                    </div>
                                                </div>

                                                <div class="col-sm-5">
                                                    <label class="m-0">
                                                        توضیحات
                                                    </label>
                                                    <input class="form-control rounded-2 description" id="description"
                                                           name="description" type="text">
                                                </div>
                                                <div
                                                    class="col-sm-1 gap-3 d-flex align-items-center justify-content-end"
                                                    style="padding-top: 17px;">
                                                    <button type="button" class="btn btn-primary waves-effect submit"
                                                            onclick="saveInstallmentCash(this);">
                                                        {{ __("Save") }}
                                                        <span class="loadingSaveInstallmentCash d-none"><x-spinner-15px
                                                                color="text-white"/></span>
                                                    </button>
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
        </div>
    </div>

@endsection


@push('js')
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.simplePagination.js') }}"
            type="text/javascript"></script>
    <script src="{{ asset('/assets/panel/libs/pagination/jquery.twbsPagination.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/panel/libs/persian_calender/js-persian-cal.min.js') }}"></script>
    <script>
        //main section
        let InstallmentShowPageParent = $("#InstallmentShowPageParent")
        let INSTALLMENT_ID = {{ $id }};
        let VISA_ID = 0;
        let APPLY_ID = 0;
        let USER_ID = 0;
        //log section
        let INSTALLMENT_LOG_parent = $("#installmentLog");
        let INSTALLMENT_LOG_current_page = "{{ request()->get('page','1') }}";
        let INSTALLMENT_LOG_limit = "{{ request()->get('limit','5') }}";

        $(document).ready(function () {

            setTimeout(function () {
                FetchInstallmentData(INSTALLMENT_LOG_current_page);
                reloadPersianCalender();
            }, 1000);

        });

        function reloadPersianCalender() {
            new AMIB.persianCalendar('installmentChangeStatus_date_jalali', {
                // extraInputID: 'installmentChangeStatus_date',
                // extraInputFormat: 'YYYY/MM/DD',
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#installmentChangeStatus_date_jalali").val(val);
                }
            });

            new AMIB.persianCalendar('date_of_deposit_jalali_0', {
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#date_of_deposit_jalali_0").val(val);
                }
            });
            new AMIB.persianCalendar('due_date_0', {
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#due_date_0").val(val);
                }
            });
            new AMIB.persianCalendar('receive_date_0', {
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#receive_date_0").val(val);
                }
            });
            // new AMIB.persianCalendar('receipt_date_0', {
            //     onchange: function (pdate) {
            //         let Year = parseInt(pdate[0]);
            //         let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
            //         let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
            //         let val = Year + '/' + Month + '/' + Day;
            //         $("#receipt_date_0").val(val);
            //     }
            // });
            new AMIB.persianCalendar('receive_jalali_date_0', {
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#receive_jalali_date_0").val(val);
                }
            });
            new AMIB.persianCalendar('status_date_0', {
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#status_date_0").val(val);
                }
            });
        }

        function refactorJalaliDate(ID) {
            let val = $("#" + ID).val();
            val = val.split('/');
            let Year = val[0];
            let Month = val[1] > 10 ? '0' + val[1] : val[1];
            let Day = val[2] > 10 ? '0' + val[2] : val[2];
            val = Year + '/' + Month + '/' + Day;
            $("#" + ID).val(val)
        }

        $('.urlAddParameterFilterInstallment').change(function (e) {
            urlAddParameter($(this).attr('name'), $(this).val());
            urlAddParameter('page', 1);
            FetchInstallmentData(1);
        });

        $("#statusInstallmentChangeStatusModal").on("change", function (event) {
            if ($(this).val() == "AskingForPayment") {
                InstallmentShowPageParent.find('div.payment_receipt').removeClass('d-none');
            } else {
                InstallmentShowPageParent.find('div.payment_receipt').addClass('d-none');
                InstallmentShowPageParent.find("input#installmentChangeStatus_payment_receipt").val(null);
            }
        })

        function getFileName(object) {
            let filename = InstallmentShowPageParent.find('#installmentChangeStatus_payment_receipt')[0].files.length ? InstallmentShowPageParent.find('#installmentChangeStatus_payment_receipt')[0].files[0].name : "";
            $("#installmentChangeStatus_payment_receipt-alert-text").html(filename);
        }

        function FetchInstallmentData(INSTALLMENT_LOG_current_page) {
            let URL = `/api/panel/v3/installments/${INSTALLMENT_ID}`;
            let parameter = GetParameterFromUrl();
            openLoading(true, 'loading');
            ajaxSender(URL, 'get', 'get', parameter, function (res) {
                let data = res.data;
                VISA_ID = data?.installment?.visa_id;
                APPLY_ID = data?.installment?.apply_id;
                USER_ID = data?.installment?.user_id;

                if (data?.installment?.stopped_by_finance != null) {
                    $("#ApplyFinanceStatusAlert").removeClass('d-none');
                } else {
                    $("#ApplyFinanceStatusAlert").addClass('d-none');
                }
                //generate label
                InstallmentShowPageParent.find("#labelInstalment").html(generateLabelSelect(data?.labels_translate, data?.installment?.label)).select2();
                // InstallmentShowPageParent.find('#labelInstalment').val(data?.installment?.label).change();
                InstallmentShowPageParent.find('#labelInstalment').attr('onchange', 'UpdateInstallmentLabel(this)');
                InstallmentShowPageParent.find("#InstalmentLog").html(generateInstalmentLog(data?.installment_log));

                //user data
                InstallmentShowPageParent.find("#client_name").html(data?.installment?.user?.full_name);
                InstallmentShowPageParent.find("#client_national_code").html(data?.installment?.user?.national_code);
                InstallmentShowPageParent.find("#client_installment_type").html(generateInstallmentType(data?.installment?.category_type));
                InstallmentShowPageParent.find("#client_installment_category").html(data?.installment?.full_name);
                InstallmentShowPageParent.find("#client_visa").html(data?.installment?.visa?.just_name);
                InstallmentShowPageParent.find("#client_installment_price").html(preDollar(numberFormat(data?.installment?.price ?? 0)));
                InstallmentShowPageParent.find("#client_installment_gst").html('%' + data?.installment?.gst_percentage);
                InstallmentShowPageParent.find("#client_installment_sch").html('%' + data?.installment?.sure_charge);
                InstallmentShowPageParent.find("#client_installment_final_price").html(preDollar(numberFormat(data?.installment?.show_full_price ?? 0)));

                InstallmentShowPageParent.find("#description").val(data?.installment?.description);
                if (data?.installment?.reminder_date != null) {
                    InstallmentShowPageParent.find("#status_reminder_date").prop('checked', true);
                } else {
                    InstallmentShowPageParent.find("#status_reminder_date").prop('checked', false);
                }
                InstallmentShowPageParent.find("#reminder_date").val(data?.installment?.reminder_date_show);

                //generate bank account list
                localStorage.setItem('bank_account', JSON.stringify(data?.bank_account));
                localStorage.setItem('users_accountantAgent', JSON.stringify(data?.users_accountantAgent));
                localStorage.setItem('installment_price_unit_translate', JSON.stringify(data?.installment_price_unit_translate));
                localStorage.setItem('installment_cheque_status', JSON.stringify(data?.installment_cheque_status));
                //InstallmentDepositToBank-list

                InstallmentShowPageParent.find("#InstallmentDepositToBank-list")
                    .html(generateInstallmentDepositToBankRows(data?.installmentDepositToBank ?? []))
                InstallmentShowPageParent.find("#InstallmentBankCheque-list")
                    .html(generateInstallmentBankChequeRows(data?.installmentBankCheque ?? []))
                InstallmentShowPageParent.find("#InstallmentCash-list")
                    .html(generateInstallmentCashRows(data?.installmentCash ?? []))

                InstallmentShowPageParent.find(".bank_account_id_new").html(generateBankAccountOption(data?.bank_account))
                InstallmentShowPageParent.find(".recipient_user_id_new").html(generateUserAccountAgentOption(data?.users_accountantAgent))
                // InstallmentShowPageParent.find(".issued_user_id_new").html(generateUserAccountAgentOption(data?.users_accountantAgent))
                InstallmentShowPageParent.find(".cheque_status_new").html(generateInstallmentChequeStatusOption(data?.installment_cheque_status))
                InstallmentShowPageParent.find(".amount_unit_receive_new").html(generatePriceUnitOption(data?.installment_price_unit_translate))

                InstallmentShowPageParent.find("#installment-presses-box").html(generateStep(data?.installment?.status_list));

                openLoading(false, 'loading');
                reloadSelect2();
                // delayToRun(function (){reloadPersianCalender();},1500)
            });

            function generateStep(data) {
                let section = '';
                $.each(data, function (key, value) {
                    section += `<div class="presses-item">
                            <span class="presses-item-check ${value.is_completed === true ? 'active' : ''}"></span>
                            <span class="presses-item-text" >
                                ${value.text}
                            </span>
                        </div>`
                });
                return section;
            }

            function generateBankAccountOption(data, selected) {
                if (data.length == 0) return '';
                let row = '<option hidden>لطفا انتخاب کنید</oprion>';
                data.map((item) => row += generateRow(item, selected));
                return row;

                function generateRow(data, selected) {
                    return `<option value="${data.id}"
                                    ${data.id == selected ? 'selected=selected ' : ''}
                                    data-name="${data.name}"
                                    data-account_number="${data.account_number}"
                                    data-cart_number="${data.cart_number}"
                                    data-sheba_number="${data.sheba_number}"
                                    data-account_owner="${data.account_owner}" >
${data.name} (${data.account_number ?? '---'}) - (${data?.account_owner})</option>`;
                }
            }


            function generateInstallmentChequeStatusOption(data, selected) {
                if (data.length == 0) return '';
                let row = '<option hidden>لطفا انتخاب کنید</oprion>';
                data.map((item) => row += generateRow(item, selected));
                return row;

                function generateRow(data, selected) {
                    return `<option value="${data.key}"
                                    ${data.key == selected ? 'selected=selected ' : ''}
                                    data-name="${data.key}">${data.translate}</option>`;
                }
            }

            function generateUserAccountAgentOption(data, selected) {
                if (data.length == 0) return '';
                let row = '<option hidden>لطفا انتخاب کنید</oprion>';
                data.map((item) => row += generateRow(item, selected));
                return row;

                function generateRow(data, selected) {
                    return `<option value="${data.id}"
                                    ${data.id == selected ? 'selected=selected ' : ''}
                                    data-name="${data.full_name}">${data.full_name}</option>`;
                }
            }

            function generatePriceUnitOption(data, selected) {
                if (data.length == 0) return '';
                let row = '<option hidden>لطفا انتخاب کنید</oprion>';
                data.map((item) => row += generateRow(item, selected));
                return row;

                function generateRow(data, selected) {
                    return `<option value="${data?.key}"
                                    ${data?.key == selected ? 'selected=selected ' : ''}>${data?.translate}</option>`;
                }
            }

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
                    if (item.key == 'limit') INSTALLMENT_LOG_limit = item.value;
                    let QS = '&' + item.key + '=' + item.value;
                    // if(item.key == 'visa_id') $(".visa_id").val(item.value).change().trigger();
                    QueryString += QS;
                })
                return QueryString;
            }

            function generateInstallmentType(data) {
                switch (data) {
                    case 'thirdparty':
                        return "{{__("Pay to Third Party")}}"
                        break;
                    case 'assessment':
                        return "{{__("assessment")}}"
                        break;
                    case 'borrow':
                        return "{{ __("Deposit to the immigration office") }}"
                        break;
                    case 'installment':
                        return "{{ __("Pay to VisaPick") }}"
                        break;
                    default:
                        return "";
                }
            }

            function generateLabelSelect(data, selected) {
                if (data.length == 0) return '';
                let row = '<option hidden>انتخاب کنید</option>';
                data.map((item) => row += generateLabelSelectItem(item));
                return row;

                function generateLabelSelectItem(data) {
                    return `<option value="${data?.key}" ${data?.key == selected ? 'selected' : ''}>${data?.translate}</option>`
                }
            }

            function generateInstalmentLog(response) {
                let recordsTotal = response.total;
                INSTALLMENT_LOG_parent.find("#installmentLogListItems").html(generateInstallmentLogListRows(response?.data ?? []));
                INSTALLMENT_LOG_parent.find("#numberResult").html("<h5> <span class='text-muted'>{{ __("Number of results") }}:</span> <span>" + recordsTotal + "</span></h5>")
                paginate((parseInt(recordsTotal) / parseInt(INSTALLMENT_LOG_limit)), parseInt(INSTALLMENT_LOG_current_page));

                function paginate(max, currentPage, callback) {
                    let maxPage = Math.ceil(max);
                    $('#pagination').pagination({
                        items: maxPage,
                        currentPage: currentPage,
                        cssStyle: '',
                        prevText: '<span aria-hidden="true">&laquo;</span>',
                        nextText: '<span aria-hidden="true">&raquo;</span>',
                        onPageClick: function (page, evt) {
                            INSTALLMENT_LOG_current_page = page;
                            history.pushState(null, null, URL_add_parameter(location.href, 'page', INSTALLMENT_LOG_current_page));
                            FetchInstallmentData(INSTALLMENT_LOG_current_page);
                        }
                    });
                }

                function generateInstallmentLogListRows(data) {
                    if (data.length == 0) return emptyList('{{ __("Empty") }}');
                    let row = '';
                    data.map((item, key) => row += generateRow(item, key))
                    return row;

                    function generateRow(value, key) {
                        let row = `<div class="row align-items-center mb-2 px-2 py-1 border border-2 border-light text-dark item" >
                                    <div class="col-sm-1 d-flex align-items-center">${key++}</div>
                                    <div class="col-sm-2 d-flex gap-2 align-items-center">
                                        <span class="d-inline-block"> ${value?.show_date} </span>
                                        <span class="d-inline-block font-12">${value?.date_jalali != null ? `(${value?.date_jalali})` : ''}</span>
                                    </div>
                                    <div class="col-sm-2 d-flex align-items-center">${value?.description ?? '---'}</div>
                                    <div class="col-sm-1 d-flex align-items-center">
                                        ${
                            value?.link != null ? `<a href="javascript:void(0)" onclick="openWindow('${value.url}')">نمایش فایل</a>` : ''
                        }
                                    </div>
                                    <div class="col-sm-2 d-flex align-items-center">${value?.creator?.full_name}</div>
                                    <div class="col-sm-2 d-flex align-items-center">${value?.show_created_at}</div>
                                    <div class="col d-flex align-items-center justify-content-end">
                                        ${value.status_fa}
                                    </div>
                                </div>
`;
                        return row;
                    }
                }

            }

            function generateInstallmentDepositToBankRows(data) {
                if (data.length == 0) return emptyList("{{ __("Empty") }}");
                InstallmentShowPageParent.find("#collapseOne").addClass('collapsed show')
                let row = ``;
                data.map((item, key) => row += generateRow(key, item));
                return row;

                function generateRow(key, data) {
                    return ` <div class="w-100 d-flex gap-3 justify-content-between align-items-top mb-5 InstallmentDepositToBankItem InstallmentDetailsSection" id="InstallmentDepositToBank-${data?.id}">
                                            <div class="position-relative">
                                                <span class="item_number ${key > 0 ? 'linebefore' : ''}">${key + 1}</span>
                                            </div>
                                            <div class="flex-fill">
                                                <div class="row">
                                                    <div class="col-sm-3 mb-2">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <label class="m-0" for="third_party_yes">
                                                                    بانک واریز شده
                                                            </label>
                                                            <div>
                                                                <label for="is_pose" class="d-flex text-sm align-items-center gap-1">
                                                                    <input type="checkbox"
                                                                            value="1"
                                                                            ${data?.is_pose ? 'checked' : ''}
                                                                            name="is_pose" id="is_pose">
                                                                   <span> واریز از طریق کارتخوان</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <select class="form-control select2 bank_account_id" onchange="PutDataBankAccount(this);" name="bank_account_id" id="bank_account_id-${data?.id}_${Math.floor(Math.random() * 100000) + 1}">
                                                            ${generateBankAccountOption(JSON.parse(localStorage.getItem('bank_account')), data?.bank_account_id)}
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <label class="m-0">
                                                            نام دریافت کننده/ذینفع
                                                        </label>
                                                        <input class="form-control rounded-2 account_owner" type="text" disabled value="${data?.bank_account?.account_owner}">
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <label class="m-0">
                                                            شماره حساب ذینفع
                                                        </label>
                                                        <input class="form-control rounded-2 account_number" type="text" disabled value="${data?.bank_account?.account_number}">
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <label class="m-0">
                                                            تاریخ واریز شمسی
                                                        </label>
                                                        <div class="position-relative">
                                                            <input class="form-control rounded-2 ltr date_of_deposit_jalali "
                                                            oninput="ConvertToMiladi(this);"
                                                            data-id="${data?.id}"
                                                            id="date_of_deposit_jalali_${data?.id}" name="date_of_deposit_jalali"
                                                            dir="ltr" type="text" value="${data?.date_of_deposit_jalali}">
                                                                <span class="loadingJalali_${data?.id} position-absolute d-none"
                                                                      style="top: 16px;right: 16px;">
                                                                    <x-spinner-15px color="text-primary"/>
                                                                </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <label class="m-0">
                                                            تاریخ واریز میلادی
                                                        </label>
                                                        <input class="form-control rounded-2 datepicker date_of_deposit "  name="date_of_deposit" id="date_of_deposit" placeholder="YYYY/MM/DD" type="text" data-provide="datepicker" value="${data?.show_date_of_deposit}">
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <label class="m-0">
                                                            مبلغ واریز شده (دلاری)
                                                        </label>
                                                        <input class="form-control rounded-2 amount_dollar ltr" name="amount_dollar" id="amount_dollar" dir="ltr"
                                                         onkeyup="returnNumberFormat(this)" type="text" value="${data?.amount_dollar != null ? numberFormat(data?.amount_dollar) : ''}">
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <label class="m-0">
                                                            مبلغ واریز شده (ریال)
                                                        </label>
                                                        <input class="form-control rounded-2 amount ltr" name="amount" id="amount" dir="ltr"
                                                         onkeyup="returnNumberFormat(this)" type="text" value="${data?.amount != null ? numberFormat(data?.amount) : ''}">
                                                    </div>
                                                    <div class="col-sm-11">
                                                        <label class="m-0">
                                                            توضیحات
                                                        </label>
                                                        <input class="form-control rounded-2 description" name="description" id="description"
                                                                    type="text" value="${data?.description ?? ''}" >
                                                    </div>
                                                    <div class="col-sm-1 gap-2 d-flex align-items-center justify-content-end" style="padding-top: 17px;">
                                                        <a href="javascript:void(0)"
                                                            data-id="${data?.id}"
                                                            onclick="DeleteInstallmentDepositToBank(this);"
                                                            class="btn btn-soft-danger">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                                        <a href="javascript:void(0)"  data-id="${data?.id}"  onclick="UpdateInstallmentDepositToBank(this);" class="btn btn-soft-primary">
                                                            <i class="fas fa-undo-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`;
                }
            }

            function generateInstallmentBankChequeRows(data) {
                if (data.length == 0) return emptyList("{{ __("Empty") }}");
                InstallmentShowPageParent.find("#collapseTwo").addClass('collapsed show')

                let row = ``;
                data.map((item, key) => row += generateRow(key, item));
                return row;

                function generateRow(key, data) {
                    return ` <div class="w-100 d-flex gap-3 justify-content-between align-items-top mb-5 InstallmentBankChequeItem InstallmentDetailsSection" id="InstallmentBankCheque-${data?.id}">
                                            <div class="position-relative">
                                                <span class="item_number ${key > 0 ? 'linebeforelong' : ''}">${key + 1}</span>
                                            </div>
                                            <div class="flex-fill">
                                                <div class="row">
                                                    <div class="col-sm-3 mb-2">
                                                        <label class="m-0" for="third_party_yes">
                                                             نام بانک دریافت کننده/ذینفع
                                                        </label>
                                                        <select class="form-control select2 bank_account_id" onchange="PutDataBankAccount(this);" name="bank_account_id" id="bank_account_id-${data?.id}_${Math.floor(Math.random() * 100000) + 1}">
                                                            ${generateBankAccountOption(JSON.parse(localStorage.getItem('bank_account')), data?.bank_account_id)}
                                                        </select>
                                                    </div>

                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        مبلغ چک (ریال)
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="form-control rounded-2 ltr amount"
                                                            dir="ltr" type="text"
                                                            onkeyup="returnNumberFormat(this)"
                                                            data-id="0"  value="${numberFormat(data?.amount)}"
                                                            name="amount"
                                                            id="amount">
                                                    </div>
                                                </div>


                                                    <div class="col-sm-6 mb-2">
                                                        <label class="m-0">
                                                           شماره چک/شناسه صیادی
                                                        </label>
                                                        <input class="form-control rounded-2 cheque_number  ltr" dir="ltr" name="cheque_number" id="cheque_number" type="text" value="${data?.cheque_number}">
                                                    </div>


                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        تاریخ دریافت چک
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2 ltr receive_date"
                                                            dir="ltr" type="text"
                                                            data-id="0" value="${data?.receive_date}"
                                                            placeholder="YYYY/MM/DD" name="receive_date"
                                                            id="receive_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        تاریخ سررسید چک
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2 ltr due_date"
                                                            dir="ltr" type="text"
                                                            data-id="0" value="${data?.due_date}"
                                                            placeholder="YYYY/MM/DD" name="due_date"
                                                            id="due_date">
                                                    </div>
                                                </div>



                                                    <div class="col-sm-3 mb-2">
                                                        <label class="m-0" for="third_party_yes">
                                                            وضعیت نهایی چک
                                                        </label>
                                                        <select class="form-control select2 bank_account_id"name="status" id="cheque_status-${data?.id}_${Math.floor(Math.random() * 100000) + 1}">
                                                            ${generateInstallmentChequeStatusOption(JSON.parse(localStorage.getItem('installment_cheque_status')), data?.status)}
                                                        </select>
                                                    </div>

                                                <div class="col-sm-3 mb-2">
                                                    <label class="m-0">
                                                        تاریخ وصول چک
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2 ltr status_date"
                                                            dir="ltr" type="text"
                                                            data-id="0" value="${data?.status_date}"
                                                            placeholder="YYYY/MM/DD" name="status_date"
                                                            id="status_date">
                                                    </div>
                                                </div>


                                                <div class="col-sm-11">
                                                    <label class="m-0">
                                                        توضیحات
                                                    </label>
                                                    <input class="form-control rounded-2 description"
                                                            id="description"
                                                             value="${data?.description}"
                                                           name="description" type="text">
                                                </div>
                                                    <div class="col-sm-1 gap-2 d-flex align-items-center justify-content-end" style="padding-top: 17px;">
                                                        <a href="javascript:void(0)"
                                                            data-id="${data?.id}"
                                                            onclick="DeleteInstallmentBankCheque(this);"
                                                            class="btn btn-soft-danger">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                                        <a href="javascript:void(0)"  data-id="${data?.id}"  onclick="UpdateInstallmentBankCheque(this);" class="btn btn-soft-primary">
                                                            <i class="fas fa-undo-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`;
                }
            }

            function generateInstallmentCashRows(data) {
                if (data.length == 0) return emptyList("{{ __("Empty") }}");
                InstallmentShowPageParent.find("#collapseThree").addClass('collapsed show')
                let row = ``;
                data.map((item, key) => row += generateRow(key, item));
                return row;

                function generateRow(key, data) {
                    return ` <div class="w-100 d-flex gap-3 justify-content-between align-items-top mb-5 InstallmentCashItem InstallmentDetailsSection" id="InstallmentCash-${data?.id}">
                                            <div class="position-relative">
                                                <span class="item_number ${key > 0 ? 'linebefore' : ''}">${key + 1}</span>
                                            </div>
                                            <div class="flex-fill">
                                                <div class="row">
                                                    <div class="col-sm-3 mb-2">
                                                        <label class="m-0" for="third_party_yes">
                                                            نام دریافت‌کننده/ذینفع
                                                        </label>
                                                        <select class="form-control select2 recipient_user_id" name="recipient_user_id" id="recipient_user_id-${data?.id}_${Math.floor(Math.random() * 100000) + 1}">
                                                            ${generateUserAccountAgentOption(JSON.parse(localStorage.getItem('users_accountantAgent')), data?.recipient_user_id)}
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-3">
                                                        <label class="m-0">
                                                            دریافت به صورت
                                                        </label>
                                                        <select class="form-control rounded-2 amount_unit_receive select2" id="amount_unit_receive-${data?.id}_${Math.floor(Math.random() * 100000) + 1}" name="amount_unit_receive">
                                                                ${generatePriceUnitOption(JSON.parse(localStorage.getItem('installment_price_unit_translate')), data?.amount_unit_receive)}
                                                        </select>
                                                    </div>


                                                <div class="col-sm-2">
                                                    <label class="m-0">
                                                        مبلغ دریافت شده (دلاری)
                                                    </label>
                                                    <div class="position-relative">
                                                        <input
                                                            class="form-control rounded-2 ltr amount_dollar"
                                                            dir="ltr" type="text"
                                                            data-id="0" value="${data?.amount_dollar}"
                                                            onkeyup="returnNumberFormat(this)"
                                                            name="amount_dollar"
                                                            id="amount_dollar_${data?.id}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <label class="m-0">
                                                        معادل دلار استرالیا
                                                    </label>
                                                    <div class="position-relative">
                                                        <input
                                                            class="form-control rounded-2 ltr amount_dollar_aud"
                                                            dir="ltr" type="text"
                                                            data-id="0" value="${data?.amount_dollar_aud}"
                                                            onkeyup="returnNumberFormat(this)"
                                                            name="amount_dollar_aud"
                                                            id="amount_dollar_aud_${data?.id}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-2">
                                                    <label class="m-0">
                                                        مبلغ دریافت شده (ریالی)
                                                    </label>
                                                    <div class="position-relative">
                                                        <input
                                                            class="form-control rounded-2 ltr amount_rial"
                                                            dir="ltr" type="text"
                                                            data-id="0" value="${data?.amount_rial}"
                                                            onkeyup="returnNumberFormat(this)"
                                                           name="amount_rial"
                                                            id="amount_rial_${data?.id}">
                                                    </div>
                                                </div>

                                                    <div class="col-sm-3">
                                                    <label class="m-0">
                                                        تاریخ دریافت (شمسی)
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="percal form-control rounded-2  receive_jalali_date ltr"
                                                            oninput="ConvertToMiladi(this);"
                                                            onchange="ConvertToMiladi(this);" dir="ltr" type="text"
                                                            data-id="${data?.id}" value="${data?.receive_jalali_date}"
                                                            placeholder="YYYY/MM/DD" name="receive_jalali_date"
                                                            id="receive_jalali_date_${data?.id}">
                                                        <span class="loadingJalali_0 position-absolute d-none"
                                                              style="top: 16px;right: 16px;">
                                                            <x-spinner-15px color="text-primary"/>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label class="m-0">
                                                        تاریخ دریافت (میلادی)
                                                    </label>
                                                    <div class="position-relative percalSection">
                                                        <input
                                                            class="form-control rounded-2 ltr receive_miladi_date datepicker"
                                                            dir="ltr" type="text"
                                                            data-id="${data?.id}" value="${data?.show_receive_miladi_date}"
                                                            placeholder="YYYY/MM/DD" name="receive_miladi_date"
                                                            id="receive_miladi_date_${data?.id}" data-provide="datepicker">
                                                    </div>
                                                </div>

                                                <div class="col-sm-5">
                                                    <label class="m-0">
                                                        توضیحات
                                                    </label>
                                                    <input class="form-control rounded-2 description" value="${data?.description}"  id="description"
                                                           name="description" type="text">
                                                </div>

                                                    <div class="col-sm-1 gap-2 d-flex align-items-center justify-content-end" style="padding-top: 17px;">
                                                        <a href="javascript:void(0)"
                                                            data-id="${data?.id}"
                                                            onclick="DeleteInstallmentCash(this);"
                                                            class="btn btn-soft-danger">
                                                            <i class="far fa-trash-alt"></i>
                                                        </a>
                                                        <a href="javascript:void(0)"  data-id="${data?.id}"  onclick="UpdateInstallmentCash(this);" class="btn btn-soft-primary">
                                                            <i class="fas fa-undo-alt"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`;
                }
            }

        }


        //InstallmentDepositToBank
        function saveInstallmentDepositToBank(object) {
            let URL = `{{ url('/api') }}/panel/v3/installment-deposit-to-bank`;
            let parent = $(object).closest('div.InstallmentDepositToBankItem');
            openLoading(true, 'loadingSaveInstallmentDepositToBank');
            let fd = new FormData();
            fd.append('installment_id', INSTALLMENT_ID);
            fd.append('bank_account_id', parent.find("select[name='bank_account_id']").val());
            fd.append('date_of_deposit_jalali', parent.find("input[name='date_of_deposit_jalali']").val());
            fd.append('date_of_deposit', parent.find("input[name='date_of_deposit']").val());
            fd.append('amount', parent.find("input[name='amount']").val().replaceAll(',', ''));
            fd.append('amount_dollar', parent.find("input[name='amount_dollar']").val().replaceAll(',', ''));
            fd.append('description', parent.find("input[name='description']").val());
            fd.append('is_pose', (parent.find("input[name='is_pose']").is(":checked") ? 1 : 0));
            fd.append('_method', "post");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSaveInstallmentDepositToBank');
                    parent.find("select[name='bank_account_id']").val('');
                    parent.find("input[name='date_of_deposit_jalali']").val('');
                    parent.find("input[name='date_of_deposit']").val('');
                    parent.find("input[name='account_owner']").val('');
                    parent.find("input[name='account_number']").val('');
                    parent.find("input[name='amount']").val('');
                    parent.find("input[name='amount_dollar']").val('');
                    parent.find("input[name='description']").val('');
                    parent.find("input[name='is_pose']").prop('checked',false);
                    FetchInstallmentData(1)
                    flash('واریز به حساب ذخیره شد', 'success');
                },
                error: function (data) {
                    openLoading(false, 'loadingSaveInstallmentDepositToBank');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function UpdateInstallmentDepositToBank(object) {
            let URL = `{{ url('/api') }}/panel/v3/installment-deposit-to-bank/${$(object).attr('data-id')}`;
            let parent = $(object).closest('div.InstallmentDepositToBankItem');
            $(object).html(`<span><x-spinner-15px color="text-white"/></span>`)
            let fd = new FormData();
            fd.append('installment_id', INSTALLMENT_ID);
            fd.append('id', $(object).attr('data-id'));
            fd.append('bank_account_id', parent.find("select[name='bank_account_id']").val());
            fd.append('date_of_deposit_jalali', parent.find("input[name='date_of_deposit_jalali']").val());
            fd.append('date_of_deposit', parent.find("input[name='date_of_deposit']").val());
            fd.append('amount', parent.find("input[name='amount']").val().replaceAll(',', ''));
            fd.append('amount_dollar', parent.find("input[name='amount_dollar']").val().replaceAll(',', ''));
            fd.append('description', parent.find("input[name='description']").val());
            fd.append('is_pose', (parent.find("input[name='is_pose']").is(":checked") ? 1 : 0));
            fd.append('_method', "PUT");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(object).html(`<i class="fas fa-undo-alt"></i>`)
                    FetchInstallmentData(1)
                    flash('واریز به حساب ویرایش شد', 'success');
                },
                error: function (data) {
                    $(object).html(`<i class="fas fa-undo-alt"></i>`)
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteInstallmentDepositToBank(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = `{{ url('/') }}/api/panel/v3/installment-deposit-to-bank/${$(object).attr('data-id')}`;
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                FetchInstallmentData(1);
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


        //InstallmentBankCheque
        function saveInstallmentBankCheque(object) {
            let URL = `{{ url('/api') }}/panel/v3/installment-bank-cheque`;
            let parent = $(object).closest('div.InstallmentBankChequeItem');
            openLoading(true, 'loadingSaveInstallmentBankCheque');
            let fd = new FormData();
            fd.append('installment_id', INSTALLMENT_ID);
            fd.append('bank_account_id', parent.find("select[name='bank_account_id']").val());
            fd.append('status', parent.find("select[name='status']").val());
            fd.append('cheque_number', parent.find("input[name='cheque_number']").val());
            fd.append('due_date', parent.find("input[name='due_date']").val());
            fd.append('receive_date', parent.find("input[name='receive_date']").val());
            fd.append('status_date', parent.find("input[name='status_date']").val());
            fd.append('amount', parent.find("input[name='amount']").val().replaceAll(',', ''));
            fd.append('description', parent.find("input[name='description']").val());
            fd.append('_method', "post");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSaveInstallmentBankCheque');
                    parent.find("select[name='bank_account_id']").val('');
                    parent.find("select[name='issued_user_id']").val('');
                    parent.find("input[name='due_date']").val('');
                    parent.find("input[name='cheque_number']").val('');
                    parent.find("input[name='receive_date']").val('');
                    parent.find("input[name='receipt_date']").val('');
                    parent.find("input[name='amount']").val('');
                    parent.find("input[name='description']").val('');
                    FetchInstallmentData(1)
                    flash('چک جدید ذخیره شد', 'success');
                },
                error: function (data) {
                    openLoading(false, 'loadingSaveInstallmentDepositToBank');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function UpdateInstallmentBankCheque(object) {
            let URL = `{{ url('/api') }}/panel/v3/installment-bank-cheque/${$(object).attr('data-id')}`;
            let parent = $(object).closest('div.InstallmentBankChequeItem');
            $(object).html(`<span><x-spinner-15px color="text-white"/></span>`)
            let fd = new FormData();
            fd.append('installment_id', INSTALLMENT_ID);
            fd.append('id', $(object).attr('data-id'));
            fd.append('bank_account_id', parent.find("select[name='bank_account_id']").val());
            fd.append('status', parent.find("select[name='status']").val());
            fd.append('due_date', parent.find("input[name='due_date']").val());
            fd.append('cheque_number', parent.find("input[name='cheque_number']").val());
            fd.append('receive_date', parent.find("input[name='receive_date']").val());
            fd.append('status_date', parent.find("input[name='status_date']").val());
            fd.append('amount', parent.find("input[name='amount']").val().replaceAll(',', ''));
            fd.append('description', parent.find("input[name='description']").val());
            fd.append('_method', "PUT");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(object).html(`<i class="fas fa-undo-alt"></i>`)
                    FetchInstallmentData(1)
                    flash('چک ویرایش شد', 'success');
                },
                error: function (data) {
                    $(object).html(`<i class="fas fa-undo-alt"></i>`)
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteInstallmentBankCheque(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = `{{ url('/') }}/api/panel/v3/installment-bank-cheque/${$(object).attr('data-id')}`;
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                FetchInstallmentData(1);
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

        //InstallmentCash
        function saveInstallmentCash(object) {
            let URL = `{{ url('/api') }}/panel/v3/installment-cash`;
            let parent = $(object).closest('div.InstallmentCashItem');
            openLoading(true, 'loadingSaveInstallmentCash');
            let fd = new FormData();
            fd.append('installment_id', INSTALLMENT_ID);
            fd.append('recipient_user_id', parent.find("select[name='recipient_user_id']").val());
            fd.append('amount_unit_receive', parent.find("select[name='amount_unit_receive']").val());
            fd.append('receive_jalali_date', parent.find("input[name='receive_jalali_date']").val());
            fd.append('receive_miladi_date', parent.find("input[name='receive_miladi_date']").val());
            fd.append('amount_dollar', (parent.find("input[name='amount_dollar']").val() != '' ? parent.find("input[name='amount_dollar']").val().replaceAll(',', '') : ''));
            fd.append('amount_dollar_aud', (parent.find("input[name='amount_dollar_aud']").val() != '' ? parent.find("input[name='amount_dollar_aud']").val().replaceAll(',', '') : ''));
            fd.append('amount_rial', parent.find("input[name='amount_rial']").val().replaceAll(',', ''));
            fd.append('description', parent.find("input[name='description']").val());
            fd.append('_method', "post");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSaveInstallmentCash');
                    // parent.find("select[name='bank_account_id']").val('');
                    parent.find("input[name='receive_jalali_date']").val('');
                    parent.find("input[name='receive_miladi_date']").val('');
                    parent.find("input[name='amount_dollar']").val('');
                    parent.find("input[name='amount_dollar_aud']").val('');
                    parent.find("input[name='amount_rial']").val('');
                    parent.find("input[name='description']").val('');
                    FetchInstallmentData(1)
                    flash('دریافت نقدی ذخیره شد', 'success');
                },
                error: function (data) {
                    openLoading(false, 'loadingSaveInstallmentCash');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function UpdateInstallmentCash(object) {
            let URL = `{{ url('/api') }}/panel/v3/installment-cash/${$(object).attr('data-id')}`;
            let parent = $(object).closest('div.InstallmentCashItem');
            $(object).html(`<span><x-spinner-15px color="text-white"/></span>`)
            let fd = new FormData();
            fd.append('installment_id', INSTALLMENT_ID);
            fd.append('id', $(object).attr('data-id'));
            fd.append('recipient_user_id', parent.find("select[name='recipient_user_id']").val());
            fd.append('receive_jalali_date', parent.find("input[name='receive_jalali_date']").val());
            fd.append('receive_miladi_date', parent.find("input[name='receive_miladi_date']").val());
            fd.append('amount_unit_receive', parent.find("select[name='amount_unit_receive']").val());
            fd.append('amount_dollar', (parent.find("input[name='amount_dollar']").val() != '' ? parent.find("input[name='amount_dollar']").val().replaceAll(',', '') : ''));
            fd.append('amount_dollar_aud', (parent.find("input[name='amount_dollar_aud']").val() != '' ? parent.find("input[name='amount_dollar_aud']").val().replaceAll(',', '') : ''));
            fd.append('amount_rial', parent.find("input[name='amount_rial']").val().replaceAll(',', ''));
            fd.append('description', parent.find("input[name='description']").val());
            fd.append('_method', "PUT");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    $(object).html(`<i class="fas fa-undo-alt"></i>`)
                    FetchInstallmentData(1)
                    flash('دریافت نقدی ویرایش شد', 'success');
                },
                error: function (data) {
                    $(object).html(`<i class="fas fa-undo-alt"></i>`)
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function DeleteInstallmentCash(object) {
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = `{{ url('/') }}/api/panel/v3/installment-cash/${$(object).attr('data-id')}`;
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                FetchInstallmentData(1);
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

        function UpdateInstallmentChangeStatus() {
            let parent = $("#InstallmentChangeStatus-section");
            let url = "{{ route('installmentlogs.store')  }}";
            openLoading(true, 'loadingChangeStatus')
            let formData = new FormData();
            if (parent.find("#statusInstallmentChangeStatusModal").val() == "PaidAndReceipt" || parent.find("#statusInstallmentChangeStatusModal").val() == "AskingForPayment")
                formData.append('payment_receipt', parent.find('#installmentChangeStatus_payment_receipt')[0].files[0]);
            formData.append('installment_id', INSTALLMENT_ID);
            formData.append('apply_id', APPLY_ID);
            formData.append('user_id', USER_ID);
            formData.append('visa_id', VISA_ID);
            formData.append('admin_type', 'change_status');
            formData.append('status', parent.find('#statusInstallmentChangeStatusModal').val());
            formData.append('date_jalali', parent.find('#installmentChangeStatus_date_jalali').val());
            formData.append('date', parent.find('#installmentChangeStatus_date').val());
            formData.append('description', parent.find('#installmentChangeStatus_description').val());
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,  // tell jQuery not to process the data
                contentType: false,  // tell jQuery not to set contentType
                success: function (data) {
                    openLoading(false, 'loadingChangeStatus')
                    resetFormById('InstallmentChangeStatus-section')
                    parent.find('#statusInstallmentChangeStatusModal').val('').change();
                    parent.find('#installmentChangeStatus_date').val('');
                    parent.find('#installmentChangeStatus_description').val('');
                    $("#installmentChangeStatus_payment_receipt-alert-text").html('');
                    $('.InstallmentChangeStatus-body').addClass('d-none');
                    FetchInstallmentData(1);
                }
            });

        }

        function UpdateInstallmentFinanceStatus() {
            let parent = $("#ApplyFinanceStatus-section");
            let url = `/api/panel/v3/installments/${INSTALLMENT_ID}`;
            openLoading(true, 'loadingApplyFinanceStatus')
            let formData = new FormData();
            formData.append('id', INSTALLMENT_ID);
            formData.append('type', 'stopped_by_finance');
            formData.append('stopped_by_finance', parent.find('select#stopped_by_finance').val());
            formData.append('_method', "PATCH");
            formData.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,  // tell jQuery not to process the data
                contentType: false,  // tell jQuery not to set contentType
                success: function (data) {
                    window.location.reload();
                }
            });

        }

        function changeReminder(object) {
            if ($(object).is(":checked")) {
                $("#reminder_date").removeAttr('disabled')
            } else {
                $("#reminder_date").attr('disabled', 'disabled').val('')
            }
        }

        function saveInstallment() {
            let URL = `{{ url('/api') }}/panel/v3/installments/${INSTALLMENT_ID}`;
            openLoading(true, 'loadingSave');
            let fd = new FormData();
            fd.append('id', INSTALLMENT_ID);
            fd.append('description', InstallmentShowPageParent.find("textarea#description").val());
            fd.append('reminder_date', InstallmentShowPageParent.find("input#reminder_date").val());
            fd.append('type', 'updateInstallment');
            fd.append('_method', "PUT");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSave');
                    FetchInstallmentData(1)
                },
                error: function (data) {
                    openLoading(false, 'loadingSave');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }

        function PutDataBankAccount(object) {
            let parent = $(object).closest('div.InstallmentDetailsSection');
            let selected = $(object).find('option:selected');
            parent.find('input.account_owner').val(selected.attr('data-account_owner'))
            parent.find('input.account_number').val(selected.attr('data-account_number'))
        }

        function ConvertToMiladi(object) {
            let parent = $(object).closest('div.InstallmentDetailsSection');
            let loadingClass = `loadingJalali_${$(object).attr('data-id')}`;
            let val = $(object).val();
            // val = val.split('/');
            // let Year = val[0];
            // let Month = val[1] > 10 ? '0' + val[1] : val[1];
            // let Day = val[2] > 10 ? '0' + val[2] : val[2];
            // val = Year + '/' + Month + '/' + Day;
            if (val.length === 10) {
                openLoading(true, loadingClass);
                let URL = `{{ url('/api/micro-service/convert-jalali-to-miladi') }}`
                let para = `&jalali=${val}`;
                ajaxSender(URL, 'get', 'get', para, function (res) {
                    if (parent.find("input.date_of_deposit")) {
                        parent.find("input.date_of_deposit").val(res?.data)
                    }
                    if (parent.find("input.receive_miladi_date")) {
                        parent.find("input.receive_miladi_date").val(res?.data)
                    }
                    openLoading(false, loadingClass);
                });
            } else {
                openLoading(false, loadingClass);
            }
        }


        function returnNumberFormat(object) {
            $(object).val(numberFormat($(object).val().replaceAll(',', '')))
        }


        function UpdateInstallmentLabel(object) {
            let URL = `{{ url('/api') }}/panel/v3/installments/${INSTALLMENT_ID}`;
            openLoading(true, 'loadingSave');
            let fd = new FormData();
            fd.append('id', INSTALLMENT_ID);
            fd.append('label', $(object).val());
            fd.append('type', 'updateLabel');
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            $.ajax({
                url: URL,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingSave');
                    FetchInstallmentData(1)
                },
                error: function (data) {
                    openLoading(false, 'loadingSave');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush



