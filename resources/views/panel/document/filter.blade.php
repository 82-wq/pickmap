<div id="actions" class="row filter_box" xmlns="">
    <form action="{{ route('documents.index') }}" method="get">
        <div class="row">
                <div class="col-md-2">
                    <x-visa-list class="urlAddParameter" filter="true"/>
                </div>
            <div class="col-md-3">
                <x-category-list table="documents_visa" class="urlAddParameter" filter="true"/>
            </div>
            <div class="col">
                <label><p></p></label>
                <a href="{{ MakeFilterDeleteUrl('documents','document') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>


@push('js')
@endpush
