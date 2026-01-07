<div id="actions" class="row p-2  d-xs-none">
    <form class="filter" action="#" method="get">
        <div class="d-flex  justify-content-between mb-4">
            <div class="col-3">
                <input type="text" class="form-control border-radius-15px SetSearchAndReload" oninput="delayToRun(function(){SetSearchAndReload()},500);"
                       placeholder="{{ __("Search through user alert...") }}"
                       name="search" id="search">
            </div>
            <div>
                <button type="button" class="btn border-primary btn-primary" data-bs-target="#createUserAlertModal" data-id="0"  data-bs-toggle="modal">
                    {{ __("Create new") }}
                </button>
            </div>
        </div>
    </form>
</div>
