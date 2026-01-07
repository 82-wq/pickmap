<div class="form-group">
    <label for="title">
        {{ __("Title") }}
        <span class="text-danger">*</span>
    </label>
    <select id="title" name="title" {{ $attributes->merge(['class' => 'select2 form-control  ']) }}>
        @foreach($titleList as $title)
            <option value="{{ $title }}" {{ isset($selected) && $selected == $title ? 'selected' : '' }}>{{ __($title) }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'title'])
</div>
