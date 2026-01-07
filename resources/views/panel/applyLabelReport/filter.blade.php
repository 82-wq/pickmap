<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="row">
            <div class="col-sm-2">
                <x-visa-list :filter="True" class="urlAddParameter"
                             :selected="(request()->get('visa_id')??'')"/>
            </div>
            <div class="col-sm-2 d-none">
                @component('components.form.select',[
                    "filter" => true,
                    "label" => "Label",
                    "multiple" => true,
                    "name" => "label_id",
                    "id" => "label_id",
                    "class" => "urlAddParameter label_id",
                ])@endcomponent
            </div>


            <div class="col-sm-2 text-start" dir="ltr">
                <label class="d-block">‌</label>
                <a href="{{ url('/apply-label-report?visa_id=&label_id[]=') }}"
                   class="btn btn-outline-danger">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
    <script>
        var Apply_ID = 0;
        var Visa_ID = "{{request()->get('visa_id','')}}";
        var User_ID = 0;
        {{--var Label_ID = "{{request()->get('label_id','')}}";--}}
        $(document).ready(function () {
            $("select#visa_id").val(Visa_ID).change().select2()
        });

        $("select#visa_id").on("change", function (event) {
            $("select#label_id").val('').change().select2()
            let visa_id = $(this).val();
            let label = $("select#label_id");
            let url = "{{ route('labels.list') }}?visa_id=" + visa_id;
            let parameter = 'visa_id=' + visa_id;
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
