<div class="modal fade"
     id="settingPermissionModal"
     aria-labelledby="settingPermissionModalTitle"
     role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content" id="settingPermissionModal_body">
            <div class="modal-header">
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#"
                      enctype="multipart/form-data"
                      data-method="POST"
                      method="POST"
                      class="formAjax"
                      data-close-modal-after="true"
                      data-modal-id="settingPermissionModal"
                      data-flash="true"
                      id="settingPermissionModalForm">
                    @csrf
                    <input type="hidden" name="id" id="id">

                    <div class="row">
                        <div class="col-lg-6">
                            @component('components.form.select',[
                                'name' => 'roles',
                                'label' => 'Roles',
                                'required' => 'required',
                                'multiple' => 'true',
                            ])@endcomponent

                            <div class="row" dir="ltr">
                                <label for="permissions" title="" class="text-start mb-2">
                                    {{ __("Permission") }}
                                </label>
                                <div class="col-sm-6">
                                    <p class="text-center">
                                        {{ __("All Items") }}
                                    </p>
                                </div>
                                <div class="col-sm-6">
                                    <p class="text-center">
                                        {{ __("Selected") }}
                                    </p>
                                </div>
                            </div>
                            <div class="form-group">
                                <select id="permissions-select" name="permissions[]" multiple="multiple"
                                        class="multi-select w-50 multi_select_permission">
                                </select>
                                @include('components.form.error', ['name'=>'permissions'])
                            </div>
                        </div>
                        <div class="col-lg-6 d-grid align-items-center align-content-center">
                            <img src="{{ asset('/assets/panel/images/Roles-and-Authorization-1.gif') }}"
                                 class="img-responsive w-100"
                                 alt="">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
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
    <script src="{{asset('assets/panel/libs/jquery-quicksearch/jquery.quicksearch.min.js')}}"></script>
    <script>
        let settingPermissionModalParent = $("#settingPermissionModal");
        $('#settingPermissionModal').on('shown.bs.modal', function (event) {
            let userIdSelected = $(event.relatedTarget).data('user-id');
            let formUrl = "{{ url('/') }}/api/panel/v1/user/" + userIdSelected + "/permissions";
            $(settingPermissionModalParent).find("form#settingPermissionModalForm").attr('action', formUrl);
            $(settingPermissionModalParent).find("form#settingPermissionModalForm input#id").val(userIdSelected);

            ajaxSender(formUrl, 'get', 'get', '', function (res) {
                let data = res.data;
                let roles = data.roles;
                let permissions = data.permissions;

                $(settingPermissionModalParent).find("select#roles").html(generateOptionSelect(roles)).change().select2();

                $(settingPermissionModalParent).find("select.multi_select_permission").empty();
                if (permissions.length > 0) {
                    $.each(permissions, function (key, value) {
                        //append each item to select
                        $(settingPermissionModalParent).find("select.multi_select_permission").append('<option  value="' + value.id + '" ' + (value.selected ? "selected" : "") + '>' + value.name + '</option>');
                    });
                }
                refreshPermissionsMultiSelect()
            })

            function generateOptionSelect(data) {
                let row = '';
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += '<option  value="' + value.id + '" ' + (value.selected ? "selected" : "") + '>' + value.name + '</option>'
                    })
                }
                return row;
            }
        });
        $(".multi_select_permission").multiSelect({
            selectableHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='{{ __("Search") }} ...'>",
            selectionHeader: "<input type='text' class='form-control search-input' autocomplete='off' placeholder='{{ __("Search") }} ... '>",
            afterInit: function (ms) {
                var that = this,
                    $selectableSearch = that.$selectableUl.prev(),
                    $selectionSearch = that.$selectionUl.prev(),
                    selectableSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selectable:not(.ms-selected)',
                    selectionSearchString = '#' + that.$container.attr('id') + ' .ms-elem-selection.ms-selected';

                that.qs1 = $selectableSearch.quicksearch(selectableSearchString)
                    .on('keydown', function (e) {
                        if (e.which === 40) {
                            that.$selectableUl.focus();
                            return false;
                        }
                    });

                that.qs2 = $selectionSearch.quicksearch(selectionSearchString)
                    .on('keydown', function (e) {
                        if (e.which == 40) {
                            that.$selectionUl.focus();
                            return false;
                        }
                    });
            },
            afterSelect: function () {
                this.qs1.cache();
                this.qs2.cache();
            },
            afterDeselect: function () {
                this.qs1.cache();
                this.qs2.cache();
            },
        });

        function refreshPermissionsMultiSelect() {
            $("select.multi_select_permission").multiSelect('refresh');
        }

        function unselectPermissionsMultiSelect() {
            $("select.multi_select_permission").multiSelect('deselect_all');
        }
    </script>
@endpush
