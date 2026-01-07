<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="row">
            <div class="col-sm-3">
                @component('components.form.select',[
                    "filter" => true,
                    "class" => "urlAddParameter",
                    "id" => "Country",
                    "label" => "Country",
                    "items" => ( \App\Models\Country::where('name','Australia')->first() )->pluck('name','id')->toArray(),
                    "name" => "country_id",
                    'itemsKeyValue' => true,
                ])@endcomponent
            </div>


            <div class="col-sm-3">
                @component('components.form.select',[
                        'items'=> \App\Models\Institute::query()->get(['id','name'])->pluck('name','id'),
                        'name' => 'institute',
                        "id" => "institute",
                        "class" => "urlAddParameter",
                        'placeholder' => 'Please Choose',
                        'itemsKeyValue' =>  false,
                        'label' => 'Name of university/school',
                        'required' => true,
                        'attributes' => 'onchange=getCampusList(this) '
                    ])@endcomponent
            </div>


            <div class="col-sm-3">
                @component('components.form.select',[
                               'name' => 'campus_id',
                               "class" => "urlAddParameter",
                               'label' => 'Campus',
                               'required' => true,
                           ])@endcomponent
            </div>

            <div class="col-sm-3">
                @component('components.form.select',[
                    "filter" => true,
                    "class"  => "urlAddParameter",
                    "id"     => "Users",
                    "label"  => "Choose client",
                    "items"  => $admissionUsers,
                    "name"   => "user_id",
                    'itemsKeyValue' => true,
                ])@endcomponent
            </div>

            <div class="col-sm-3">
                @component('components.form.select',[
                    "filter" => true,
                    "class"  => "urlAddParameter",
                    "id"     => "officer_id",
                    "label"  => "Officer",
                    "items"  => $officerIds,
                    "name"   => "officer_id",
                    'itemsKeyValue' => true,
                ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component('components.form.select',[
                        'items'=> \App\Constants\AdmissionConstant::Affer_Status,
                        'filter' => true,
                        'name' => 'offer_status',
                        "id" => "offer_status",
                        "class" => "urlAddParameter",
                        'placeholder' => 'Please Choose',
                        'label' => 'Admission status',
                    ])@endcomponent
            </div>
            <div class="col-sm-7">
                <div class="d-flex justify-content-between align-items-center gap-2 bg-light px-2 rounded-2 border border-light overflow-hidden pb-1">
                    <div class="w-50">
                        @component('components.form.select',[
                                'items'=> [
                                    'application_registration_date' => __("Application registration date"),
                                    'date_of_receiving_the_first_result' =>  __("Date of receiving the result") ,
                                    'date_of_receiving_the_result' => __("Date of receiving the final result"),
                                    'date_receipt_coe' => __("Date of receipt of coe"),
                                    'date_sent_to_agent' => __('Date sent to agent'),
                                    'date_of_meeting_final_course' => __('Date of meeting final course'),
                                    'date_of_visa_lodgement' => __('Date of visa lodgement'),
                                    'date_of_visa_grant' => __('Date of visa grant'),
                                    'gs_write_date' => __('GS write date'),
                                    'sop_write_date' => __('SOP write date'),
                                    ],
                                'itemsKeyValue' => true,
                                'name' => 'date_type',
                                "id" => "date_type",
                                "class" => "urlAddParameter",
                                'placeholder' => 'Please Choose',
                                'label' => 'Title',
                                'styleFormGroup' => 'margin-bottom:0px!important; '
                            ])@endcomponent
                    </div>



                    <div class="">
                        @component("components.form.input",[
                            'value' => isset(request()->from_date) ? date("Y/m/d", strtotime(request()->from_date)) : NULL,
                            'name' => 'from_date',
                            'label' => 'From date',
                            'class' => 'datepicker urlAddParameter',
                            'autocomplete' => "off",
                            'placeholder' => 'Y/m/d',
                            'attributes' => 'data-provide=datepicker placeholder=00/00/0000',
                                'styleFormGroup' => 'margin-bottom:0px!important; '

                        ])@endcomponent
                    </div>

                    <div class="">
                        @component("components.form.input",[
                            'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : date('Y/m/d'),
                            'name' => 'to_date',
                            'label' => 'To date',
                            'class' => 'datepicker urlAddParameter',
                            'autocomplete' => "off",
                            'placeholder' => 'Y/m/d',
                            'attributes' => 'data-provide=datepicker placeholder=00/00/0000',
                                'styleFormGroup' => 'margin-bottom:0px!important; '

                        ])@endcomponent
                    </div>
                </div>
            </div>



            <div class="col-sm-2">
                @component('components.form.select',[
                        'items'=> $termIds,
                        'name' => 'start_term',
                        "id" => "start_term",
                        "class" => "urlAddParameter",
                        'placeholder' => 'Please Choose',
                        'label' => 'Start term',
                    ])@endcomponent
            </div>



            <div class="col-sm-2">
                @component('components.form.select',[
                    'items'=> $years,
                    'name' => 'start_term_year',
                    "id"   => "start_term_year",
                    "class"=> "urlAddParameter",
                    'label' => 'Choose year',
                    'placeholder' => 'Please Choose',
                ])@endcomponent
            </div>


            <div class="col-sm-2">
                @component('components.form.select',[
                    'items'=> $type,
                    'name' => 'type',
                    "id"   => "type",
                    "class"=> "urlAddParameter",
                    'label' => 'Grade',
                    'placeholder' => 'Please Choose',
                ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component('components.form.select',[
                    'items'=> array_filter($agent),
                    'name' => 'agent',
                    "id"   => "agent",
                    "class"=> "urlAddParameter",
                    'label' => 'Agent',
                    'placeholder' => 'Please Choose',
                ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component('components.form.select',[
                    'items'=> array_filter($subAgent),
                    'name' => 'sub_agent',
                    "id"   => "sub_agent",
                    "class"=> "urlAddParameter",
                    'label' => 'Sub Agent',
                    'placeholder' => 'Please Choose',
                ])@endcomponent
            </div>
{{--            <div class="col-sm-2">--}}
{{--                @component('components.form.select',[--}}
{{--                        'items'=> \App\Constants\AdmissionConstant::followup_status,--}}
{{--                        'filter' => true,--}}
{{--                        'name' => 'followup_status',--}}
{{--                        "id" => "followup_status",--}}
{{--                        "class" => "urlAddParameter",--}}
{{--                        'placeholder' => 'Please Choose',--}}
{{--                        'label' => 'Followup status',--}}
{{--                    ])@endcomponent--}}
{{--            </div>--}}
        </div>
    </form>
</div>


@push('js')
    <script>

        // فیلتر دانشکده بر اساس دانشگاه
        $('#institute').on('select2:selecting', function(e) {
            let instituteSelected = $('#institute').find(':selected').val();
            console.log(instituteSelected);
            let url = '{{ url('/campuses') }}' ;
            $.ajax({
                method: "get",
                url: url,
                data: {"institute_id" : e.params.args.data.id},
                dataType: "json",

                success: function (response) {
                    let row = '<option value="" > choose item</option>';
                    $.each(response.data, function (key, value) {
                        row += '<option value="' + value.id + '">' + value.name + '</option>';
                    })
                    $("#actions").find("#campus_id").html(row).select2();
                },

            });
        });

        var Apply_ID = 0;
        var Visa_ID = "{{request()->get('visa_id','')}}";
        var User_ID = 0;
        {{--var Label_ID = "{{request()->get('label_id','')}}";--}}
        $(document).ready(function () {
            createLabel();
            $("select#visa_id").val(Visa_ID).change().select2()

            // delayToRun(function () {
            //     $("select#label_id").val(Label_ID).change().select2()
            // }, 1000)

        });

        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span class="' + state.class + '" data-date="' + state.show_date + '">' + state.full_name + '</span>'
            );
            return $state;
        };

        $('.datepicker').datepicker({
            orientation: "bottom"
        });

        function createLabel() {
            $("select#label_id").html('<option value="">{{ __("All items") }}</option>').select2();
        }

        $("select#state").on("change", function (event) {
            $("select#label_id").val('').change().select2()
            let visa_id = $(this).val();
            let label = $("select#label_id");
            let url = "{{ route('admission-report.index') }}?visa_id=" + visa_id;
            let parameter = 'state_id=' + visa_id;
            ajaxSender(url, 'get', 'get', parameter, function (response) {
                let data = response;
                let row = '';
                row += '<option value="">{{ __("All items") }}</option>';

                if(visa_id!=''){
                    $.each(data, function (key, value) {
                        row += '<option value="' + value.id + '" style="background-color: ' + value.bg_color + '; color: ' + value.text_color + '">' + value.full_name + '</option>';
                    });
                }



                label.html(row).select2();
            })
        });
    </script>
@endpush
