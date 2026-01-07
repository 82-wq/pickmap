<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('medias.index') }}" method="get">
        <div class="row">
            @if($showUserList)
                <div class="col-md-2">
                    <x-user-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            @if($showVisaList)
                <div class="col-md-2">
                    <x-visa-list class="urlAddParameter" filter="true"/>
                </div>
            @endif
            <div class="{{ !$showUserList ? 'col-md-4' : 'col-md-2' }}">
                <x-category-list table="documents" class="urlAddParameter" filter="true"/>
            </div>
            <div class="{{ !$showUserList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => \App\Constants\MediaConstant::STATUSES,
                    "label" => "Status",
                    "name" => "status",
                    "id" => "status2",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="{{ !$showUserList ? 'col-md-3' : 'col-md-2' }}">
                @component('components.form.select',[
                    "items" => \App\Constants\MediaConstant::STATUSES_SUBMIT,
                    "label" => "Submit status",
                    "name" => "status_submit",
                    "id" => "status_submit",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status_submit',''),
                ])@endcomponent
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('medias','media') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
@endpush