<div class="form-group">
    <label for="parent_id">
        {{ __("Choose parent") }}
        <span class="text-danger">*</span>
    </label>
    <select id="parent_id" name="parent_id" {{ $attributes->merge(['class' => 'select2 form-control']) }} >
        <option value="0">{{ __("Leader") }}</option>
        @foreach($parentList as $item)
            <option value="{{ $item->id }}" >{{ $item->name }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'parent_id'])
</div>