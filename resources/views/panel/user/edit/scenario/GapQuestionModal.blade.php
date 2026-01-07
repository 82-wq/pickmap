<div class="modal fade"
     id="GapQuestionModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title text-center d-block w-100">{{__("Add which one")}}</h5>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-6 text-center">
                        <button type="button"
                                id="addWorkExpInScenarioBtn"
                                data-title=""
                                data-from-date=""
                                data-to-date=""
                                class="btn btn-soft-primary waves-effect submit"
                                style="min-width: 180px"
                                onmouseenter="runAnimation('addWorkExpInScenarioBtn','animate__headShake')"
                                onclick="addWorkExpInScenario(this);">
                            {{ __("Add work experience") }}
                        </button>
                    </div>
                    <div class="col-6 text-center">
                        <button type="button"
                                id="addGapInScenarioBtn"
                                data-title=""
                                data-from-date=""
                                data-to-date=""
                                style="min-width: 180px"
                                class="btn btn-soft-primary waves-effect submit"
                                onmouseenter="runAnimation('addGapInScenarioBtn','animate__headShake')"
                                onclick="addGapInScenario(this);">
                            {{ __("Add other") }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

