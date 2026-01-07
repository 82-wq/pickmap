<div id="actions" class="row filter_box" xmlns="">
    <div class="d-flex justify-content-end align-items-center gap-2">

    </div>
    <div>
        <div class="d-flex gap-3 justify-content-start mb-4">
            <div class="col-3">
                <input type="text" class="form-control border-radius-15px SetSearchAndReload" oninput="delayToRun(function(){SetSearchAndReload()},1000);"
                       placeholder="{{ __("Search Installment ...") }}"
                       name="search"
                       id="search">
            </div>
            <div class="col-3">
                <input type="text" class="form-control border-radius-15px SetSearchNationalCodeAndReload" oninput="delayToRun(function(){SetSearchNationalCodeAndReload()},1000);"
                       placeholder="{{ __("Search user by national code ...") }}"
                       name="national_code"
                       id="national_code">
            </div>
            <div class="col">
                <div class=" d-flex justify-content-end">
                    <a href="{{ route('installments-v2.index') }}"
                       class="btn btn-outline-danger">
                        {{ __("Del filter") }}
                    </a>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-md-2">
                <x-user-list class="urlAddParameterFilterInstallment" filter="true"/>
            </div>

            <div class="col-sm-1">
                <x-visa-list class="urlAddParameterFilterInstallment"  filter="true"/>
            </div>
            <div class="col-sm-1">
                @component('components.form.select',[
                    'items' => \App\Constants\InstallmentConstant::FilterStatus,
                    'filter' => true,
                    'label' => 'Status',
                    'name' => 'status',
                    'class' => 'urlAddParameterFilterInstallment ',
                ])@endcomponent
            </div>
            <div class="col-md-2">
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
            <div class="col-sm-2">
                @component('components.form.select',[
                    'ite ms' => [0=>__("In progress - Finance"),1=>__("Stopped - Finance")],
                    'itemsKeyValue' => true,
                    'filter' => true,
                    'label' => 'وضعیت پرونده',
                    'name' => 'finance_status',
                    'class' => 'urlAddParameterFilterInstallment ',
                ])@endcomponent
            </div>
            <div class="col-md-2 col-12">
                <label class="m-0 from_date_label">
                    واریز از تاریخ
                </label>
                <div class="position-relative percalSection">
                    <input
                        class="percal form-control rounded-2 ltr from_date_filter urlAddParameterFilterInstallment "
                        dir="ltr" type="text"
                        placeholder="YYYY/MM/DD" name="from_date_filter"
                        value="{{ request()->get('from_date_filter') }}"
                        id="from_date_filter">
                </div>
            </div>
            <div class="col-md-2 col-12">
                <label class="m-0 to_date_label">
                    واریز تا تاریخ
                </label>
                <div class="position-relative percalSection">
                    <input
                        class="percal form-control rounded-2 ltr to_date_filter urlAddParameterFilterInstallment "
                        dir="ltr" type="text"
                        placeholder="YYYY/MM/DD" name="to_date_filter"
                        value="{{ request()->get('to_date_filter') }}"
                        id="to_date_filter">
                </div>
            </div>

        </div>
    </div>
</div>
