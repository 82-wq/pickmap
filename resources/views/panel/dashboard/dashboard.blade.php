@extends(panelBladeType(), ["page_title"=> "Dashboard | Pickmap"])

@section('content')

    <div class="container-fluid pt-4">
        <div class="row">
            <div class="col-12 col-md-5 m-auto">
                <img src="{{ asset('assets/panel/images/dashboard-upgrade-with-text.svg') }}"
                     class="w-75 m-auto d-block"
                     alt="">
            </div>
        </div>
        <div class="row">
            @hasrole(['superAdmin','accountantAgent','LawyerAgent'])
                <div class="col-12 col-lg-12">

                        <div class="card rounded-3 px-3 mb-3">
                            <div class="row flex-row-reverse gx-4">
                                <div class="col-12 col-lg-6 col-xl-4 my-3">
                                    <x-panel.dashboard.evaluator-fee-card/>
                                </div>
                                <div class="col-12 col-lg-6 col-xl-4 my-3">
                                    <x-panel.dashboard.installment-card/>
                                </div>
                                <div class="col-12 col-lg-6 col-xl-4 my-3">
                                    <x-panel.dashboard.installments-reminder-card/>
                                </div>
                            </div>
                        </div>

                </div>
            @endhasrole
            @hasrole('sale')

                @else
                    <div class="col-12 col-lg">
                        <x-panel.dashboard.passport-expiration/>
                    </div>
                @endhasrole
        </div>
    </div>

@endsection

@push('js')

    <script>
        $(document).ready(function () {
            $('.base-table').DataTable({
                scrollY: '250px',
                scrollCollapse: true,
                paging: false,
                filter: false,
                info: false,
            });
        });
    </script>

@endpush
