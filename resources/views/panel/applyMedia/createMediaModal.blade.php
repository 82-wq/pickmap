<div class="modal fade" id="createMediaModal" tabindex="-1" role="dialog" aria-labelledby="createMediaModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" style="max-width: 1800px;">
        <div class="modal-content rounded-3">

            <div class="modal-header p-3">
                <h4 class="modal-title" id="createMediaModalLabel">{{ __("Add documents to the file") }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __("Close") }}"></button>
            </div>

            <div class="modal-body p-3">
                <div class="row">
                    <div class="col-12 col-md-6">

                        <h4 class="fw-normal">{{ __("Choose user") }}</h4>
                        <h6 class="text-muted fw-normal mb-3">{{ __("Users from whom you want to receive certificates") }}</h6>
                        <div class="row gx-2 userList"></div>

                        <hr class="bg-light mb-4">

                        <h4 class="fw-normal mb-3">{{__("Choose from a variety of documents")}}</h4>
                        <div class="d-flex align-items-center gap-2 border rounded-3 p-2 ps-3">
                            <input type="search" oninput="DocumentList(this)" class="form-control border-0 rounded-0 p-0 category_search" autocomplete="off" placeholder="{{ __("Search among documents...") }}">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light d-flex align-items-center gap-1 dropdown-toggle dropdown-menu-category-title"
                                        type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                    <span>{{ __("All items") }}</span>
                                    <i class="fe-chevron-down"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-category dropdown-menu-end"></div>
                            </div>
                        </div>

                        <div class="p-2 pt-1 mt-2 documentList" style="max-height: 200px; overflow-y: auto;"></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="bg-light rounded-3 p-3 h-100">
                            <h5 class="text-muted fw-normal">{{ __("Documents attached to the file") }}</h5>
                            <hr>
                            <div class="h-100 overflow-auto result-media-modal">

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer p-3 shadow">
                <button type="button"
                        onclick="SendMediasOfUsers()"
                        class="btn btn-primary waves-effect waves-light ms-1">
                    {{   __('Save and add documents')  }}
                </button>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        let createMediaModalParent = $('#createMediaModal');
        let resultMediaModal = createMediaModalParent.find('.result-media-modal');
        let createMediaModalListOfUser = [];
        let createMediaModalFinalResult = [];
        $('#createMediaModal').on('show.bs.modal', function (event) {
            createMediaModalParent.find('.result-media-modal').html('')
            createMediaModalListOfUser = [];
            createMediaModalParent.find('.userItem').removeClass('active2 bg-soft-primary text-primary border-primary')

            UserList();
            DocumentList()
            DocumentCategoryList()

        });


        //DocumentCategoryList
        function DocumentCategoryList() {
            let urlParams = new URLSearchParams(window.location.search);
            let visa_id = urlParams.has('visa_id') ? urlParams.get('visa_id') : null;
            let DocumentCategoryListUrl = '/api/panel/v1/categories?category=visa&visa_id=' + visa_id;
            ajaxSender(DocumentCategoryListUrl, 'get', 'get', '', function (res) {
                //document list
                createMediaModalParent.find('.dropdown-menu-category').html(generateDocumentCategoryList(res.data))
            });

            function generateDocumentCategoryList(list) {
                if (list.length == 0) return null;
                let row = '<a class="dropdown-item active" data-category-title="{{ __("All items") }}" data-category-id="" onclick="DocumentList(this)" href="javascript:void(0)">{{ __("All items") }}</a>';
                $.each(list, function (key, value) {
                    row += '<a class="dropdown-item" data-category-title="' + value.name + '" data-category-id="' + value.id + '" onclick="DocumentList(this)" href="javascript:void(0)">' + value.name + '</a>';
                });
                return row;
            }
        }

        //DocumentList
        function DocumentList(object = null) {
            let category_id = '';
            let category_name = createMediaModalParent.find('.category_search').val() ?? '';
            let category_title = '';
            console.log(object)
            if (object) {
                category_id = $(object).attr('data-category-id') ?? '';
                // category_name = $(object).attr('data-category-name') ?? '';
                category_title = $(object).attr('data-category-title') ?? '';
                if ($(object).hasClass('dropdown-item')) {
                    $(object).closest('.dropdown-menu-category').find('.dropdown-item').removeClass('active');
                    $(object).addClass('active');
                    createMediaModalParent.find('.dropdown-menu-category-title span').html(category_title);
                }

            }


            let urlParams = new URLSearchParams(window.location.search);
            let visa_id = urlParams.has('visa_id') ? urlParams.get('visa_id') : null;
            let UserListUrl = '/api/panel/v1/documents?category=visa&visa_id=' + visa_id + (category_id ? ('&category_id=' + category_id) : '') + (category_name ? ('&category_name=' + category_name) : '');
            ajaxSender(UserListUrl, 'get', 'get', '', function (res) {
                //document list
                createMediaModalParent.find('.documentList').html(generateDocumentList(res.data))
            });

            function generateDocumentList(list) {
                if (list.length == 0) return emptyList('{{ __('Empty') }}');
                let row = '';
                $.each(list, function (key, value) {
                    row += '<div class="d-flex align-items-center justify-content-between border-bottom border-light py-2">';
                    row += '<span class="fw-bold">' + value.name + '</span>';
                    row += '<button type="button"  data-media-name="' + value.name + '" data-media-id="' + value.id + '" onclick="AddMediaToUserList(this)" class="btn btn-sm btn-soft-primary waves-effect waves-light ms-1">';
                    row += '<i class="fe-plus"></i>';
                    row += '{{ __('Add')}}';
                    row += '</button>';
                    row += '</div>';
                });
                return row;
            }
        }


        function UserList() {
            //get user list
            let urlParams = new URLSearchParams(window.location.search);
            let apply_id = urlParams.has('apply_id') ? urlParams.get('apply_id') : null;
            let UserListUrl = '/api/panel/v1/apply/' + apply_id + '/family';
            createMediaModalParent.find('.userList').html(loadingHtml());

            ajaxSender(UserListUrl, 'get', 'get', '', function (res) {
                //user list
                createMediaModalParent.find('.userList').html(generateUsersList(res.data));

            });

            function generateUsersList(list) {
                if (list.filter((i) => i.is_in_apply == true).length == 0) return emptyList('{{ __('Empty') }}');
                let row = '';
                $.each(list.filter((i) => i.is_in_apply == true), function (key, value) {
                    row += '<div class="col-6 mb-2 ">';
                    row += '<a href="javascript:void(0);" data-user-id="' + value.id + '" data-full-name="' + value.full_name + '" data-avatar-url="' + value.avatar_url + '" onclick="addThisUserToArray(this);"  class="userItem d-block  border   rounded-3 shadow-hover cursor-pointer px-2 py-1">';
                    row += '<span class="d-block font-16 m-1 mb-0">' + value.full_name + '</span>';
                    row += '<span class="d-block font-12 text-muted m-1 mt-0">{{ __("The main person in the case") }}</span>';
                    row += '</a>';
                    row += '</div>';
                });
                return row;
            }
        }

        function addThisUserToArray(object) {
            // createMediaModalListOfUser
            if ($(object).hasClass('active2')) {
                $(object).removeClass('active2 bg-soft-primary text-primary border-primary');
            } else {
                $(object).addClass('active2 bg-soft-primary text-primary border-primary')
            }
            let userID = $(object).attr('data-user-id');
            let fullName = $(object).attr('data-full-name');
            let avatarUrl = $(object).attr('data-avatar-url');
            let ob = {user_id: userID, full_name: fullName, avatar_url: avatarUrl};

            if (createMediaModalListOfUser.length > 0) {
                $.each(createMediaModalListOfUser, function (key, value) {
                    if (value.user_id == userID) {
                        createMediaModalListOfUser.splice(key);
                    } else {
                        createMediaModalListOfUser.push(ob);
                    }
                })
            } else {
                createMediaModalListOfUser.push(ob);
            }
            if(createMediaModalListOfUser.length > 0)
                createMediaModalListOfUser = createMediaModalListOfUser.filter((v,i,a)=>a.findIndex(t=>(t.user_id==v.user_id))==i)

        }

        function AddMediaToUserList(object) {
            let mediaId = $(object).attr('data-media-id');
            let mediaName = $(object).attr('data-media-name');
            if (createMediaModalListOfUser.length > 0) {
                let row = '';
                $.each(createMediaModalListOfUser, function (key, value) {
                    if(!checkIsExist(value, mediaId)){
                        row += generateChooses(value, mediaId, mediaName)
                    }
                })
                resultMediaModal.append(row);
            } else {
                flash('{{ __("First choose user") }}', 'warning');
                return null;
            }

            // createMediaModalListOfUser = [];
            // createMediaModalParent.find('.userItem').removeClass('active2 bg-soft-primary text-primary border-primary')

            function checkIsExist(UserOb, mediaId) {
                let parentResult = createMediaModalParent.find('.result-media-modal');
                let items = parentResult.find('.item');
                let found = false;
                if ($(items).length > 0) {
                    $.each($(items), function (key, value) {
                        let userIDRe = $(value).attr('data-user-id');
                        let mediaIdRe = $(value).attr('data-media-id');
                        if (userIDRe == UserOb.user_id && mediaIdRe == mediaId) {
                            found = true;
                        }
                    })
                }
                return found;
            }

            function generateChooses(value, mediaId, mediaName) {
                let row = '<div data-user-name="' + value.full_name + '" data-user-id="' + value.user_id + '" data-media-name="' + mediaName + '" data-media-id="' + mediaId + '"  class="item d-flex text-align-center bg-white rounded-3 p-2 ps-3 mb-2">';
                row += '<span class="fw-bold" style="min-width: 200px;">' + mediaName + '</span>';
                row += '<span class="flex-fill text-muted">' + value.full_name + '</span>';
                row += '<a href="javascript:void(0)" onclick="removeMediaFromUser(this)" class="text-danger cursor-pointer"><i class="fe-x"></i></a>';
                row += '</div>';
                return row;
            }
        }

        function removeMediaFromUser(object) {
            $(object).closest('div.item').remove();
        }

        function createMediaModalFinalResultfunc() {
            createMediaModalFinalResult = [];
            let parentResult = createMediaModalParent.find('.result-media-modal');
            let items = parentResult.find('.item');
            $.each($(items), function (key, value) {
                let userID = $(value).attr('data-user-id');
                let mediaId = $(value).attr('data-media-id');
                let ob = {user_id: parseInt(userID), document_id: parseInt(mediaId)};
                createMediaModalFinalResult.push(ob);
            })
            return createMediaModalFinalResult;
        }

        function SendMediasOfUsers() {
            let array = createMediaModalFinalResultfunc();
            showLoading(true);
            let urlParams = new URLSearchParams(window.location.search);
            let apply_id = urlParams.has('apply_id') ? urlParams.get('apply_id') : null;
            let Url = '/api/panel/v1/apply/' + apply_id + '/media';
            $.ajax({
                url: Url,
                type: 'post',
                data: JSON.stringify({"new_apply_document": array}),
                // contentType: true,
                // processData: false,
                headers: {
                    'Content-Type': 'application/json',
                    "Accept": "application/json"
                },
                success: function (response) {
                    $("#createMediaModal").modal('hide');
                    getApplyMedia(false)
                },
                error: function (data) {
                    $.each(data.responseJSON.errors, function (key, value) {
                        flash(value[0], 'error');
                        // showLoading(false);
                    });
                },
            });
        }
    </script>
@endpush
