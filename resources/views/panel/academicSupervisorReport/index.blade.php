@extends(panelBladeType(), ["page_title"=> __('Academic supervisor report')])

@push('css')
    <style>
        .counter_card{
            background: #f5f6f8;
            border: 3px solid #eff0f3;
            border-radius: 12px !important;
            padding: 1.5rem 1.5rem;
            display: block;
            cursor: pointer;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid" id="AcademicSupervisorParent" x-data="AcademicSupervisorObject">
        @component('components.html.breadcrumb',[
            'active'=> __('Academic supervisor report'),
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body pb-0">
                        <div class="row justify-content-end">
                            <div class="col-sm-2 text-end" dir="ltr">
                                <label class="d-block"></label>
                                <a href="{{ route('academic-supervisor-report.index') }}"
                                   class="btn btn-outline-danger">
                                    {{ __("Del filter") }}
                                </a>
                            </div>
                        </div>
                        @include('panel.academicSupervisorReport.filter')
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/apply-contract-reports?visa_id=8&page=1&date_type=contract_start_date&from_date=${parameters.from_date}&to_date=${parameters.to_date}`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.entry_contract?numberFormat(data?.entry_contract):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                        قرارداد تحصیلی
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/apply-contract-reports?visa_id=8&page=1&date_type=delivery_date_to_executive&from_date=${parameters.from_date}&to_date=${parameters.to_date}`"  class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.delivery_to_operator?numberFormat(data?.delivery_to_operator):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                        تحویل به تیم اجرا
                                    </p>
                                </a>
                            </div>

                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=application_registration_date&from_date=${parameters.from_date}&to_date=${parameters.to_date}`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.file_apply?numberFormat(data?.file_apply):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                        اپلای پرونده
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=date_of_receiving_the_first_result&from_date=${parameters.from_date}&to_date=${parameters.to_date}`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.offer_receive?numberFormat(data?.offer_receive):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                        دریافت آفر
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=date_of_receiving_the_result&from_date=${parameters.from_date}&to_date=${parameters.to_date}`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.get_final_acceptance?numberFormat(data?.get_final_acceptance):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                       دریافت پذیرش نهایی
                                    </p>
                                </a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=date_of_visa_lodgement&from_date=${parameters.from_date}&to_date=${parameters.to_date}`"  class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.visa_lodge?numberFormat(data?.visa_lodge):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                        لاج ویزا
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=date_of_visa_grant&from_date=${parameters.from_date}&to_date=${parameters.to_date}&offer_status=Visa%20granted`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.visa_grant?numberFormat(data?.visa_grant):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                       ویزای گرنت شده
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=date_of_visa_grant&from_date=${parameters.from_date}&to_date=${parameters.to_date}&offer_status=Visa%20refused`"  class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.visa_reject?numberFormat(data?.visa_reject):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                       ویزای ریجکت شده
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=sop_write_date&from_date=${parameters.from_date}&to_date=${parameters.to_date}`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.sop_count?numberFormat(data?.sop_count):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                       تعداد SOP
                                    </p>
                                </a>
                            </div>
                            <div class="col-6 col-md-3 col-lg mb-2">
                                <a :href="`{{ url('/') }}/admission-report?date_type=gs_write_date&from_date=${parameters.from_date}&to_date=${parameters.to_date}`" class="counter_card">
                                    <div class="d-flex gap-2 align-items-center justify-content-start">
                                        <h2 x-text="data?.gs_count?numberFormat(data?.gs_count):0"></h2>
                                        <template x-if="is_fetchData">
                                            <span x-show="is_fetchData"><x-spinner-15px /></span>
                                        </template>
                                    </div>
                                    <p class="text-muted m-0">
                                       تعداد GS
                                    </p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script>
        function AcademicSupervisorObject() {
            return {
                parent: $("#AcademicSupervisorParent"),
                data: null,
                parameters: {
                    from_date: getUrlParameter('from_date', '{{ request()->get('from_date',\Carbon\Carbon::now()->startOfWeek()->format('Y/m/d')) }}'),
                    to_date: getUrlParameter('to_date', '{{ request()->get('to_date',\Carbon\Carbon::now()->format('Y/m/d')) }}'),
                },
                is_fetchData: true,
                init() {
                    this.fetchData();
                    $('.urlAddParameterFilterEOIReport').change(function (e) {
                        urlAddParameter($(e.target).attr('name'), $(e.target).val());
                        if ($(e.target).attr('name') === 'from_date')
                            this.parameters.from_date = $(e.target).val();
                        if ($(e.target).attr('name') === 'to_date')
                            this.parameters.to_date = $(e.target).val();
                        this.parameters.page = 1;
                        this.fetchData();
                    }.bind(this));
                },
                fetchData() {
                    this.is_fetchData = true;
                    axiosGet(`{{ url('/') }}/api/panel/v3/academic-supervisor-report`,this.parameters,function (res){
                        this.data = res?.data;
                    }.bind(this)).then(()=>{
                        this.is_fetchData = false;
                    });
                },
            };
        }
    </script>
@endpush
