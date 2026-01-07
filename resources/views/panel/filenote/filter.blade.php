<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('filenotes.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-3">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            @if($showVisaList)
                <div class="col-md-3">
                    <x-visa-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="col-md-2">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('installments','installment') }}"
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
            if (visa_id > 0) generateItems(visa_id, 0, 'ExecutiveSteps', parent_id);
            if (visa_id > 0 && parent_id > 0) generateItems(visa_id, parent_id, 'ExecutiveSteps', item_id);
        });
        $('select.visa_id').change(function (e) {
            generateItems(this.value, 0, 'ExecutiveSteps');
        });

        $('select.parent_id').change(function (e) {
            generateItems($("select.visa_id").val(), this.value, 'ExecutiveSteps');
        });
    </script>
@endpush