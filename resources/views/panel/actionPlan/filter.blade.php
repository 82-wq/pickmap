<div id="actions" class="row p-2  d-xs-none mb-3">
    <form class="filter" action="#" method="get">
        <div class="d-flex  justify-content-between mb-4">
            <div class="col-3">
                <input type="text" class="form-control border-radius-15px SetSearchAndReload"
                       x-model="parameters.search"
                       @change="this.setSearch(parameters.search)"
                       placeholder="{{ __("Search through my works...") }}"
                       name="search" id="search">
            </div>
            <div>
                <button type="button" id="reloadActionPlanBtn" class="btn border-primary btn-soft-primary" @click="fetchData()">
                    <i class="mdi mdi-refresh"></i>
                </button>
                <a href="{{ route('actionplans.index') }}"
                   class="btn border-danger btn-soft-danger" >
                    {{ __("Del filter") }}
                </a>
                <button type="button" class="btn border-primary btn-primary" data-bs-target="#createActionPlaneModal-v2" data-id="0"  data-bs-toggle="modal">
                    {{ __("Apply for a new job") }}
                </button>
            </div>
        </div>
        <div class="row mt-2">

            <div class="col-md-2">
                <x-user-list-by-role-select
                    name="creator_id"
                    id="creator_id"
                    title="Creator"
                    class="urlAddParameterFilterActionPlan creator_id"
                    selected="{{ old('creator_id',request()->get('creator_id','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>

            </div>
            <div class="col-md-2">
                <x-user-list-by-role-select
                    name="assignee_id"
                    id="assignee_id"
                    title="Assignee"
                    class="urlAddParameterFilterActionPlan assignee_id"
                    selected="{{ old('assignee_id',request()->get('assignee_id','')) }}"
                    :role="\App\Constants\RoleConstant::OPERATORS_ROLES"/>
            </div>
            <div class="col-md-2">
                <x-action-plan-client-list class="urlAddParameterFilterActionPlan client_id"  filter="{{ TRUE }}" />
            </div>
            <div class="col-md-2">
                <x-visa-list class="urlAddParameterFilterActionPlan" filter="true"/>
            </div>
            <div class="col-md-1">
                @component('components.form.select',[
                    "items" => \App\Constants\ActionPlanConstant::TYPES,
                    "filter" => true,
                    "label" => "Type",
                    "name" => "type",
                    "class" => "urlAddParameterFilterActionPlan ",
                    "selected" => request()->get('type',''),
                ])@endcomponent
            </div>
            <div class="col-md-1">
                @component('components.form.select',[
                    "items" => \App\Constants\ActionPlanConstant::Prioritis,
                    "filter" => true,
                    "label" => "Priority",
                    "name" => "priority",
                    "class" => "urlAddParameterFilterActionPlan ",
                    "selected" => request()->get('priority',''),
                ])@endcomponent
            </div>
            <div class="col-md-2">
                @component('components.form.select',[
                    "items" => \App\Constants\ActionPlanConstant::StatusKeyValue,
                    "itemsKeyValue" => true,
                    "filter" => true,
                    "translate" => true,
                    "label" => "Status",
                    "name" => "action_status",
                    "class" => "urlAddParameterFilterActionPlan ",
                    "selected" => request()->get('action_status',''),
                ])@endcomponent
            </div>

        </div>
    </form>
</div>
