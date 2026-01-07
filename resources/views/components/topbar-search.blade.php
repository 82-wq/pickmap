<li class="d-lg-none d-md-none">
    <a href="javascript:void(0)" class="topnav-menu nav-link waves-effect waves-light"
       style="font-size: 16px"
       data-bs-toggle="modal"
       data-bs-target="#search-right-modal">
        <i class="fe-search"></i>
    </a>
</li>
<li class="d-lg-block d-xs-none">
    <form class="app-search ">
        <div class="app-search-box dropdown">
            <div class="input-group" style="min-width: 400px;">
                <input type="search"
                       class="form-control"
                       autocomplete="off"
                       placeholder="{{ __("Fast Search") }} ..."
                       id="top-search">
                <button class="btn input-group-text" type="submit">
                    <i class="fe-search"></i>
                </button>
            </div>
            <div class="dropdown-menu dropdown-lg" id="search-dropdown" style="min-width: 500px;">
                <div class="notification-list" id="search-result" style="    max-height: 400px;
    overflow-y: scroll;
    max-width: 500px;
overflow-x: hidden;">
                    <p class="d-block text-center m-0 p-2">{{ __("Please write something") }} ...</p>
                </div>
            </div>
        </div>
    </form>
</li>

@push('js')
    <script>
        $("#top-search, #top-search-mobile").on('keyup', function () {
            let searchResultBox = $("#search-result");
            let searchResultMobileBox = $("#search-result-mobile");
            searchResultBox.html('');
            let topSearchVal = $(this).val();
            let parameter = 'text=' + topSearchVal;
            delayToRun(function () {
                ajaxSender('{{ route('search.index') }}', 'get', 'get', parameter, function (response) {
                    searchResultBox.html(searchGenerate(response));
                    searchResultMobileBox.html(searchGenerate(response));
                });
            }, 400);
        });

        function searchGenerate(data) {
            if (data?.length == 0) return emptyList('{{ __("Empty") }}');
            let rows = "";
            data?.map((item) => rows += generateRow(item));
            return rows;

            function generateRow(value) {
                return `<a href="${value.url}" class="dropdown-item notify-item border-bottom border-light">
                            <div class="d-flex align-items-start">
                                <img class="d-flex me-2 rounded-circle" src="${value.avatar_url}" alt="Generic placeholder image" height="32" width="32">
                                <div class="w-100">
                                    <div class="m-0 w-100 d-flex justify-content-between align-items-center font-14">
                                        <div class="d-flex justify-content-start align-items-center">
                                            <h5>${value.user_name}</h5>
                                            <span class="badge bg-primary text-white mx-1 px-2">
                                                ${value.visa_name}
                                            </span>
                                            ${
                    value?.show_case_number?.key != 1
                        ? `<span class="badge bg-primary text-white px-1">${value?.show_case_number?.translation}</span>`
                        : ''
                }

                                        </div>
                                        <div>
                                            ${generateStatus(value?.status)}
                                        </div>
                                    </div>
                                    <span class="font-12 mb-0">
                                        ${(value.full_partner_name != null ? value.full_partner_name : '')}
                                    </span>
                                </div>
                            </div>
                </a>`;


                function generateStatus(status) {
                    let text = status;
                    let className = 'bg-secondary';
                    if (status == 'in_progress') {
                        text = 'in progress';
                        className = 'bg-primary';
                    } else if (status == 'granted') {
                        className = 'bg-success';
                    } else if (status == 'refused') {
                        className = 'bg-info';
                    } else if (status == 'pend') {
                        className = 'bg-warning';
                    } else if (status == 'rescinded') {
                        className = 'bg-danger';
                    }
                    return `<span class="font-12 text-capitalize fw-normal badge ${className}">${text}</span>`;
                }
            }
        }

    </script>
@endpush
