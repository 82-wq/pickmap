<div class="modal fade" id="createBellModal" role="dialog" aria-labelledby="createBellModal"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">

                <span>{{ __("Create new") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="bell-create-modal-body">
                <form action="{{ route('bells.store') }}"
                      data-method="POST"
                      class="formAjax2"
                      method="POST"
                      data-method="POST"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createBellModal"
                      data-table-reload="true">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="filter" type="hidden" value="singleUser">
                    <input name="type" type="hidden" value="normal">
                    <input name="is_read" type="hidden" value="0">
                    @csrf
                    @method('POST')
                    <div class="row">

                        <div class="col-md-12">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">
                                        {{__("Farsi")}}
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">
                                        {{__("English")}}</button>
                                </li>

                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                    @component('components.form.input',[
                                       'name' => 'title',
                                       'label' => 'Notification title',
                                       'required' => 'required',
                                   ])@endcomponent
                                    @component('components.form.textarea',[
                                        'name' => 'text',
                                        'class' => 'text-editor',
                                        'label' => 'Message Content',
                                        'attributes' => 'style=height:300px '
                                    ])@endcomponent
                                </div>
                                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                    @component('components.form.input',[
                                       'name' => 'en_title',
                                       'label' => 'Notification title(english)',
                                       'required' => 'required',
                                       'class' => 'text-left ltr',
                                       'attributes' => 'dir=ltr ',
                                   ])@endcomponent
                                    @component('components.form.textarea',[
                                    'name' => 'en_text',
                                    'class' => 'text-editor',
                                    'label' => 'Message Content(english)',
                                    'attributes' => 'style=height:300px '
                                ])@endcomponent

                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block" onclick="showTabEnInBell()">{{ __("Save and update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        function showTabEnInBell(){
            let title = $("#createBellModal").find('input#title').val();
            let en_title = $("#createBellModal").find('input#en_title').val();
            if(title.length > 0){
                if(en_title.length > 0){
                    return true;
                }else{
                    flash('{{ __("Enter english title") }}','warning');
                    $("#createBellModal button#home-tab").removeClass('active');
                    $("#createBellModal div#home").removeClass('show active');
                    $("#createBellModal button#profile-tab").addClass('active');
                    $("#createBellModal div#profile").addClass('show active');
                }

            }
        }
    </script>
@endpush
