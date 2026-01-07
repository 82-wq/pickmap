<div id="actions" class="row filter_box" xmlns="">
{{--    <form--}}
{{--        action=""--}}
{{--        method="get">--}}
{{--        <div class="row">--}}

{{--            @if($showVisaList)--}}
{{--                <div class="col-md-2">--}}
{{--                    <x-visa-list class="urlAddParameter" filter="true"/>--}}
{{--                </div>--}}
{{--            @endif--}}

{{--            @if(isset($for))--}}
{{--                <div class="col-md-2">--}}
{{--                    @component('components.form.select',[--}}
{{--                        "label" => "For",--}}
{{--                        "name" => "for",--}}
{{--                        'items' => [''=>'All item','ExecutiveSteps'=>'ExecutiveSteps','AccountingSteps'=>'AccountingSteps'],--}}
{{--                        'itemsKeyValue' => true,--}}
{{--                        "class" => "urlAddParameter for",--}}
{{--                        "selected" => request()->get('for',''),--}}
{{--                    ])@endcomponent--}}
{{--                </div>--}}
{{--            @endif--}}
{{--            <div class="{{ !$showUserList ? 'col-md-3' : 'col-md-2' }}">--}}
{{--                @component('components.form.select',[--}}
{{--                    "label" => "Parent",--}}
{{--                    "name" => "parent_id",--}}
{{--                    "class" => "urlAddParameter parent_id",--}}
{{--                    "selected" => request()->get('parent_id',''),--}}
{{--                ])@endcomponent--}}
{{--            </div>--}}
{{--            <div class="{{ !$showUserList ? 'col-md-3' : 'col-md-2' }}">--}}
{{--                @component('components.form.select',[--}}
{{--                    "label" => "Parent",--}}
{{--                    "name" => "item_id",--}}
{{--                    "class" => "urlAddParameter item_id",--}}
{{--                    "selected" => request()->get('item_id',''),--}}
{{--                ])@endcomponent--}}
{{--            </div>--}}
{{--            <div class="col">--}}
{{--                <label><p></p></label>--}}
{{--                <a href="{{ request()->get('for') == 'ExecutiveSteps'--}}
{{--                              ? MakeFilterDeleteUrl('executive','userStepExecutive')--}}
{{--                              : MakeFilterDeleteUrl('accounting','userStepAccounting') }}"--}}
{{--                   class="btn btn-outline-danger btn-block  d-block w-100">--}}
{{--                    {{ __("Del filter") }}--}}
{{--                </a>--}}
{{--            </div>--}}
        </div>
    </form>
</div>


@push('js')
{{--    <script>--}}
{{--        let visa_id = {{ request()->get('visa_id',0) }};--}}
{{--        let parent_id = {{ request()->get('parent_id',0) }};--}}
{{--        let item_id = {{ request()->get('item_id',0) }};--}}
{{--        let for_item = "{{ request()->get('for','ExecutiveSteps') }}";--}}

{{--        $(document).ready(function () {--}}
{{--            if (visa_id > 0) generateItems(visa_id, 0, for_item, parent_id);--}}
{{--            if (visa_id > 0 && parent_id > 0) generateItems(visa_id, parent_id, for_item, item_id);--}}
{{--        });--}}

{{--        $('select.visa_id').change(function (e) {--}}
{{--            generateItems(this.value, 0, for_item);--}}
{{--        });--}}

{{--        $('select.for').change(function (e) {--}}
{{--            for_item = $("select.for").val();--}}
{{--            generateItems($("select.visa_id").val(), 0, for_item);--}}
{{--        });--}}


{{--        $('select.parent_id').change(function (e) {--}}
{{--            generateItems($("select.visa_id").val(), this.value, for_item);--}}
{{--        });--}}
{{--    </script>--}}
@endpush
