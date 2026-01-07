<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="row">


            @if($showUserList)
                <div class="col-md-2">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="col-md-2">
                @component('components.form.select',[
                    'label' => 'Assessment result',
                    'name' => 'assessment_result',
                    'filter' => true,
                    'items' => \App\Constants\AssessmentMadeConstant::AdmissionResult,
                    'selected' => request()->assessment_result,
                    'class' => 'urlAddParameter'
                ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component("components.form.input",[
                    'value' => isset(request()->from_date) ? date("d/m/Y", strtotime(request()->from_date)) : NULL,
                    'name' => 'from_date',
                    'label' => 'From date',
                    'class' => 'datepicker urlAddParameter',
                    'autocomplete' => "off",
                    'placeholder' => 'd/m/Y',
                    'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                ])@endcomponent
            </div>

            <div class="col-sm-2">
                @component("components.form.input",[
                    'value' => isset(request()->to_date) ? date("d/m/Y", strtotime(request()->to_date)) : NULL,
                    'name' => 'to_date',
                    'label' => 'To date',
                    'class' => 'datepicker urlAddParameter',
                    'autocomplete' => "off",
                    'placeholder' => 'd/m/Y',
                    'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                ])@endcomponent
            </div>

            <div class="col-sm-2 text-start" dir="ltr">
                <label class="d-block pt-3"></label>
                <a href="{{ route('assessments-made-report.index') }}"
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
        $('#institute').on('select2:selecting', function (e) {
            let instituteSelected = $('#institute').find(':selected').val();
            console.log(instituteSelected);
            let url = '{{ url('/campuses') }}';
            $.ajax({
                method: "get",
                url: url,
                data: {"institute_id": e.params.args.data.id},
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

                if (visa_id != '') {
                    $.each(data, function (key, value) {
                        row += '<option value="' + value.id + '" style="background-color: ' + value.bg_color + '; color: ' + value.text_color + '">' + value.full_name + '</option>';
                    });
                }


                label.html(row).select2();
            })
        });
    </script>
@endpush
