<div id="actions" class="row filter_box">
    <form action="{{ route('users.index') }}" method="get">
        <div class="row">
            <div class="col-md-4">
                <x-user-list class="urlAddParameterFilterUser" filter="true"/>
            </div>
            {{--            <div class="col-md-2">--}}
            {{--                @component('components.form.select',[--}}
            {{--                    "items" => \App\Constants\UserConstant::GUARDS,--}}
            {{--                    "filter"=>true,--}}
            {{--                    "label" => "Guards",--}}
            {{--                    "name" => "guard",--}}
            {{--                    "class" => "urlAddParameter ",--}}
            {{--                    "selected" => request()->get('guard',''),--}}
            {{--                ])@endcomponent--}}
            {{--            </div>--}}
            <div class="col-md-4">
                @component('components.form.select',[
                    "items" => \App\Constants\UserConstant::WithOut,
                    "filter" => true,
                    "itemsKeyValue" => true,
                    "label" => "Filter with",
                    "name" => "with_out",
                    "id" => "with_out",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('with_out',''),
                ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                    "items" => \App\Constants\RoleConstant::ROLES,
                    "filter"=>true,
                    "label" => "Role",
                    "name" => "role",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('role',''),
                ])@endcomponent
            </div>
            <div class="col-md-2 d-none">
                @component('components.form.select',[
                    "items" => \App\Constants\UserConstant::STATUSES,
                    "filter"=>true,
                    "label" => "Status",
                    "name" => "status",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('status',''),
                ])@endcomponent
            </div>
            <div class="col-sm-2">
                @component('components.form.select',[
                    'items'=> ['married'=>'Married','single'=>'Single','partner'=>'partner'],
                    'itemsKeyValue'=> true,
                    'selected' => request()->get('relation_state',''),
                    'name'=>'relation_state',
                    'label'=> 'Is Married',
                    'required' => 'required',
                    'filter' => true,
                    "class" => "urlAddParameterFilterUser ",
                ])@endcomponent
            </div>
        </div>
        <div class="row">

            <div class="col-md">
                @component('components.form.select',[
                    "items" => [
                        ''=>'all items (without filter)',
                        'InformationPending'=>'Users Identity information pending',
                        'DocumentsPending'=>'Users Identity documents pending'
                    ],
                    "itemsKeyValue" => true,
                    "label" => "Identity information of users",
                    "name" => "user_identity_count",
                    "id" => "user_identity_count",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('user_identity_count',''),
                ])@endcomponent
            </div>
            <div class="col-md">
                @component('components.form.select',[
                    "items" => [
                        ''=>'all items (without filter)',
                        'InformationPending'=>'Educations information pending',
                        'DocumentsPending'=>'Educations documents pending'
                    ],
                    "itemsKeyValue" => true,
                    "label" => "Educations",
                    "name" => "educations_count",
                    "id" => "educations_count",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('educations_count',''),
                ])@endcomponent
            </div>
            <div class="col-md">
                @component('components.form.select',[
                    "items" => [
                        ''=>'all items (without filter)',
                        'InformationPending'=>'Final Work Experiences information pending',
                        'DocumentsPending'=>'Final Work Experiences documents pending'
                    ],
                    "itemsKeyValue" => true,
                    "label" => "Final Work Experiences",
                    "name" => "final_work_experiences_count",
                    "id" => "final_work_experiences_count",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('final_work_experiences_count',''),
                ])@endcomponent
            </div>
            <div class="col-md">
                @component('components.form.select',[
                    "items" => [
                        ''=>'all items (without filter)',
                        'InformationPending'=>'Language Certificates information pending',
                        'DocumentsPending'=>'Language Certificates documents pending'
                    ],
                    "itemsKeyValue" => true,
                    "label" => "Language Certificates",
                    "name" => "language_certificates_count",
                    "id" => "language_certificates_count",
                    "class" => "urlAddParameterFilterUser ",
                    "selected" => request()->get('language_certificates_count',''),
                ])@endcomponent
            </div>
            <div class="col-md-2">
                <label><p></p></label>
                <a href="{{ route('users.index') }}"
                   class="btn btn-outline-danger btn-block  d-block w-100">
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>