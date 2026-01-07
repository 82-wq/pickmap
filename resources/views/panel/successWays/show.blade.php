@extends(panelBladeType(), ["page_title"=> "مسیر موفقیت"])

@section('content')
    <div class="container-fluid" id="success-way-parent">
        @component('components.html.breadcrumb',[
            'active'=> "مسیر موفقیت جزئیات",
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4>{{ $successWay->name }}</h4>
                            <button type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#successWayStepCreateModal"
                                    data-id="0"
                                    data-success_ways_id="{{ $successWay->id }}"
                                    class="btn btn-soft-primary">
                                ایجاد مرحله جدید
                            </button>
                        </div>
                        <hr>
                        <div class="row" id="listItem"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.successWays.successWayStepCreateModal')
    @include('panel.successWays.successWayStepRoadMapModal')
@endsection

@push('js')
    <script src="{{ asset('assets/panel/libs/fullcalendar/lib/jquery-ui.min.js') }}"></script>

    <script>
        let parent = $("#success-way-parent");
        let successWayStepList = parent.find("#listItem");
        let successWayId = `{{ $successWay->id }}`;
        $(document).ready(function () {
            fetchSuccessWay();
        });

        function DeleteSuccessWayStep(object){
            $.confirm({
                title: '{{__("Delete this item?")}}', content: '', buttons: {
                    confirm: {
                        btnClass: 'btn-danger',
                        text: '{{ __("Delete") }}',
                        action: function () {
                            let URL = $(object).attr('data-href');
                            ajaxSender(URL, 'DELETE', 'post', '', function (res) {
                                fetchSuccessWay();
                            });
                        }
                    },
                    cancel: {
                        btnClass: 'btn-light',
                        text: '{{ __("No") }}',
                        action: function () {
                        },
                    }
                }
            });
        }
        function fetchSuccessWay() {
            ajaxSender(`/api/panel/v3/success-ways/${successWayId}`, 'get', 'get', '', function (res) {
                let data = res?.data;
                parent.find("#successWayTitle").html(data?.name);
                successWayStepList.html(generateStepsRows(data?.success_way_steps));
                $("#listItem").sortable({
                    cursor: "move",
                    opacity: 0.5,
                    update: function (event, ui) {
                        UpdateSortablePosition()
                    },
                });
            });

            function generateStepsRows(data) {
                if (data.length === 0) return emptyList('{{ __("Empty") }}');
                let row = ``;
                data.map((item, key) => row += generateRow(item, key));
                return row;

                function generateRow(data, key) {
                    let DELETE_URL = `{{ url('/') }}/api/panel/v3/success-ways-steps/${data?.id}`;
                    return `
                            <div class="col-12 border border-light rounded-md mb-2 py-2 ui-sortable" id="${data?.id}">
                                <div class="row align-items-center">
                                    <div class="col-md-10">
                                        <span><i class="fas fa-sort font-18 " style="    color: #d9d9d9;"></i></span>
                                        ${
                        data?.image_url
                        ? `<img src="${data?.image_url}" class="avatar-sm" alt=""/>` : ''
                                        }
                                        <span>${key + 1}- </span>
                                        <span>${data?.name}</span>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="d-flex justify-content-end align-items-center gap-1">

                                            <button class="btn btn-soft-success" type="button"
data-bs-toggle="modal"
                                data-bs-target="#successWayStepRoadMapModal"
 data-id="${data?.id}"
 data-name="${data?.name}"
>
                                                RoadMap
                                            </button>
                                            <a href="javascript:void(0)" class="btn btn-soft-primary" data-bs-toggle="modal"
                                    data-bs-target="#successWayStepCreateModal"
                                  data-id="${data?.id}"
                                    data-success_ways_id="${data?.success_ways_id}" ><i class="fa fa-pencil-alt"></i></a>
                                            <a href="javascript:void(0)" class="btn btn-soft-danger" onclick="DeleteSuccessWayStep(this);" data-href="${DELETE_URL}" data-id="${data?.id}"><i class="fa fa-trash-alt"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `
                }
            }
        }

        function UpdateSortablePosition() {
            let array = [];
            let list = $("#listItem").find('div.ui-sortable');
            if (list.length > 0) {
                $.each(list, function (key, tag) {
                    let id = $(tag).attr('id');
                    let newArr = {id: id, position: key + 1};
                    array.push(newArr);
                })
            }
            console.log(array);
            let URL = `{{ url('/') }}/api/panel/v3/success-ways-steps-sortable`;
            let para = 'obj=' + JSON.stringify(array);
            ajaxSender(URL, 'post', 'post', para, function (response) {
                fetchSuccessWay()
                flash(response?.message, 'success');
            });
        }
    </script>
@endpush
