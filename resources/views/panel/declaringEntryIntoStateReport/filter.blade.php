<div id="actions" class="row p-2  d-xs-none mb-3">
    <form class="filter" action="#" method="get">
        <div class="d-flex  justify-content-between mb-4">
            <div class="col-3">
                <x-user-list class="urlAddParameterFilter" filter="true"/>
            </div>
            <div>
                <button type="button" id="reloadActionPlanBtn" class="btn border-primary btn-soft-primary" @click="fetchData()">
                    <i class="mdi mdi-refresh"></i>
                </button>
                <a href="{{ route('declaring-entry-into-state-report.index') }}"
                   class="btn border-danger btn-soft-danger" >
                    {{ __("Del filter") }}
                </a>
            </div>
        </div>
    </form>
</div>
