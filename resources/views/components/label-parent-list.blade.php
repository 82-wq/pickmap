<div class="form-group">
    <label for="parent_id">
        {{ __("Choose parent") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ (isset($name) ?$name: (isset($id) ?$id: 'parent_id')) }}"
            name="{{ isset($name) ?$name: 'parent_id' }}" {{ $attributes->merge(['class' => 'select2 form-control']) }} >
        <option value="0">{{ __("Leader") }}</option>
        @if($labels = \App\Models\Label::query()->where(['visa_id'=>(request()->get('visa_id',$visaId)),'parent_id'=>0])->select(['id','name','en_name'])->get())
            @foreach($labels as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>isset($name) ?$name: 'parent_id'])
</div>
