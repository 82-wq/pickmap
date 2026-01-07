<div id="actions" class="row filter_box bg-white border-bottom border-light" style="margin-bottom: 0 !important;">
    <div>
        <div class="row mb-3">
            <div class="col-md-2 col-12">
                <x-user-list class="urlAddParameterFilterInstallment" filter="true"/>
            </div>
            <div class="col-md-2">
                <x-visa-list class="urlAddParameterFilterApply" id="visa_id" filter="true"/>
            </div>
            <div class="col-md-2 col-12">
                <label class="m-0">
                    شیوه دریافت
                </label>
                <div class="position-relative">
                    <select name="pay_type" id="pay_type" class="select2 form-control" onchange="filterForm(this);">
                        <option value="DepositToBank" selected>واریز به حساب</option>
                        <option value="BankCheque">چک</option>
                        <option value="Cash">نقدی</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-12">
                <label class="m-0 from_date_label">
                    واریز از تاریخ
                </label>
                <div class="position-relative percalSection">
                    <input
                        class="percal form-control rounded-2 ltr from_date_filter"
                        dir="ltr" type="text"
                        data-id="0"
                        placeholder="YYYY/MM/DD" name="from_date_filter"
                        id="from_date_filter">
                </div>
            </div>
            <div class="col-md-3 col-12">
                <label class="m-0 to_date_label">
                    واریز تا تاریخ
                </label>
                <div class="position-relative percalSection">
                    <input
                        class="percal form-control rounded-2 ltr to_date_filter"
                        dir="ltr" type="text"
                        data-id="0"
                        placeholder="YYYY/MM/DD" name="to_date_filter"
                        id="to_date_filter">
                </div>
            </div>

        </div>
        <div class="row filter_section " id="filter_DepositToBank">
            <div class="col-md-3 col-12 mb-2">
                <label class="m-0" for="third_party_yes">
                    بانک واریز شده
                </label>
                <select
                    class="form-control select2 bank_account_id"
                    name="bank_account_id" id="bank_account_id_filter_DepositToBank">
                    <option value="">تمام موارد</option>
                    @foreach($bank_account as $bank_acc)
                        <option value="{{ $bank_acc->id }}">{{ $bank_acc->name }}
                            ({{ $bank_acc->account_number ?: '---' }}) - ({{ $bank_acc->account_owner?:'---' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-12 mb-2">
                <label class="m-0" for="is_pose">
                    واریز از طریق کارتخوان
                </label>
                <select
                    class="form-control select2 is_pose"
                    name="is_pose" id="is_pose_filter_DepositToBank">
                    <option value="">تمام موارد</option>
                    <option value="1">بله</option>
                    <option value="0">خیر</option>
                </select>
            </div>
        </div>
        <div class="row filter_section d-none" id="filter_BankCheque">
            <div class="col-md-3 col-12 mb-2">
                <label class="m-0" for="third_party_yes">
                    صادره در وجه
                </label>
                <select
                    class="form-control select2 issued_user_id"
                    name="issued_user_id" id="issued_user_id_filter_BankCheque">
                    <option value="">تمام موارد</option>
                    @foreach($users_accountantAgent as $user_accountantAgent)
                        <option value="{{ $user_accountantAgent->id }}">{{ $user_accountantAgent->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-12 mb-2">
                <label class="m-0" for="third_party_yes">
                    نام دریافت‌کننده/ذینفع
                </label>
                <select
                    class="form-control select2 recipient_user_id"
                    name="recipient_user_id" id="recipient_user_id_filter_BankCheque">
                    <option value="">تمام موارد</option>
                    @foreach($bank_account as $bank_acc)
                        <option value="{{ $bank_acc->id }}">{{ $bank_acc->name }}
                            ({{ $bank_acc->account_number ?: '---' }}) - ({{ $bank_acc->account_owner?:'---' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 col-12">
                <label class="m-0">
                    وضعیت نهایی چک
                </label>
                <select
                    class="form-control select2 cheque_status"
                    name="cheque_status" id="cheque_status_filter_BankCheque">
                    <option value="">تمام موارد</option>
                    @foreach(\App\Constants\InstallmentConstant::InstallmentChequesStatus as $cheque_status)
                        <option value="{{ $cheque_status }}">{{ __($cheque_status) }}</option>
                    @endforeach
                </select>
            </div>

        </div>
        <div class="row filter_section d-none" id="filter_Cash">
            <div class="col-md-3 col-12 mb-2">
                <label class="m-0" for="third_party_yes">
                    نام دریافت‌کننده/ذینفع
                </label>
                <select
                    class="form-control select2 recipient_user_id"
                    name="recipient_user_id" id="recipient_user_id_filter_Cash">
                    <option value="">تمام موارد</option>
                    @foreach($users_accountantAgent as $user_accountantAgent)
                        <option value="{{ $user_accountantAgent->id }}">{{ $user_accountantAgent->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-12">
                <label class="m-0">
                    دریافت به صورت
                </label>
                <select
                    class="form-control select2 amount_unit_receive"
                    name="amount_unit_receive" id="amount_unit_receive_filter_Cash">
                    <option value="">تمام موارد</option>
                    @foreach(\App\Constants\InstallmentConstant::InstallmentCashUnit as $unit)
                        <option value="{{ $unit }}">{{ __($unit) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 justify-content-end mb-3">
            <a href="javascript:void(0)" onclick="SetFilter();"
               class="btn btn-primary">
                اعمال فیلتر
                <span class="loadingFilter d-none"><x-spinner-15px
                        color="text-white"/></span>
            </a>
            <a href="{{ route('installments-v2-report.index') }}"
               class="btn btn-outline-danger">
                {{ __("Del filter") }}
            </a>
        </div>
    </div>
</div>


@push('js')
    <script>
        function filterForm(object) {
            let value = $(object).val();
            $('.filter_section').addClass('d-none');
            $('#filter_' + value).removeClass('d-none');
            let parent = $(".filter_box");
            if (value == 'Cash') {
                parent.find("select#recipient_user_id_filter_Cash").val('').change();
                parent.find("select#amount_unit_receive_filter_Cash").val('').change();
                parent.find(".from_date_label").html('دریافت از تاریخ');
                parent.find(".to_date_label").html('دریافت تا تاریخ');
            }
            if (value == 'BankCheque') {
                parent.find("select#issued_user_id_filter_BankCheque").val('').change();
                parent.find("select#cheque_status_filter_BankCheque").val('').change();
                parent.find(".from_date_label").html('وصول چک از تاریخ');
                parent.find(".to_date_label").html('وصول چک تا تاریخ');
            }
            if (value == 'DepositToBank') {
                parent.find("select#bank_account_id_filter_DepositToBank").val('').change();
                parent.find("select#is_pose_filter_DepositToBank").val('').change();
                parent.find(".from_date_label").html('واریز از تاریخ');
                parent.find(".to_date_label").html('واریز تا تاریخ');
            }

        }
    </script>
@endpush
