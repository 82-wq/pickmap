<script type="text/template" id="validate-done">
    <div class="row border-top border-light py-3">
        <div class="col-12">
            <p class="text-success font-18">
                <i class="fe-layers"></i>
                {{ __("Validate") }}
            </p>
        </div>
    </div>
</script>

<script type="text/template" id="validate-checkbox">
    <div class="row border-top border-light py-3">
        <div class="col-12">
            <p class="text-success font-18">
                <i class="fe-layers"></i>
                {{ __("Validate") }}
            </p>
        </div>
    </div>
</script>

<script type="text/template" id="validate-date">
    <div class="row border-top border-light py-3">
        <div class="col-12">
            <p class="text-success font-18">
                <i class="fe-layers"></i>
                {{ __("Validate") }}
            </p>
        </div>
    </div>
</script>


<script type="text/template" id="validate-input">
    <div class="row border-top border-light py-3">
        <div class="col-12">
            <p class="text-success font-18">
                <i class="fe-layers"></i>
                {{ __("Validate") }}
            </p>
        </div>
        <div class="col-sm-12">
            @component('components.form.custom_select',[
                'items' => \App\Constants\FormConstant::FORMAT_FIELD_INPUT,
                'placeholder' => 'Please choose',
                'id' => 'FormModalInputFormat',
                'attributes'=>'onchange=formatSelected(this); ',
                'name' => 'input_type',
                'label' => 'The type of keyboard opened in the application',
                'required' => 'required',
            ])@endcomponent
        </div>
        <div class="col-sm-6">
            @component('components.form.input',[
                'name' => 'min_length',
                'label' => 'Min length char',
                'type' => 'number',
                'class' => 'inputNumberEn ',
                'value' => 0,
                'attributes' => 'minlength=0 maxlength=191',
                'required' => 'required',
            ])@endcomponent
        </div>
        <div class="col-sm-6">
            @component('components.form.input',[
                'name' => 'max_length',
                'label' => 'Max length char',
                'type' => 'number',
                'class' => 'inputNumberEn ',
                'value' => 191,
                'attributes' => 'minlength=0 maxlength=191',
                'required' => 'required',
            ])@endcomponent
        </div>

    </div>
</script>

<script type="text/template" id="validate-textarea">
    <div class="row border-top border-light py-3">
        <div class="col-12">
            <p class="text-success font-18">
                <i class="fe-layers"></i>
                {{ __("Validate") }}
            </p>
        </div>
        <div class="col-sm-6">
            @component('components.form.input',[
                'name' => 'min_length',
                'label' => 'Min length char',
                'type' => 'number',
                'class' => 'inputNumberEn ',
                'value' => 0,
                'attributes' => 'minlength=0 maxlength=2000 min=0 max=2000',
                'required' => 'required',
            ])@endcomponent
        </div>
        <div class="col-sm-6">
            @component('components.form.input',[
                'name' => 'max_length',
                'label' => 'Max length char',
                'type' => 'number',
                'class' => 'inputNumberEn ',
                'value' => 2000,
                'attributes' => 'minlength=0 maxlength=2000 min=0 max=2000',
                'required' => 'required',
            ])@endcomponent
        </div>

    </div>
</script>

<script type="text/template" id="validate-file">
    <div class="row border-top border-light py-3">
        <div class="col-12">
            <p class="text-success font-18">
                <i class="fe-layers"></i>
                {{ __("Validate") }}
            </p>
        </div>
        <div class="col-sm-12">
            @component('components.form.select',[
                'items' => \App\Constants\FormConstant::FILE_TYPES,
                'placeholder' => 'Please choose',
                'id' => 'createFormModalFileType',
                'attributes'=>'onchange=fileTypeSelected(this); ',
                'name' => 'file_type',
                'label' => 'File type',
                'required' => 'required',
            ])@endcomponent
        </div>
        <div class="col-sm-6">
            @component('components.form.select',[
                'id' => 'createFormModalFileFormat',
                'attributes'=>'onchange=fileFormatSelected(this); ',
                'multiple' => true,
                'required' => 'required',
                'name' => 'format',
                'label' => 'Format',
            ])@endcomponent
        </div>
        <div class="col-sm-6">
            <input type="hidden" name="size_label" value="bytes" id="size_label">
            @component('components.form.input',[
                'name' => 'max_size',
                'label' => 'Max size',
                'type' => 'text',
                'attributes'=>'dir=ltr onkeyup=generateByte(this); ',
                'value' => 5000000,
                'class' => 'text-left ltr',
                'inputGroup' => true,
                'inputPrepend' => true,
                'inputPrependId' => 'inputPrependIdMaxSize',
                'inputPrependText' => '5 MB',
                'required' => 'required',
            ])@endcomponent
        </div>

    </div>
</script>


<script type="text/template" id="validate-multiselect">
    <div class="row border-top border-light py-3">
        <div class="col-12 mb-2">
            <p class="text-success font-18">
                <i class="fe-check-circle"></i>
                {{ __("Options") }}
            </p>
        </div>
        <div class="col-md-12">
            <div class="form-group multiple-form-group" id="options" data-max="100">
                <div class="form-group input-group">
                    <input type="hidden" name="options[0][key]" class="key0" value="0">
                    <input type="text" name="options[0][fa_name]" class="form-control w-20 text-right rtl fa_name0"
                           dir="rtl" placeholder="{{ __("Title") }}">
                    <input type="text" name="options[0][en_name]" class="form-control w-20 text-left ltr en_name0"
                           dir="ltr" placeholder="{{ __("English title") }}">
                    <span class="input-group-btn"><button type="button" class="btn btn-info btn-add">+</button></span>
                </div>
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="validate-radio">
    <div class="row border-top border-light py-3">
        <div class="col-12 mb-2">
            <p class="text-success font-18">
                <i class="fe-check-circle"></i>
                {{ __("Options") }}
            </p>
        </div>
        <div class="col-md-12">
            <div class="form-group multiple-form-group" id="options" data-max="100">
                <div class="form-group input-group">
                    <input type="hidden" name="options[0][key]" class="key0" value="0">
                    <input type="text" name="options[0][fa_name]" class="form-control w-20 text-right rtl fa_name0"
                           dir="rtl" placeholder="{{ __("Title") }}">
                    <input type="text" name="options[0][en_name]" class="form-control w-20  text-left ltr en_name0"
                           dir="ltr" placeholder="{{ __("English title") }}">
                    <span class="input-group-btn"><button type="button" class="btn btn-info btn-add">+</button></span>
                </div>
            </div>
        </div>
    </div>
</script>

<script type="text/template" id="validate-html">
    <div class="row border-top border-light py-3">
        <ul class="nav nav-tabs nav-bordered nav-justified">
            <li class="nav-item">
                <a href="#content-text" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                    {{ __("Content") }}
                </a>
            </li>
            <li class="nav-item">
                <a href="#en_content-text" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                    {{ __("Content (English)") }}
                </a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane active" id="content-text">
                @component('components.form.textarea',[
                   'name' => 'content',
                   'class' => 'text-editor-modal ',
                ])@endcomponent
            </div>
            <div class="tab-pane" id="en_content-text">
                @component('components.form.textarea',[
                    'name' => 'en_content',
                    'class' => 'text-editor-modal ',
                ])@endcomponent
            </div>
        </div>
    </div>
</script>
