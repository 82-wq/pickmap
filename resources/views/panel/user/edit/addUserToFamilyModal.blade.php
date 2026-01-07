<div class="modal fade"
     id="addUserToFamilyModal"
     tabindex="-1"
     aria-hidden="true"
     style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-3 overflow-hidden">
            <div class="modal-body p-0">
                <form action=""
                      method="post"
                      id="addUserToFamilyModalForm"
                      class="formAjax"
                      data-reload-function="true"
                      data-function-name="getSidebarUser"
                      data-function-run-delay="300"
                      data-close-modal-after="true"
                      data-modal-id="addUserToFamilyModal">

                    <input type="hidden" value="" name="type" id="type">
                    <div class="form-group  ">
                        <div class="input-group border-top border-bottom border-2 border-light bg-light">
                            <input type="text"
                                   onkeyup="setTimeout(searchInUsers(this), 1000)"
                                   id="keyword"
                                   class="form-control border-0 js-filter-input-form bg-light py-2 font-16"
                                   placeholder="جستجو با نام یا کد ملی ...">
                            <button class="btn input-group-text" type="submit">
                                <i class="fe-search"></i>
                            </button>
                        </div>

                        <div class="my-add-user-list p-3 pb-1 list-user">

                        </div>
                    </div>


                    <div class="border-top border-2 border-light p-3">
                        <div class="d-flex align-items-center justify-content-between fw-bold">
                            <a href="javascript:void(0);"
                               onclick="$('#createUserModal').modal('show')">
                                {{ __("Create new user") }}
                            </a>
                            <button type="submit"
                                    class="btn btn-primary waves-effect waves-light"
                                    href="javascript:void(0);">{{ __("Add") }}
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
        let PleaseSearch = '<p class="alert alert-light p-2 text-center d-block">{{ __("Please search") }}</p>';
        let addUserToFamilyModal = $('#addUserToFamilyModal');
        let AddUserToFamilyFormUrl;
        let AddUserToFamilyFormMethod = "post";
        let AddUserToFamilyModalForm = $(addUserToFamilyModal).find('#addUserToFamilyModalForm');

        let AddUserToFamilyModalType;
        let AddUserToFamilyModalMainUserId;

        $(addUserToFamilyModal).on('show.bs.modal', function (event) {


            AddUserToFamilyModalType = $(event.relatedTarget).data('type');
            AddUserToFamilyModalMainUserId = $(event.relatedTarget).data('main-user-id');
            //form action & method
            AddUserToFamilyFormUrl = '{{ url('/') }}/api/panel/v1/user/' + AddUserToFamilyModalMainUserId + '/family';
            $(AddUserToFamilyModalForm).attr('action', AddUserToFamilyFormUrl);
            $(AddUserToFamilyModalForm).attr('method', AddUserToFamilyFormMethod);
            $(AddUserToFamilyModalForm).find("input#keyword").val();
            $(AddUserToFamilyModalForm).find("input#type").val(AddUserToFamilyModalType);
            addUserToFamilyModal.find('.list-user').html(PleaseSearch);

        });

        function searchInUsers(object = null) {
            //generate data
            let keyword = object ? $(object).val() : '';
            addUserToFamilyModal.find('.list-user').html(loadingHtml());
            let urlGetUserList = '{{ url('/api/panel/v1/user') }}?type=' + AddUserToFamilyModalType + '&main_user_id=' + AddUserToFamilyModalMainUserId + '&keyword=' + keyword;
            ajaxSender(urlGetUserList, 'get', 'get', '', function (res) {
                let data = res.data;
                addUserToFamilyModal.find('.list-user').html(UserList(data));
            });

            function UserList(data) {
                let row = '';
                // console.log(data.length)
                if (data.length > 0) {
                    $.each(data, function (key, value) {
                        row += generateUserList(value);
                    })
                } else {
                    row += emptyList("{{ __("Empty") }}");
                }
                return row;

                function generateUserList(data) {
                    let row = `
                    <a href="javascript:void(0)" class="form-check d-block mb-2 text-secondary form-check-primary align-items-center ">
                        <input class="form-check-input"  name="related_user_id" type="radio" value="${data.id}" id="userItem-${data.id}" ${data.disabled ? " disabled " : ""} />
                            <label class="d-flex justify-content-start align-items-center form-check-label" for="userItem-${data.id}">
                                <div class="d-inline-block me-1" style="width: 32px;height: 32px">
                                    <img class="rounded-3" src="${data.avatar_url}" width="32px" height="32px" alt="">
                                </div>
                                <div>
                                    <span>${data?.full_name}</span>
                                    <span class="d-block" style="font-size:12px;">${data?.national_code}</span>
                                </div>
                            </label>
                        </a>
                    `;

                    return row;
                }
            }
        }
    </script>
@endpush
