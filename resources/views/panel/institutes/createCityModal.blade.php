<div class="modal fade" id="createCityModal" role="dialog"  aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                {{ __("Create New") }}
            </div>
            <div class="modal-body" id="createCityModal-parent">
                <form action="{{ route('cities.store') }}"
                      class="formAjax"
                      data-method="POST"
                      method="POST"
                      data-log="false"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="createCityModal"
                      data-table-reload="true">
                    @csrf
                    <div class="row">
                        <div class="col-sm-6">
                            @component('components.form.select',[
                                'label' => 'Choose country',
                                'name' => 'country_id',
                                'class' => 'country_id_modal',
                                'attributes' => 'onchange=getStateListModal(this)',
                                'required' => 'required',
                            ])@endcomponent
                        </div>
                        <div class="col-sm-6">
                            @component('components.form.select',[
                                'label' => 'Choose state',
                                'name' => 'state_id',
                                'class' => 'state_id_modal',
                                'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.input',[
                                 'name' => 'name',
                                 'label' => 'Name',
                                 'required' => 'required'
                            ])@endcomponent
                        </div>
                        <div class="col-sm-12">
                            @component('components.form.textarea',[
                                'name' => 'description',
                                'label'=>'Description',
                                'attributes'=> 'rows=5 ',
                                'class' => 'edit-text '
                            ])@endcomponent
                        </div>
                        <div class="col-md-12">
                            <button class="btn btn-success btn-block" type="submit">
                                {{__("Save And Update")}}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        const createCityModalParent = $("#createCityModal-parent");
        $("#createCityModal").on('show.bs.modal', function (event) {
            console.log(111)
            getCountryListModal();
        })

        function getCountryListModal(selected){
            ajaxSender('/api/panel/v1/country', 'get', 'GET', '', function (response) {
                let row = '<option hidden> choose item</option>';
                $.each(response.data, function (key,value){
                    row += '<option value="'+value.id+'" '+ (value.id == selected ? 'selected' : '') +'>'+value.full_name+'</option>';
                })
                createCityModalParent.find(".country_id_modal").html(row);
            });
        }

        function getStateListModal(object){
            let selected = $(object).val();
            $.ajax({
                method: "get",
                url: '/api/v3/country/'+selected+'/state',
                data: '',
                dataType: "json",
                success: function (response, status, xhr) {
                    let row = '<option hidden> choose item</option>';
                    $.each(response.data, function (key,value){
                        row += '<option value="'+value.id+'">'+value.full_name+'</option>';
                    })
                    createCityModalParent.find(".state_id_modal").html(row);
                },
            });
        }
    </script>
@endpush
