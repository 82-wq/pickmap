<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('calls.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-4">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            @if($showVisaList)
                <div class="col-md-4">
                    <x-visa-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="{{ !$showUserList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => ['0'=> __('No call yet'),'1'=>__('Called')],
                    "label" => "Status",
                    "name" => "is_call",
                    "itemsKeyValue" => true,
                    "id" => "is_call",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('is_call',''),
                ])@endcomponent
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('calls','call') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
@endpush