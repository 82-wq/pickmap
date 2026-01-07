<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('critics-and-suggestions.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-4">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="{{ !$showUserList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => ['0'=> __('Not Checked'),'1'=>__('Checked')],
                    "label" => "Status",
                    "name" => "status",
                    "itemsKeyValue" => true,
                    "id" => "status",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('critics-and-suggestions','criticsAndSuggestions') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>

