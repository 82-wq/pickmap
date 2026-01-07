<div class="form-group">
    <label for="{{ $id }}">
        {{ __("Installment Type") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ $id }}" name="category_id" {{ $attributes->merge(['class' => 'select2 form-control category_id ']) }} >
        @if($filter)
            <option value="" {{ request()->get('user_id') == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @foreach($categoryList as $category)
            <option value="{{ $category->id }}" {{ isset($selected) && $selected == $category->id ? 'selected' : '' }}>{{ $category->full_name . (!empty($category->visas[0]) ? (' ('. implode(',', $category->visas()->pluck('name')->toArray()) .') ') : '')  }}</option>
        @endforeach
    </select>
    @include('components.form.error', ['name'=>'category_id'])
</div>
