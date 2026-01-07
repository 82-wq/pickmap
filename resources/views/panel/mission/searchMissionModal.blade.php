<div class="modal fade" id="searchMissionModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl  modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <span>{{ __("Search Mission") }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="missions-search-modal-body">
                <form action="#"
                      class="formAjax"
                      method="POST"
                      data-method="PATCH"
                      data-flash="true"
                      data-close-modal-after="true"
                      data-modal-id="searchMissionModal"
                      data-table-reload="true">
                    @csrf
                    @method('PATCH')
                    <div class="row px-4">
                        <div class="col-md-12" id="search-box">
                            <div class="form-group position-relative">
                                <input type="text"
                                       name="search"
                                       id="search"
                                       class="form-control text-left w-100 py-2 font-18 ltr rounded-3"
                                       dir="ltr"
                                       placeholder="{{ __("Search mission here in English") }}"
                                       autocomplete="on"
                                       required="">
                                <div class="spinner-border text-primary m-2 position-absolute"
                                     id="search-spinner"
                                     style="top: 0;right: 10px;" role="status"></div>
                            </div>
                        </div>
                        <div class="col-sm-12 my-2 shadow-sm rounded " id="search-result" style="max-height: 350px; overflow-y: scroll">
                            <div class="bg-light p-2 mb-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                         <span class="ms-2 d-block text-dark font-17 me-0">
                                         Receive confirmation from the financial department (installment 2- Legal - incidental fee)
                                         </span>
                                        <span class="ms-2 d-block font-13">
                                        دریافت تاییدیه بخش مالی (قسط 2- لگال- هزینه جانبی)
                                        </span>
                                    </div>
                                    <button type="button" class="btn btn-outline-pink btn-sm waves-effect">
                                        {{ __("Edit") }}
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="add-new-item">
                            <div class="col-md-12 mt-2 " id="alert-text">
                                <p class="alert alert-danger p-2 my-2 font-18 ">
                                    <i class="fe-alert-triangle font-18"></i>
                                    {{ __("If the mission you want is not in the list, click on the Create option.") }}
                                </p>
                            </div>
                            <div class="col-md-12 mt-2 text-end" >
                                <button type="button"
                                        data-bs-toggle="modal"
                                        data-bs-target="#formMissionModal"
                                        data-id="0"
                                        data-en-name=""
                                        id="create-new-btn"
                                        class="btn btn-success waves-effect waves-light font-18">
                                    <i class="fe-plus"></i>
                                    {{ __("Create New") }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@push('js')
    <script>
        let parentSearchMissionsModal = $('#missions-search-modal-body');
        let searchSpinnerMissionsModal = $(parentSearchMissionsModal).find('#search-spinner');
        let searchCreateButtonMissionsModal = $(parentSearchMissionsModal).find('#create-new-btn');
        let alertTextMissionsModal = $(parentSearchMissionsModal).find('#alert-text');
        let btn = $(parentSearchMissionsModal).find('#search').val();
        var defaultValueSearchInputMissionModal = '';
        $('#searchMissionModal').on('hidden.bs.modal', function (e) {
            $(parentSearchMissionsModal).find('#search').val('');
        });

        $('#searchMissionModal').on('show.bs.modal', function (event) {
            let id = $(event.relatedTarget).data('id');
            searchSpinnerMissionsModal.show();
            searchCreateButtonMissionsModal.hide();
            alertTextMissionsModal.hide();
            ajaxSender("{{ route('missions.list') }}", 'get', 'get', '', function (response) {
                $(parentSearchMissionsModal).find('div#search-result').html(generateResultMission(response.data));
                searchSpinnerMissionsModal.fadeOut();
            });
        });

        $(parentSearchMissionsModal).find('#search').on('keyup', function (event) {
            defaultValueSearchInputMissionModal = $(this).val();
            getMissionList();
        });


        function getMissionList(){
            let parameter = 'search=' + defaultValueSearchInputMissionModal;
            console.log(defaultValueSearchInputMissionModal);
            searchSpinnerMissionsModal.fadeIn();
            delayToRun(function () {
                ajaxSender("{{ route('missions.list') }}", 'get', 'get', parameter, function (response) {
                    const data = response.data;
                    $(parentSearchMissionsModal).find('div#search-result').html(generateResultMission(data));
                    searchCreateButtonMissionsModal.attr('data-en-name',defaultValueSearchInputMissionModal);
                    searchCreateButtonMissionsModal.html('<i class="fe-plus"></i> {{ __("Create") }} ' + defaultValueSearchInputMissionModal);
                    searchSpinnerMissionsModal.fadeOut();
                    if(defaultValueSearchInputMissionModal === ''){
                        searchCreateButtonMissionsModal.fadeOut()
                        alertTextMissionsModal.fadeOut()
                    }else{
                        searchCreateButtonMissionsModal.fadeIn()
                        alertTextMissionsModal.fadeIn()
                    }
                });
            }, 500)
        }

        function generateResultMission(data) {
            let row = '';
            if (data.length > 0) {
                $.each(data, function (key, value) {
                    row += '<div class="bg-light p-2 mb-2">';
                    row += '<div class="d-flex justify-content-between align-items-center">';
                    row += '<div>';
                    row += '<span class="ms-2 d-block text-dark font-17 me-0">' + value.en_name + '</span>';
                    row += '<span class="ms-2 d-block text-dark font-13 me-0">' + value.name + '</span>';
                    row += '</div>';
                    row += '<button type="button" class="btn btn-outline-pink btn-sm waves-effect" data-id="' + value.id + '" data-bs-toggle="modal" data-bs-target="#formMissionModal">{{ __("edit") }}</button>';
                    row += '</div>';
                    row += '</div>';
                });
            } else {
                row += '<div class="alert alert-warning d-block text-center m-0 px-2 py-4 font-18">{{ __("No results found") }}</div>';
                searchCreateButtonMissionsModal.attr('data-en-name','');
                searchCreateButtonMissionsModal.html('<i class="fe-plus"></i> {{ __("Create new") }}');
            }
            return row;
        }


    </script>

@endpush
