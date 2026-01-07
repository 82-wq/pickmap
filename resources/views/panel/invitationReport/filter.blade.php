<div id="actions" class="row filter_box" xmlns="">
    <form action="#" method="get">
        <div class="row">

            <div class="col-sm-2">
                <x-user-list class="urlAddParameterFilterInvitationReport" filter="true"/>
            </div>


            <div class="col-sm-2">
                <x-a-u-dstates name="state_id" id="stateFilter" label="State"  class="urlAddParameterFilterInvitationReport " :filter="true"/>
            </div>


            <div class="col-sm-2">
                @component('components.form.select',[
                    "filter" => true,
                    "class" => "urlAddParameterFilterInvitationReport",
                    "id" => "subclass",
                    "label" => "Subclass",
                    "items" => \App\Constants\InvitationsConstant::SubclassKeyValue,
                    "name" => "subclass",
                    "selected" => request()->get('subclass','')
                ])@endcomponent
            </div>
            <div class="col-sm-2">
                @component('components.form.select',[
                        'items'=> [
                            'date_of_Registration_eoi' => __("Date of registration eoi"),
                            'first_invitation_date' => __("First invitation date"),
                            'first_invitation_deadline' => __("First invitation deadline"),
                            'state_application_registration_date' => __("State application registration date"),
                            'appraiser_organization_comment_date' => __("Comment of the evaluator organization"),
                            'final_invitation_result' => __("Final invitation result"),
                            'receiving_final_invitation_date' => __("Receiving final invitation date"),
                            'lodge_date' => __("Lodge date"),
                            'visa_result_date' => __("Visa result date"),
                            ],
                        'itemsKeyValue' => true,
                        'name' => 'date_type',
                        "id" => "date_type",
                        "class" => "urlAddParameterFilterInvitationReport",
                        'pleasechoose' => 'Please Choose',
                        'label' => 'فیلتر بر اساس',
                        'selected' => request()->get('date_type','')
                    ])@endcomponent
            </div>

            <div class="col-sm-2 col-lg">
                @component("components.form.input",[
                    'value' => isset(request()->from_date) ? date("Y/m/d", strtotime(request()->from_date)) : NULL,
                    'name' => 'from_date',
                    'label' => 'From date',
                    'class' => 'datepicker urlAddParameterFilterInvitationReport',
                    'autocomplete' => "off",
                    'placeholder' => 'Y/m/d',
                    'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                ])@endcomponent
            </div>

            <div class="col-sm-2  col-lg">
                @component("components.form.input",[
                    'value' => isset(request()->to_date) ? date("Y/m/d", strtotime(request()->to_date)) : NULL,
                    'name' => 'to_date',
                    'label' => 'To date',
                    'class' => 'datepicker urlAddParameterFilterInvitationReport',
                    'autocomplete' => "off",
                    'placeholder' => 'Y/m/d',
                    'attributes' => 'data-provide=datepicker placeholder=00/00/0000'
                ])@endcomponent
            </div>
        </div>
    </form>
</div>

