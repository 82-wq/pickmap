<div class="card" id="ApplyVisaParent">
    <div class="card-body">
        <form action="#"
              method="POST"
              data-method="PATCH"
              data-flash="true"
              data-log="false">
            <input name="id" type="hidden" value="{{ isset($apply) ? $apply->id : '' }}">
            <input name="redirectBack" type="hidden" value="{{ url()->full() }}">
            <input name="type" type="hidden" value="applyVisaUpdate">

            <div class="row mb-0">
                <div class="col-md-12 mb-3 ">
                    <h4 class="" onclick="getApplyVisaInformation();">
                        {{ __('Visa information') }}
                    </h4>
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_visa_lodge_date : null,
                        'name' => 'visa_lodge_date',
                        'label' => 'لاج ویزا',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-md-3">
                    @component('components.form.input',[
                        'value' => isset($apply) ? $apply->show_visa_get_result_date : null,
                        'name' => 'visa_get_result_date',
                        'label' => 'دریافت نتیجه ویزا',
                        'class' => 'datepicker ',
                        'attributes' => ' data-provide=datepicker '
                    ])@endcomponent
                </div>
                <div class="col-sm-3">
                    @component('components.form.select',[
                        "items" => [
                            'positive' => __("Positive"),
                            'negative' => __("Negative")
],
                        'itemsKeyValue' => true,
                        'translate' => false,
                        "label" => "Visa status",
                        "name" => "visa_status",
                        "required" => "required",
                        "selected" => isset($apply) ? $apply->visa_status : null,
                    ])@endcomponent
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 d-flex justify-content-end">
                    <button type="button" onclick="UpdateApply();" class="btn btn-primary">
                        {{ __("Save and update") }}
                        <span class="loading d-none"><x-spinner-15px color="text-white"/></span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


@push('js')
    <script>
        let ApplyContractParent = $("#ApplyVisaParent");
        $(document).ready(function () {
            getApplyVisaInformation();
        })

        function UpdateApply() {
            let fd = new FormData();
            fd.append('id', {{$apply->id}});
            fd.append('visa_lodge_date', ApplyContractParent.find("input#visa_lodge_date").val());
            fd.append('visa_get_result_date', ApplyContractParent.find("input#visa_get_result_date").val());
            fd.append('visa_status', ApplyContractParent.find("select#visa_status").val());
            fd.append('where', "applyVisaUpdate");
            fd.append('_method', "PATCH");
            fd.append('_token', "{{ csrf_token() }}");
            openLoading(true, `loading`);
            $.ajax({
                url: '{{url('/')}}/api/panel/v3/applies/{{$apply->id}}',
                type: 'post',
                data: fd,
                contentType: false,
                processData: false,
                success: function (response) {
                    openLoading(false, `loading`);
                    flash("{{ __("Update successfully") }}", 'success');
                },
                error: function (data) {
                    openLoading(false, `loading`);
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                    });
                },
            });
        }
    </script>
@endpush
