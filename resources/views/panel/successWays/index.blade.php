@extends(panelBladeType(), ["page_title"=> "مسیر موفقیت"])

@section('content')
    <div class="container-fluid" id="success-way-parent">
        @component('components.html.breadcrumb',[
            'active'=> "مسیر موفقیت",
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div></div>
                            <button type="button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#successWayCreateModal"
                                    data-id="0"
                                    class="btn btn-soft-primary">
                                ایجاد مسیر جدید
                            </button>
                        </div>

                        <div class="row">
                            <div class="col">

                                <div class="row align-items-center mb-2 px-2 py-2 bg-light text-dark mt-2">
                                    <div class="col-12 col-lg-3">
                                        <h5>{{__("Name")}}</h5>
                                    </div>


                                    <div class="col-12 col-lg-3">
                                        <h5>{{__("Visa")}}</h5>
                                    </div>

                                    <div class="col text-end">
                                        <h5></h5>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12" id="listItems">

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('panel.successWays.successWayCreateModal')
@endsection

@push('js')
    <script>
        let parent = $("#success-way-parent");

        $(document).ready(function (){
            fetchSuccessWay();
        });

        function DeleteSuccessWay(object){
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
        function fetchSuccessWay(){
            ajaxSender('/api/panel/v3/success-ways','get','get','',function (res) {
                parent.find("#listItems").html(generateRows(res?.data));
            });

            function generateRows(data){
                if(data.length == 0) return emptyList('چیزی یافت نشد!');
                let row = ``;
                data.map((item) => row += generateRow(item));
                return row;

                function generateRow(data){

                    let DELETE_URL = `/api/panel/v3/success-ways/${data?.id}`;
                    return `<div class="row mb-2 border border-light rounded py-2">
                                            <div class="col-12 col-lg-3">
                                                <h5>${data?.name}</h5>
                                            </div>


                                            <div class="col-12 col-lg-3">
                                                <h5>${data?.visa?.full_name}</h5>
                                            </div>

                                            <div class="col  text-end">
                                                <div>

                                                    <a class="action-icon btn-show"
                                                       data-bs-toggle="modal"
                                                        data-bs-target="#successWayCreateModal"
                                                        data-id="${data?.id}"
                                                        href="javascript:void(0)">
                                                            <i class="ti-pencil-alt"></i>
                                                    </a>
                                                    <a class="action-icon btn-show"
                                                        data-id="${data?.id}"
                                                        href="/success-ways/${data?.id}">
                                                            <i class="ti-info-alt"></i>
                                                    </a>
                                                    <a class="action-icon btn-delete"
                                                        data-id="${data?.id}"
                                                        href="javascript:void(0);"
                                                        data-href="${DELETE_URL}"
                                                        title="delete"
                                                        id="btn_row_${data?.id}"
                                                        onclick="DeleteSuccessWay(this)">
                                                            <i class="ti-trash "></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>`;
                }
            }
        }
    </script>
@endpush
