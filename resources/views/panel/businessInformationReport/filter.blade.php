<div id="actions" class="row p-2  d-xs-none mb-3">
    <div class="d-flex  justify-content-between mb-4">
        <div class="col-3">
            <x-user-list class="urlAddParameterFilterBusinessInformationReport" filter="true"/>
        </div>
        <div>
            <button type="button" id="reloadActionPlanBtn" class="btn border-primary btn-soft-primary"
                    @click="fetchData()">
                <i class="mdi mdi-refresh"></i>
            </button>
            <a href="{{ route('business-information-report.index') }}"
               class="btn border-danger btn-soft-danger">
                {{ __("Del filter") }}
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">
            @component('components.form.select',[
                    'items'=> [
                        'invitation_date_188' => __("188 invitation date"),
                        'lodge_date_188' => __("188 lodge date"),
                        'date_of_grant' => __("Date of Grant"),
                        'length_of_stay' => __("Length of stay"),
                        'first_arrival_to_state' => __("First Arrival to state"),
                        'eoi_date' => __("EOI date"),
                        'visa_188_ext_visa_grant_date' => __("188 EXT visa grant date"),
                        'visa_188_ext_visa_expiry_date' => __("188 EXT visa expiry date"),
                        'starting_the_first_year_of_business_date' => __("Starting the first year of business"),
                        'starting_the_second_year_of_business_date' => __("Starting the second year of business"),
                        ],
                    'itemsKeyValue' => true,
                    'name' => 'date_type',
                    "id" => "date_type",
                    "class" => "urlAddParameterFilterBusinessInformationReport",
                    'pleasechoose' => 'Please Choose',
                    'label' => 'Filter by',
                    'selected' => request()->get('date_type','')
                ])@endcomponent
        </div>

        <div class="col-sm-2">
            @component("components.form.input",[
                'value' => isset(request()->from_date) ? Carbon::now()->addDays(-90)->format('Y-m-d') : \Carbon\Carbon::now()->addDays(-90)->format('Y/m/d'),
                'name' => 'from_date',
                'label' => 'From date',
                'class' => 'datepicker urlAddParameterFilterBusinessInformationReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=yyyy/mm/dd'
            ])@endcomponent
        </div>

        <div class="col-sm-2">
            @component("components.form.input",[
                'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : \Carbon\Carbon::now()->addDays(+90)->format('Y/m/d'),
                'name' => 'to_date',
                'label' => 'To date',
                'class' => 'datepicker urlAddParameterFilterBusinessInformationReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=yyyy/mm/dd'
            ])@endcomponent
        </div>
    </div>
</div>
