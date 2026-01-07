<div class="form-group">
    <label for="{{ isset($id) }}">
        {{ __("Survey") }}
        <span class="text-danger">*</span>
    </label>
    <select id="{{ isset($id) ? $id : (isset($name) ? $name : 'survey_id') }}"
            name="{{ isset($name) ? $name : 'survey_id' }}"
        {{ $attributes->merge(['class' => 'select2 form-control survey_id ']) }} >

        @if(isset($placeholder))
            <option disabled>{{ __($placeholder) }}</option>
        @endif
        @if(isset($filter) && $filter)
            <option value="" {{ request()->get('survey_id') == '' ? 'selected' : '' }}>{{ __("All Items") }}</option>
        @endif
        @if(isset($ListSurvey) && !empty($ListSurvey))
            @foreach($ListSurvey as $survey)
                <option value="{{ $survey->id }}" {{ isset($selected) && $selected == $survey->id ? 'selected' : '' }}>
                    @if($survey->is_active == 0)
                        ❌
                    @endif
                    @if($survey->is_active == 1)
                            ✔️
                    @endif
                    -
                    {{ __($survey->title) }}
                    @if($survey->deleted_at)
                        (حذف شده)
                    @endif
                </option>
            @endforeach
        @endif
    </select>
    @include('components.form.error', ['name'=>'survey_id'])
</div>
