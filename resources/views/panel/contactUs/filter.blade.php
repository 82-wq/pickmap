<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('contactus.index') }}" method="get">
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
                    "items" => \App\Constants\ContactUsConstant::STATUSES,
                    "label" => "Status",
                    "name" => "status",
                    "id" => "ContactUsFilterStatus",
                    'filter' => true,
                    "class" => "urlAddParameter ",
                    "selected" => request()->get('status',''),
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