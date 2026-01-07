@extends(panelBladeType(), ["page_title"=> __('Installments')])

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/panel/libs/persian_calender/jspc-gray.css') }}">
    <style>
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
            padding-right: 10px !important;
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
        <div class="row" id="InstallmentReportIndexParent">
            <div class="col-12">
                <div class="card">
                    <div class="card-body pb-0">
                        @include('panel.installmentReport.filter')

                    </div>
                    <div id="summeryResult"></div>
                    <div class="card-body d-none" id="resultTable">
                        <table id="remainTable" class="table table-striped table-hover sticky-table-header">
                            <thead id="resultThead">

                            </thead>
                            <tbody id="resultTbody">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('js')
    <script src="{{ asset('assets/panel/libs/persian_calender/js-persian-cal.min.js') }}"></script>
    <script>
        let InstallmentReportParent = $("#InstallmentReportIndexParent")
        // let  remainTable = null;
        $(document).ready(function () {
            new AMIB.persianCalendar('from_date_filter', {
                initialDate: "{{ date_to_jdate(\Carbon\Carbon::now()->timezone("Asia/Tehran"),false,'Y/m/d') }}",
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#from_date_filter").val(val);
                }
            });
            new AMIB.persianCalendar('to_date_filter', {
                initialDate: "{{ date_to_jdate(\Carbon\Carbon::now()->timezone("Asia/Tehran"),false,'Y/m/d') }}",
                onchange: function (pdate) {
                    let Year = parseInt(pdate[0]);
                    let Month = parseInt(pdate[1]) < 10 ? '0' + pdate[1] : pdate[1];
                    let Day = parseInt(pdate[2]) < 10 ? '0' + pdate[2] : pdate[2];
                    let val = Year + '/' + Month + '/' + Day;
                    $("#to_date_filter").val(val);
                }
            });


        });


        function SetFilter() {
            openLoading(true, 'loadingFilter');
            $("#summeryResult").html('');
            $("#resultTbody").html('');
            $("#resultThead").html('');
            $("#resultTable").addClass('d-none');
            let FilterParent = $(".filter_box");
            let pay_type = FilterParent.find('select#pay_type').val();
            let fd = new FormData();
            fd.append('pay_type', pay_type);
            fd.append('user_id', FilterParent.find("select#user_id").val());
            fd.append('from_date', FilterParent.find("input#from_date_filter").val());
            fd.append('to_date', FilterParent.find("input#to_date_filter").val());
            fd.append('visa_id', FilterParent.find("select#visa_id").val());
            if (pay_type == "DepositToBank") {
                fd.append('bank_account_id', FilterParent.find("select#bank_account_id_filter_DepositToBank").val());
                fd.append('is_pose', FilterParent.find("select#is_pose_filter_DepositToBank").val());
            } else if (pay_type == "BankCheque") {
                fd.append('issued_user_id', FilterParent.find("select#issued_user_id_filter_BankCheque").val());
                fd.append('bank_account_id', FilterParent.find("select#recipient_user_id_filter_BankCheque").val());
                fd.append('status', FilterParent.find("select#cheque_status_filter_BankCheque").val());
            } else if (pay_type == "Cash") {
                fd.append('recipient_user_id', FilterParent.find("select#recipient_user_id_filter_Cash").val());
                fd.append('amount_unit_receive', FilterParent.find("select#amount_unit_receive_filter_Cash").val());
            }
            fd.append('_method', "post");
            fd.append('_token', "{{ csrf_token() }}");

            $.ajax({
                url: `{{ url('/') }}/v2/installments-reports`,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, 'loadingFilter');
                    $("#resultTable").removeClass('d-none');
                    $("#summeryResult").html(GenerateSummeryResult(response?.data?.summery));
                    if (pay_type == "DepositToBank") {
                        $("#resultThead").html(`<tr>
                                <th>کلاینت</th>
                                <th>ویزا</th>
                                <th>نوع/عنوان قسط</th>
                                <th>شیوه دریافت</th>
                                <th>نام بانک</th>
                                <th>مبلغ ریالی/دلاری</th>
                                <th>تاریخ شمسی/میلادی واریز</th>
                            </tr>`);
                        $("#resultTbody").html(GenerateDepositToBankRows(response?.data?.list));
                        // rrr = GenerateDepositToBankRows(response?.data?.list);
                    } else if (pay_type == "BankCheque") {
                        $("#resultThead").html(`<tr>
                                <th>کلاینت</th>
                                <th>ویزا</th>
                                <th>نوع/عنوان قسط</th>
                                <th>شیوه دریافت</th>
                                <th>نام بانک</th>
                                <th>نام دریافت کننده/ذینفع</th>
                                <th>شماره حساب ذینفع</th>
                                <th>مبلغ ریالی/دلاری</th>
                                <th>تاریخ دریافت چک</th>
                                <th>تاریخ وصول چک</th>
                                <th>تاریخ سررسید چک</th>
                            </tr>`);
                        $("#resultTbody").html(GenerateBankChequeRows(response?.data?.list));
                        // rrr = enerateBankChequeRows(response?.data?.list);
                    } else if (pay_type == "Cash") {
                        $("#resultThead").html(`<tr>
                                <th>کلاینت</th>
                                <th>ویزا</th>
                                <th>نوع/عنوان قسط</th>
                                <th>شیوه دریافت</th>
                                <th>نام دریافت کننده/ذینفع</th>
                                <th>دریافت به صورت</th>
                                <th>مبلغ دریافت شده (دلاری)</th>
                                <th>معادل دلار استرالیا</th>
                                <th>مبلغ دریافت شده (ریالی)</th>
                                <th>تاریخ دریافت (شمسی)</th>
                                <th>تاریخ دریافت (میلادی)</th>
                            </tr>`);
                        $("#resultTbody").html(GenerateCashRows(response?.data?.list));
                        // rrr = GenerateCashRows(response?.data?.list);
                    }
                    // if ($.fn.DataTable.isDataTable('#remainTable')) {
                    //     remainTable.clear().draw();
                    //     remainTable.destroy();
                    // }


                    // remainTable = $("#remainTable").dataTable({ "lengthChange": false })

                },
                error: function (data) {
                    openLoading(false, 'loadingFilter');
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });

            function GenerateSummeryResult(data) {
                return `<div class="card-body">
                        <div class="row bg-light border rounded-2xl p-3">
                            <div class="col-md-3 col-12 ">
                                <label class="text-secondary">مجموع مبالغ دریافتی (ریالی)</label>
                                <p class="m-0 text-dark">
                                    <span id="p" class="font-weight-600 font-20" onclick="CopyToClipboard('${data['rial']}')">${numberFormat(data['rial'])}</span>
                                    <span id="uu"  class="font-weight-600 font-20">ریال</span>
                                </p>
                            </div>
                            <div class="col-md-3 col-12">
                                <label class="text-secondary">مجموع مبالغ دریافتی (دلاری)</label>
                                <p class="m-0 text-dark">
                                    <span id="p" class="font-weight-600 font-20" onclick="CopyToClipboard('${data['dollar']}')">${numberFormat(data['dollar'])}</span>
                                    <span id="uu"  class="font-weight-600 font-20">دلار</span>
                                </p>
                            </div>
                            <div class="col-md-3 col-12">
                                <label class="text-secondary">مجموع مبالغ دریافتی (دلار استرالیا)</label>
                                <p class="m-0 text-dark">
                                    <span id="p" class="font-weight-600 font-20" onclick="CopyToClipboard('${data['dollar_aud']}')">${numberFormat(data['dollar_aud'])}</span>
                                    <span id="uu" class="font-weight-600 font-20">دلار استرالیا</span>
                                </p>
                            </div>
                        </div>
                    </div>`;

            }

            function GenerateDepositToBankRows(data) {
                if (data?.length == 0) return '';
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, depositToBank) {
                        row += `
                            <tr>
                                <td>
                                    <span class="d-block text-muted">${depositToBank?.installment?.user?.national_code}</span>
                                    <span class="d-block text-secondary">${depositToBank?.installment?.user?.full_name}</span>
                                </td>
                                 <td>
                                   <span class="d-block text-secondary">${depositToBank?.installment?.visa?.full_name}</span>
                                </td>
                                <td>${depositToBank?.installment?.full_name}</td>
                                <td>واریز به حساب</td>
                                <td>${depositToBank?.bank_account?.name}</td>
                                <td>
                                    <span class="d-block text-secondary"  onclick="CopyToClipboard('${depositToBank?.amount}')">
                                        ${depositToBank?.amount ? numberFormat(depositToBank?.amount) : '---'} ریال
                                    </span>
                                    <span class="d-block text-secondary" onclick="CopyToClipboard('${depositToBank?.amount_dollar}')">
                                        ${depositToBank?.amount_dollar ? numberFormat(depositToBank?.amount_dollar) : '---'} دلار
                                    </span>
                                </td>
                                <td>
                                    <span class="d-block text-secondary">
                                        ${depositToBank?.date_of_deposit_jalali ?? '---'}
                                    </span>
                                    <span class="d-block text-muted">
                                        ${depositToBank?.date_of_deposit ?? '---'}
                                    </span>
                                </td>
                            </tr>
                            `;
                    })
                }

                return row;
            }

            function GenerateBankChequeRows(data) {
                if (data?.length == 0) return '';
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, bankCheque) {
                        row += `
                            <tr>
                                <td>
                                    <span class="d-block text-muted">${bankCheque?.installment?.user?.national_code}</span>
                                    <span class="d-block text-secondary">${bankCheque?.installment?.user?.full_name}</span>
                                </td>
                                <td>
                                   <span class="d-block text-secondary">${depositToBank?.installment?.visa?.full_name}</span>
                                </td>
                                <td>${bankCheque?.installment?.full_name}</td>
                                <td>واریز چک</td>
                                <td>${bankCheque?.bank_account?.name}</td>
                                <td>${bankCheque?.bank_account?.account_owner}</td>
                                <td>${bankCheque?.bank_account?.account_number}</td>
                                <td>
                                    <span class="d-block text-secondary"  onclick="CopyToClipboard('${bankCheque?.amount}')">
                                        ${bankCheque?.amount ? numberFormat(bankCheque?.amount) : '---'} ریال
                                    </span>

                                </td>
                                <td>${bankCheque?.receive_date}</td>
                                <td>${bankCheque?.receipt_date}</td>
                                <td>${bankCheque?.due_date}</td>
                            </tr>
                            `;
                    })
                }


                return row;
            }

            function GenerateCashRows(data) {
                if (data?.length == 0) return '';
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, cash) {
                        row += `
                            <tr>
                                <td>
                                    <span class="d-block text-muted">${cash?.installment?.user?.national_code}</span>
                                    <span class="d-block text-secondary">${cash?.installment?.user?.full_name}</span>
                                </td>
                                <td>
                                   <span class="d-block text-secondary">${depositToBank?.installment?.visa?.full_name}</span>
                                </td>
                                <td>${cash?.installment?.full_name}</td>
                                <td>نقدی</td>
                                <td>${cash?.recipient_user?.full_name}</td>
                                <td>${cash?.amount_unit_receive}</td>
                                <td>
                                    <span class="d-block text-secondary"  onclick="CopyToClipboard('${cash?.amount_dollar}')">
                                        ${cash?.amount_dollar ? numberFormat(cash?.amount_dollar) : '---'} دلار
                                    </span>
                                </td>
                                <td>
                                    <span class="d-block text-secondary"  onclick="CopyToClipboard('${cash?.amount_dollar_aud}')">
                                        ${cash?.amount_dollar_aud ? numberFormat(cash?.amount_dollar_aud) : '---'} AUD
                                    </span>
                                </td>
                                <td>
                                    <span class="d-block text-secondary"  onclick="CopyToClipboard('${cash?.amount_rial}')">
                                        ${cash?.amount_rial ? numberFormat(cash?.amount_rial) : '---'} ریال
                                    </span>
                                </td>
                                <td>${cash?.receive_jalali_date}</td>
                                <td>${cash?.receive_miladi_date}</td>
                            </tr>
                            `;
                    })
                }


                return row;
            }
        }


    </script>
@endpush
