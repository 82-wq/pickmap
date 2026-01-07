{{--<div class="modal fade" id="createGroupModal" role="dialog" aria-hidden="true">--}}
{{--    <div class="modal-dialog modal-dialog-centered" role="document">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header">--}}
{{--                <span>{{ __("Create new") }}</span>--}}
{{--                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--            </div>--}}
{{--            <div class="modal-body" id="group-create-modal-body">--}}
{{--                <form action="{{ route('groups.store') }}"--}}
{{--                      data-method="POST"--}}
{{--                      class="formAjax"--}}
{{--                      method="POST"--}}
{{--                      data-method="POST"--}}
{{--                      data-flash="true"--}}
{{--                      data-close-modal-after="true"--}}
{{--                      data-modal-id="createGroupModal"--}}
{{--                      data-table-reload="true">--}}
{{--                    @csrf--}}
{{--                    @method('POST')--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.input',[--}}
{{--                                'name' => 'name',--}}
{{--                                'label' => 'Name',--}}
{{--                                'required' => 'required',--}}
{{--                            ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            @component('components.form.input',[--}}
{{--                              'name' => 'en_name',--}}
{{--                              'label' => 'English name',--}}
{{--                               'required' => 'required',--}}
{{--                          ])@endcomponent--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            <x-visa-list multiple="{{ TRUE }}" id="visa_id_add_group" isArraySelect="{{ TRUE }}"/>--}}
{{--                        </div>--}}
{{--                        <div class="col-md-12">--}}
{{--                            <button class="btn btn-success btn-block">{{ __("Save and update") }}</button>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </form>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}