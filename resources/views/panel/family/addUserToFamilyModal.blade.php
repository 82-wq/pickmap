<div class="modal fade"
     id="addUserToFamilyModal"
     tabindex="-1"
     aria-hidden="true"
     style="display: none;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-3 overflow-hidden">
            <div class="modal-body p-0">
                <div class="form-floating">
                    <select class="form-select bg-light border-0 rounded-0 pt-3"
                            id="floatingSelect"
                            aria-label="افزودن بعنوان">
                        <option selected=""
                                disabled="">انتخاب کنید
                        </option>
                        <option value="add-partner">{{ __("Spouse") }}</option>
                        <option value="add-child">{{ __("children") }}</option>
                        <option value="add-family">{{ __("Family") }}</option>
                    </select>
                    <label class="fw-normal"
                           for="floatingSelect">افزودن
                        بعنوان</label>
                </div>

                <div class="form-group">
                    <div class="input-group border-top border-bottom border-2 border-light">
                        <input type="search"
                               class="form-control border-0 js-filter-input-form"
                               placeholder="جستجو با نام یا کد ملی ...">
                        <button class="btn input-group-text"
                                type="submit">
                            <i class="fe-search"></i>
                        </button>
                    </div>

                    <div class="my-add-user-list p-3 pb-1 list-user js-box-content" >

                    </div>
                </div>


                <div class="border-top border-2 border-light p-3">
                    <div class="d-flex align-items-center justify-content-between fw-bold">
                        <a href="javascript:void(0);"
                           data-bs-target="#createUserModal"
                           data-bs-toggle="modal"
                           data-bs-dismiss="modal">
                            {{ __("Create new user") }}
                        </a>
                        <a class="btn btn-primary waves-effect waves-light"
                           href="javascript:void(0);">{{ __("Add") }}
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>



@push('js')
    <script>
        let addUserToFamilyModal = $('#addUserToFamilyModal');
        $('#addUserToFamilyModal').on('show.bs.modal', function (event) {
            addUserToFamilyModal.find('.list-user').html(loadingHtml());
            let urlGetUserList = '/users/list';
            ajaxSender(urlGetUserList, 'get', 'get', '', function (res) {
                let data = res.data;
                addUserToFamilyModal.find('.list-user').html(UserList(data));

            });

            function UserList(data){
                console.log(data)
                let row = '';
                if(data.length > 0){
                    $.each(data, function (key, value){
                        row += generateUserList(value);
                    })
                }else{
                    row += '<div>{{ __("Empty List") }}</div>';
                }
                return row;

                function generateUserList(data){
                    let row = '';
                    row += '<a class="form-check d-block mb-2 text-secondary form-check-primary align-items-center js-box-content-item" data-search="'+data.national_code +' '+ data.full_name +'">';
                    row += '<input class="form-check-input" type="checkbox" value="'+data.id+'" id="userItem-'+data.id+'">';
                    row += '<label class="form-check-label" for="userItem-'+data.id+'">';
                    row += '<div class="d-inline-block me-1" style="width: 32px;height: 32px"><img class="rounded-3" src="'+data.avatar_url+'" width="32px" height="32px" alt=""></div>';
                    row += '<span>'+data.full_name+'</span>';
                    row += '</label>';
                    row += '</a>';
                    return row;
                }
            }
        });
    </script>
@endpush
