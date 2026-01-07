<div id="actions" class="row filter_box py-2" xmlns="">
    <form action="#" method="get" class="py-2">
        <div class="row">
            <div class="col-md-2">
                <x-user-list class="urlAddParameter" filter="true"/>
            </div>
            <div class="col-md-2">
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

            <div class="col-md-2">
                @component('components.form.select',[
                    "filter" => true,
                        'items'=> \App\Models\Institute::query()->get(['id','name'])->pluck('name','id'),
                        'name' => 'institute',
                        "id" => "institute_filter",
                        "class" => "urlAddParameter",
                        'itemsKeyValue' =>  false,
                        'label' => 'Name of university/school',
                        'required' => true,
                        'attributes' => 'onchange=getCampusList(this) '
                    ])@endcomponent
            </div>


            <div class="col-md-2">
                @component('components.form.select',[
                        "filter" => true,
                        'name' => 'campus_id',
                        'id' => 'campus_id_filter',
                        "class" => "urlAddParameter",
                        'label' => 'Campus',
                ])@endcomponent
            </div>


            <div class="col-sm-2">
                @component('components.form.select',[
                    'items'=> $years,
                    'name' => 'start_term_year',
                    "id"   => "start_term_year_filter",
                    "class"=> "urlAddParameter",
                    'label' => 'Choose year',
                    "filter" => true,
                ])@endcomponent
            </div>
            <div class="col-sm-2">
                @component('components.form.select',[
                        'items'=> $termIds,
                        'name' => 'start_term',
                        "id" => "start_term_filter",
                        "class" => "urlAddParameter",
                        "filter" => true,
                        'label' => 'Start term',
                    ])@endcomponent
            </div>
            <div class="col-sm-2">
                @component('components.form.select',[
                                       'items'=> \App\Constants\AdmissionConstant::Affer_Status,
                                       'name' => 'offer_status',
                                       "id" => "offer_status_filter",
                                       "class" => "urlAddParameter",
                                       "filter" => true,
                                       'label' => 'Status',
                                   ])@endcomponent
            </div>


            <div class="col-sm-2 text-start d-grid align-items-center" dir="ltr">
                <a href="{{ route('field-selection-report.index') }}"
                   class="btn btn-outline-danger">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
    <script>

        // فیلتر دانشکده بر اساس دانشگاه
        $('#institute_filter').on('select2:selecting', function(e) {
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
                    $("#actions").find("#campus_id_filter").html(row).select2();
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
