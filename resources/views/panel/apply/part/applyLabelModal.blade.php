<div class="modal fade" id="applyLabelModal">
    <div class="modal-dialog modal-xl"
         role="document">
        <div class="modal-content"
             id="applyLabelModal-parent">
            <div class="modal-header">
                <h5 class="modal-title">
                    <span>
                        {{ __("Select file steps") }}
                    </span>
                    <span class="d-block text-muted font-11 ">
                        <span class="client_name"></span>
                        <span class="font-14"> . </span>
                        <span class="visa_name"></span>
                    </span>
                </h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row">
                    <div class="col-lg-8">
                        <form onchange="runEnableSubmitBtn();" class="card-body modalform">
                            <input type="hidden" name="operator_id" id="operator_id" value="{{ auth()->id() }}">
                            <input type="hidden" name="apply_id" id="apply_id" value="">
                            @csrf
                            @method("PATCH")
                            <div class="row">
                                <div class="row">
                                    <div class="col-12">
                                        @component('components.form.select',[
                                            'name' => 'label_id',
                                            'label' => 'Step selection',
                                        ])@endcomponent
                                    </div>

                                    <div class="col-12 step_duration_by_apply_section d-none">
                                        @component('components.form.input',[
                                            'name' => 'step_duration_by_apply',
                                            'label' => 'Step duration by apply',
                                            'value' => 0,
                                            'readonly' => true,
                                        ])@endcomponent
                                    </div>
{{--                                    {{ checkIsSuperAdmin() || (isset($apply) && $apply->execution_id == auth()->id()) ? '' : 'd-none' }}--}}
                                    <div class="col-12 mb-2 ">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox"
                                                   onchange="extends_date_checkbox_check(this)"
                                                   id="extends_date_checkbox" name="extends_date_checkbox">
                                            <label class="form-check-label" for="inlineCheckbox1">
                                                {{ __("Need more days?") }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row  extends_date_section d-none">
                                    <div class="col-6">
                                        @component('components.form.select',[
                                              'items' => \App\Constants\ApplyLabelDurationConstant::WhoRequestExtraDate,
                                              'name' => 'who_request_extra_date',
                                              'label' => 'Who requested extra time?',
                                              'pleasechoose' => true,
                                              'styleFormGroup' => 'margin-bottom:5px!important; ',
                                          ])@endcomponent
                                    </div>
                                    <div class="col-6">
                                        @component('components.form.input',[
                                            'name' => 'extends_date',
                                            'label' => 'number of days',
                                            'value' => 0,
                                            'class' => 'inputNumberEn ',
                                            'styleFormGroup' => 'margin-bottom:5px!important; ',
                                        ])@endcomponent
                                    </div>
                                    <div class="col-12">
                                        @component('components.form.select',[
                                            'items' => \App\Constants\ApplyLabelDurationConstant::Reason,
                                            'name' => 'reason',
                                            'label' => 'The reason for requesting an extension',
                                            'pleasechoose' => true,
                                             'styleFormGroup' => 'margin-bottom:5px!important; ',
                                       ])@endcomponent
                                    </div>
                                    <div class="col-12">
                                        @component('components.form.textarea',[
                                            'name' => 'description',
                                            'label' => 'Description',
                                             'rows' => 2,
                                             'styleFormGroup' => 'margin-bottom:15px!important; ',
                                       ])@endcomponent
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <button class="btn btn-success waves-effect width-md waves-light submitBtn"
                                            type="button"
                                            onclick="saveLabelApply(this);">
                                        {{ __("Save And Update") }}
                                    </button>
                                    <button class="btn btn-soft-secondary waves-effect width-md waves-light"
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"
                                            aria-label="Close">
                                        {{ __("Close") }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4">
                        <div class="mx-2  card-body border border-light rounded-3 mb-4" style="background: #F4F5F7;max-height: 75vh;
    overflow-y: scroll;">
                            <h3 class="mb-3">
                                {{ __("Additional day report") }}
                            </h3>

                            <div class="all_label_duration_list" id="all_label_duration_list">
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>

@push('css')
    <style>
        .parentItem{
            font-weight: bold!important;
        }
    </style>
@endpush

@push('js')
    <script>
        const applyLabelModalParent = $('#applyLabelModal-parent');
        $('#applyLabelModal').on('show.bs.modal', function (event) {

            $(applyLabelModalParent).find("input#apply_id").html($(event.relatedTarget).data('apply_id'));
            $(applyLabelModalParent).find(".client_name").html($(event.relatedTarget).data('client_name'));
            $(applyLabelModalParent).find(".visa_name").html($(event.relatedTarget).data('visa_name'));
            $(applyLabelModalParent).find('input[name="extends_date_checkbox"]').prop('checked', false)
            $(applyLabelModalParent).find('input[name="extends_date"]').val(0)
            $(applyLabelModalParent).find(".extends_date_section").addClass("d-none");
            $(applyLabelModalParent).find(".all_label_duration_list").html(loadingHtml())
            $(applyLabelModalParent).find(".submitBtn").prop('disabled',true);
            $.ajax({
                url: '{{ route('trello.index') }}',
                type: 'get',
                data: 'apply_id={{ request()->get('apply_id') }}&visa_id={{ request()->get('visa_id') }}&user_id={{ request()->get('user_id') }}&parent_id_show=' + 0,
                success: function (data) {
                    let labels = data.labels;
                    let last_label_duration = labels.apply.last_label_duration;
                    $(applyLabelModalParent)
                        .find("select[name='label_id']")
                        .html(generateLabel(labels));
                    $(applyLabelModalParent)
                        .find(".all_label_duration_list").html(generateLabelDurationLog(labels.apply.label_durations))

                    checkStepDurationlength();

                    //fetch form
                    $(applyLabelModalParent).find("select[name='who_request_extra_date']").val(last_label_duration.who_request_extra_date).change();
                    $(applyLabelModalParent).find("input[name='extends_date']").val(last_label_duration.extends_date);
                    $(applyLabelModalParent).find("input[name='reason']").val(last_label_duration.reason).change();
                    $(applyLabelModalParent).find("textarea[name='description']").val(last_label_duration.description);
                    $(applyLabelModalParent).find("input[name='step_duration_by_apply']").val(last_label_duration.step_duration_by_apply);
                    if (last_label_duration.extends_date != 0) {
                        $(applyLabelModalParent).find('input[name="extends_date_checkbox"]').prop('checked', true)
                        $(applyLabelModalParent).find(".extends_date_section").removeClass("d-none");
                    }


                    function generateLabel(labels) {
                        let selected = labels.selected?.id;
                        let row = '';
                        if (labels.list.length > 0) {
                            let parent = labels.list.filter((item)=> item.parent_id == 0);
                            $.each(parent, function (key, value) {
                                // row += `<optgroup label="${value.name}">`;

                                row += `<option class="parentItem" ${value.id == selected ? "selected" : ""} data-step-duration="${value.step_duration}" value="${value.id}" label="${value.name}" >`;
                                row += value.name;
                                row += '</option>';

                                let child = labels.list.filter((child) => child.parent_id == value.id);
                                if(child.length > 0){
                                    $.each(child, function (key2, value2) {
                                        row += `<option ${value2.id == selected ? "selected" : ""} data-step-duration="${value2.step_duration}" value="${value2.id}">`;
                                        row += value2.name;
                                        row += '</option>';
                                    })
                                }

                                // row += '</optgroup>';

                            });
                        }
                        return row;
                    }


                    function generateLabelDurationLog(data) {
                        if (data.length == 0) return emptyList("{{__("Empty")}}")

                        let row = '';
                        let listLabel = sortLabelId(data)
                        $.each(listLabel, function (key, value) {
                            let filteredData = data.filter((item) => (item.label_id == value && item.extends_date > 0));
                            // data.filter(item => item.extends_date > 0);
                            // filteredData = filteredData.filter(item => item.label_id == value);
                            if(filteredData.length > 0){
                                row += `<div class="row mb-2 mt-3 " data-id="">
                                        <div class="col-12 px-0 mb-2">
                                            <span class="font-12 mb-0 d-inline rounded-3 px-2 py-1" style="background:${filteredData[0]?.label?.bg_color};color:${filteredData[0]?.label?.text_color}">
                                                ${filteredData[0]?.label?.full_name}
                                            </span>
                                        </div>
                                    </div>`;
                                filteredData.map((item2) => row += generateRow(item2));
                            }
                        })


                        return row;

                        function sortLabelId(data) {
                            let LabelIDs = [];
                            $.each(data, function (k, v) {
                                if ($.inArray(v.label_id, LabelIDs) === -1) {
                                    LabelIDs.push(v.label_id);
                                }
                            })
                            return LabelIDs;
                        }


                        function generateRow(item) {
                            let who_request_extra_date = '{{ __("System") }}';
                            if (item?.who_request_extra_date == 'Operator') {
                                who_request_extra_date = "{{ __("Operator") }}";
                            } else if (item?.who_request_extra_date == 'Client') {
                                who_request_extra_date = "{{ __("Client") }}";
                            }
                            return `
                        <div class="row mb-2 " style="border-bottom: 1px solid #e4e6e9;" data-id="">

                                        <div class="col-8">
                                            <span class="text-warning font-14 text-warning-2">
                                              ${item?.extends_date} {{ __("Day") }}
                            </span>
                                        <span class="font-11" title="${item?.operator?.full_name}">
                                           {{ __("extends by") }} ${who_request_extra_date}
                                        </span>


                            </div>
                            <div class="col-4">
                            <span class="text-left d-block font-12" title="${item?.show_created_at_jalali}" style="padding-top: 3px;">
                                ${item?.show_created_at}
                            </span>
                            </div>
                            <div class="mt-2">
                                <p class="mb-0 font-12 justify-content-between"><span>{{ __("Cause:") }}</span> <span class="font-10 d-block"> ${item?.reason != null ? item?.reason : ''}</span> </p>
                                            <p class="text-dark font-12">
                                                ${item?.description != null ? item?.description : ''}
                                            </p>
                                        </div>
                                    </div>
                                    `;
                        }

                    }
                },
            });

            $('#label_id').select2({
                // templateResult: formatState,
                // templateSelection: formatState,
            });


            function formatState(state) {

                if (!state.id) {
                    return state.name;
                }
                if(state.parent_id == 0){
                    var $state = $(
                        '<span class="parentItem">' + state.name + '</span>'
                    );
                }else{
                    var $state = $(
                        '<span class="">' + state.name + '</span>'
                    );
                }

                return $state;
            }
        });

        $("#applyLabelModal-parent select#label_id").on("change", function (event) {
            checkStepDurationlength();
        });

        function runEnableSubmitBtn(object){
            $(applyLabelModalParent).find(".submitBtn").prop('disabled',false);
            $(applyLabelModalParent).find(".submitBtn").removeAttr('disabled');

        }
        function checkStepDurationlength() {
            let step_duration = $('#applyLabelModal-parent select#label_id').find('option:selected', this).attr('data-step-duration')
            let hasParentClass = $('#applyLabelModal-parent select#label_id').find('option:selected', this).attr('class')
            if (step_duration == 0) {
                if(hasParentClass == "parentItem"){
                    $(applyLabelModalParent).find(".step_duration_by_apply_section").addClass("d-none");
                    $(applyLabelModalParent).find("#step_duration_by_apply").val(0);
                    $(applyLabelModalParent).find("#step_duration_by_apply").prop('readonly',true);
                }else{
                    $(applyLabelModalParent).find(".step_duration_by_apply_section").removeClass("d-none");
                    $(applyLabelModalParent).find("#step_duration_by_apply").prop('readonly',false);
                }

            } else {
                if(hasParentClass == "parentItem"){
                    $(applyLabelModalParent).find(".step_duration_by_apply_section").addClass("d-none");
                    // $(applyLabelModalParent).find("#step_duration_by_apply").val(0);
                    $(applyLabelModalParent).find("#step_duration_by_apply").prop('readonly',true);
                }else{
                    $(applyLabelModalParent).find(".step_duration_by_apply_section").addClass("d-none");
                    $(applyLabelModalParent).find("#step_duration_by_apply").val(0);
                    $(applyLabelModalParent).find("#step_duration_by_apply").prop('readonly',true);
                }

            }

            $(applyLabelModalParent).find('input[name="extends_date_checkbox"]').prop('checked', false)
            extends_date_checkbox_check($(applyLabelModalParent).find('input[name="extends_date_checkbox"]'));

        }

        function extends_date_checkbox_check(object) {
            if ($(object).is(":checked")) {
                $(applyLabelModalParent).find(".extends_date_section").removeClass("d-none");
            } else {
                $(applyLabelModalParent).find(".extends_date_section").addClass("d-none");

                $(applyLabelModalParent).find("select[name='who_request_extra_date']").val('').change();
                $(applyLabelModalParent).find("input[name='extends_date']").val(0);
                $(applyLabelModalParent).find("input[name='reason']").val('').change();
                $(applyLabelModalParent).find("textarea[name='description']").val('');

            }
        }


        function saveLabelApply(object) {
            let form = $(object).closest('.modalform')[0];
            let label_id = $(form).find('select[name="label_id"]').val();
            let operator_id = $(form).find('input[name="operator_id"]').val();
            let parameter = `type=label&apply_id={{ request()->get('apply_id') }}&user_id={{ request()->get('user_id') }}&visa_id={{ request()->get('visa_id') }}&label_id=${label_id}&operator_id=${operator_id}`;
            $.ajax({
                url: '{{ route('trello.store') }}',
                type: 'post',
                _method: 'POST',
                data: parameter + '&_token={{ csrf_token() }}',
                success: function (data) {
                    flash(response.message, 'success');
                },
            });

            let data = new FormData;
            data.append("_token", "{{ csrf_token() }}");
            data.append("type", 'label');
            data.append("apply_id", '{{ request()->get('apply_id') }}');
            data.append("user_id", '{{ request()->get('user_id') }}');
            data.append("visa_id", '{{ request()->get('visa_id') }}');
            data.append("label_id", label_id);
            data.append("operator_id", operator_id);
            data.append("extends_date", $(form).find('input[name="extends_date"]').val());
            data.append("step_duration_by_apply", $(form).find('input[name="step_duration_by_apply"]').val());
            data.append("who_request_extra_date", $(form).find('select[name="who_request_extra_date"]').val());
            data.append("reason", $(form).find('select[name="reason"]').val());
            data.append("description", $(form).find('textarea[name="description"]').val());

            $.ajax({
                url: '{{ route('apply-label-duration.store') }}',
                type: 'post',
                data: data,
                contentType: false,
                processData: false,
                success: function (response) {
                    showTrelloModel()
                    $("#applyLabelModal").modal('hide');
                    flash(response.message, 'success');
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });

        }
    </script>
@endpush
