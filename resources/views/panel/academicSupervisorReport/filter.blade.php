<div id="actions" class="row filter_box" xmlns="">
    <div class="row">
        <div class="col-sm-2">
            @component("components.form.input",[
                'value' => request()->get('from_date',\Carbon\Carbon::now()->startOfWeek()->format('Y/m/d')),
                'name' => 'from_date',
                'label' => 'From date',
                'class' => 'datepicker urlAddParameterFilterEOIReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=yyyy/mm/dd'
            ])@endcomponent
        </div>

        <div class="col-sm-2 ">
            @component("components.form.input",[
                'value' => request()->get('to_date',\Carbon\Carbon::now()->format('Y/m/d')),
                'name' => 'to_date',
                'label' => 'To date',
                'class' => 'datepicker urlAddParameterFilterEOIReport',
                'autocomplete' => "off",
                'placeholder' => 'Y/m/d',
                'attributes' => 'data-provide=datepicker placeholder=yyyy/mm/dd'
            ])@endcomponent
        </div>
    </div>
</div>
