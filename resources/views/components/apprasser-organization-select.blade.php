<div class="form-group">
    <label for="job_code_id">
        {{ __("Appraiser organization") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ (isset($id) ? $id : (isset($name) ? $name : 'appraiser_organization_id')) }}"
            name="{{ isset($name) ?$name: 'appraiser_organization_id' }}" {{ $attributes->merge(['class' => 'select2 form-control']) }} >
        <option value="">{{ __("No one") }}</option>
        @if($list = \App\Models\AppraiserOrganization::query()->select(['id','name','code'])->get())
            @foreach($list as $item)
                <option value="{{ $item->id }}">{{ $item->name }} ({{ $item->code }})</option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>isset($name) ?$name: 'appraiser_organization_id'])
</div>
