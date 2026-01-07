<div class="modal fade" id="createMotivationalModal" role="dialog" aria-labelledby="createMotivationalModal" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">

            <div class="modal-header">
                {{ __("Create New") }}
            </div>
            <div class="modal-body">
                <form action="{{ route('motivational.store') }}"
                      class="formAjax"
                      data-method="POST"
                      method="POST"
                      data-log="false"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createMotivationalModal"
                      data-table-reload="true">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            @component('components.form.textarea',[
                                   'name' => 'sentence',
                                   'label' => 'Sentence',
                                   'placeholder' => __("Enter motivational sentence"),
                                   'attributes' => 'rows=8 '
                               ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.textarea',[
                               'name' => 'en_sentence',
                               'label' => 'Sentence (english)',
                               'placeholder' => __("Enter motivational sentence (english)"),
                               'attributes' => 'rows=8 '
                           ])@endcomponent
                        </div>
                    </div>

                        <div class="col-md-12">
                            <button class="btn btn-success btn-block" type="submit">

                                {{__("Save And Update")}}
                            </button>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>
