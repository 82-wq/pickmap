<div class="modal fade"
     id="createEventModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-header ">
                <h5>
                    ایجاد رویداد جدید
                    <span class="loadingModal d-none"><x-spinner-15px color="text-primary"/></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="post" id="createEventModalForm">
                    <div class="row">
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Title',
                                'name' => 'name',
                                'required' => true,
                            ])@endcomponent
                        </div>

{{--                        <div class="col-md-4">--}}
{{--                            <x-visa-list name="visa_id" id="visa_id_CreateEventModal" filter="true" />--}}
{{--                        </div>--}}
{{--                        <div class="col-md-8">--}}
{{--                            <div class="form-group">--}}
{{--                                <div class="d-flex justify-content-between align-items-center">--}}
{{--                                   <div>--}}
{{--                                       مرحله--}}
{{--                                       <span class="loadingModal_VisaSelect d-none"><x-spinner-15px color="text-primary"/></span>--}}
{{--                                   </div>--}}
{{--                                    <div>--}}
{{--                                        <label for="">--}}
{{--                                            <input type="checkbox"--}}
{{--                                                   style="vertical-align: middle;"--}}
{{--                                                   name="is_for_visa" id="is_for_visa" value="1">--}}
{{--                                            ارسال برای همه مراحل--}}
{{--                                        </label>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <select class="form-control" name="label_id" id="label_id_CreateEventModal">--}}
{{--                                </select>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'label' => 'Description',
                                'name' => 'description',
                                'rows' => 4
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Link',
                                'name' => 'link',
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'Start date (miladi)',
                                'name' => 'start_date',
                                'class' => 'datepicker',
                                'attributes' => ' data-provide=datepicker '
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'Start date (Jalali)',
                                'name' => 'start_date_jalali',
                                 'placeholder' => ConvertDateMiladiToJalali(\Carbon\Carbon::now()->format('Y/m/d'))
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'End date (miladi)',
                                'name' => 'end_date',
                                'class' => 'datepicker',
                                'attributes' => ' data-provide=datepicker '
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'End date (Jalali)',
                                'name' => 'end_date_jalali',
                                'placeholder' => ConvertDateMiladiToJalali(\Carbon\Carbon::now()->format('Y/m/d'))
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Days (Jalali)',
                                'name' => 'day_ir',
                                'placeholder' => 'یکشبه ها و چهارشنبه ها ... '
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            @component('components.form.input',[
                                'label' => 'Days (Miladi)',
                                'name' => 'day_aud',
                                'placeholder' => 'یکشبه ها و چهارشنبه ها ... '
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'Start time (Iran)',
                                'name' => 'start_time_ir',
                                'type' => 'time'
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'End time (Iran)',
                                'name' => 'end_time_ir',
                                'type' => 'time'
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'Start time (AUD)',
                                'name' => 'start_time_aud',
                                'type' => 'time'
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            @component('components.form.input',[
                                'label' => 'End time (AUD)',
                                'name' => 'end_time_aud',
                                'type' => 'time'
                            ])@endcomponent
                        </div>
                        <div class="col-md-3">
                            <label for="is_required">
                                <input type="checkbox" name="is_active" id="is_active" value="1" style="vertical-align: middle">
                                آیا رویداد فعال است؟
                            </label>
                        </div>
                        <div class="col-md-3">
                            <label for="is_required">
                                <input type="checkbox" name="hide_for_client" id="hide_for_client" value="1" style="vertical-align: middle">
                                این ایونت را به کلاینت نشان نده
                            </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary waves-effect submit"
                                    onclick="saveEvent(this);">
                                {{ __("Save and update") }}
                                <span class="loadingModal d-none"><x-spinner-15px color="text-white"/></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let createEventModalParent = $("#createEventModal");
        let loadingModal = 'loadingModal';
        // let loadingModal_VisaSelect = 'loadingModal_VisaSelect';
        let EventID = 0;
        let eventFormMode = 'STORE';
        $('#createEventModal').on('shown.bs.modal', function (event) {
            EventID = $(event.relatedTarget).data('id');
            resetFormById('createEventModalForm');
            if(EventID == 0){
                eventFormMode = 'STORE';
            }else{
                eventFormMode = 'UPDATE';
                FetchEventData();
            }
            // $('#visa_id_CreateEventModal').select2({
            //     dropdownParent: $('#createEventModal')
            // });
            // $('#label_id_CreateEventModal').select2({
            //     dropdownParent: $('#createEventModal')
            // });
        });

        {{--$("select#visa_id_CreateEventModal").on('change', function (event) {--}}
        {{--    let visa_id = createEventModalParent.find("select#visa_id_CreateEventModal").val();--}}
        {{--    let URL = `{{ url('/') }}/api/panel/v3/visa-labels?visa_id=${visa_id}`;--}}
        {{--    openLoading(true,loadingModal_VisaSelect);--}}
        {{--    ajaxSender(URL, 'get', 'get', '', function (res) {--}}
        {{--        let data = res.data;--}}
        {{--        createEventModalParent.find("select#label_id_CreateEventModal").html(generateLabelList(data?data:[])).select2();--}}
        {{--        openLoading(false,loadingModal_VisaSelect);--}}
        {{--        function generateLabelList(data){--}}
        {{--            let row = `<option value="">{{ __("No one") }}</option>`;--}}
        {{--            if(data.length > 0){--}}
        {{--                $.each(data, function (key,value){--}}
        {{--                    row += `<option value="${value.id}">${value?.full_name}</option>`;--}}
        {{--                });--}}
        {{--            }--}}
        {{--            return row;--}}
        {{--        }--}}
        {{--    });--}}
        {{--});--}}

        function FetchEventData(){
            let URL = `/api/panel/v3/events/${EventID}`
            let para = `id=${EventID}`;
            ajaxSender(URL,'get','get',para,function (res){
                let {data} = res;
                createEventModalParent.find("input[name='name']").val(data?.name);
                createEventModalParent.find("textarea[name='description']").val(data?.description);
                createEventModalParent.find("input[name='end_date']").val(data?.end_date);
                createEventModalParent.find("input[name='start_date']").val(data?.start_date);
                createEventModalParent.find("input[name='end_date_jalali']").val(data?.end_date_jalali);
                createEventModalParent.find("input[name='start_date_jalali']").val(data?.start_date_jalali);
                createEventModalParent.find("input[name='end_time_aud']").val(data?.end_time_aud);
                createEventModalParent.find("input[name='start_time_aud']").val(data?.start_time_aud);
                createEventModalParent.find("input[name='end_time_ir']").val(data?.end_time_ir);
                createEventModalParent.find("input[name='start_time_ir']").val(data?.start_time_ir);
                createEventModalParent.find("input[name='link']").val(data?.link);
                createEventModalParent.find("input[name='day_ir']").val(data?.day_ir);
                createEventModalParent.find("input[name='day_aud']").val(data?.day_aud);
                // createEventModalParent.find("select[name='visa_id']").val(data?.visa_id).change();
                // if(data?.is_for_visa){
                //     createEventModalParent.find("input[name='is_for_visa']").prop('checked',true);
                // }else{
                //     createEventModalParent.find("input[name='is_for_visa']").prop('checked',false);
                // }
                if(data?.is_active){
                    createEventModalParent.find("input[name='is_active']").prop('checked',true);
                }else{
                    createEventModalParent.find("input[name='is_active']").prop('checked',false);
                }
                if(data?.hide_for_client){
                    createEventModalParent.find("input[name='hide_for_client']").prop('checked',true);
                }else{
                    createEventModalParent.find("input[name='hide_for_client']").prop('checked',false);
                }
                // if(data?.is_public){
                //     createEventModalParent.find("input[name='is_public']").prop('checked',true);
                // }else{
                //     createEventModalParent.find("input[name='is_public']").prop('checked',false);
                // }

                // if(data?.label_id && data?.label){
                //     openLoading(true,loadingModal_VisaSelect);
                // }
                // delayToRun(function (){
                //     if(data?.label_id && data?.label){
                //         let opt = `<option value="${data?.label_id}">${data?.label?.full_name}</option>`
                //         createEventModalParent.find("select#label_id_CreateEventModal").append(opt).val(data?.label_id).change()
                //     }
                //     openLoading(false,loadingModal_VisaSelect);
                // },2000)
            })
        }

        function saveEvent(object) {
            openLoading(true,loadingModal);
            let fd = new FormData();
            // fd.append('visa_id', createEventModalParent.find("select#visa_id_CreateEventModal").val());
            fd.append('name', createEventModalParent.find("input#name").val());
            fd.append('description', createEventModalParent.find("textarea#description").val());
            fd.append('start_date', createEventModalParent.find("input#start_date").val());
            fd.append('start_date_jalali', createEventModalParent.find("input#start_date_jalali").val());
            fd.append('end_date', createEventModalParent.find("input#end_date").val());
            fd.append('end_date_jalali', createEventModalParent.find("input#end_date_jalali").val());
            fd.append('day_aud', createEventModalParent.find("input#day_aud").val());
            fd.append('day_ir', createEventModalParent.find("input#day_ir").val());
            fd.append('start_time_ir', createEventModalParent.find("input#start_time_ir").val());
            fd.append('end_time_ir', createEventModalParent.find("input#end_time_ir").val());
            fd.append('start_time_aud', createEventModalParent.find("input#start_time_aud").val());
            fd.append('end_time_aud', createEventModalParent.find("input#end_time_aud").val());
            fd.append('end_time_aud', createEventModalParent.find("input#end_time_aud").val());
            fd.append('link', createEventModalParent.find("input#link").val());
            // if(createEventModalParent.find('input#is_for_visa').is(":checked")){
            //     fd.append('is_for_visa', 1);
            // }else{
            //     fd.append('label_id', createEventModalParent.find("select#label_id_CreateEventModal").val());
            //     fd.append('is_for_visa', 0);
            // }
            fd.append('is_active', (createEventModalParent.find("input#is_active").is(":checked") ? 1 : 0));
            fd.append('hide_for_client', (createEventModalParent.find("input#hide_for_client").is(":checked") ? 1 : 0));
            // fd.append('is_public', (createEventModalParent.find("input#is_public").is(":checked") ? 1 : 0));
            fd.append('_token', "{{ csrf_token() }}");
            let url = `{{ url('/') }}/api/panel/v3/events`;
            if(eventFormMode == "STORE"){
                fd.append('_method', "POST");
            }else{
                url = `{{ url('/') }}/api/panel/v3/events/${EventID}`;
                fd.append('_method', "PATCH");
            }

            $.ajax({
                url: url,
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false,loadingModal);
                    // $("#createEventModal").modal("hide");
                    GetEventList(1)
                },
                error: function (data) {
                    openLoading(false,loadingModal);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
