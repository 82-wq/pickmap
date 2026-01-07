<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('addresses.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-7">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="col-md-3">
                @component('components.form.select',[
                    "items" => \App\Constants\UserItemConstant::STATUSES,
                    "label" => "Status",
                    "name" => "status",
                    "id" => "statusFilterAddress",
                    "filter" => true,
                    "class" => "urlAddParameterFilterAddress ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('addresses','address') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
    <script>
        var visa_id = {{ request()->get('visa_id',0) }};
        var parent_id = {{ request()->get('parent_id',0) }};
        var item_id = {{ request()->get('item_id',0) }};
        $(document).ready(function () {
            if (visa_id > 0) generateItems(visa_id, 0, 'AccountingSteps', parent_id);
            if (visa_id > 0 && parent_id > 0) generateItems(visa_id, parent_id, 'AccountingSteps', item_id);
        });
        $('select.visa_id').change(function (e) {
            generateItems(this.value, 0, 'AccountingSteps');
        });

        $('select.parent_id').change(function (e) {
            generateItems($("select.visa_id").val(), this.value, 'AccountingSteps');
        });
    </script>
@endpush