@can('installments.index')
    <div class="border rounded-3 p-3">

        <div style="margin-bottom: -30px; width: 200px;">
            <select class="form-select select2" id="financial-select">
                <option value="1" selected>{{ __("All financial matters") }}</option>
                <option value="2">{{ __("Visapik") }}</option>
                <option value="3">{{ __("Immigration Office") }}</option>
                <option value="4">{{ __("third party") }}</option>
            </select>
        </div>

        <div id="all-financial-box">
            <div class="d-flex align-items-end justify-content-between">
                <a href="{{ route('installments.index') }}?status=Pending">
                    <h1 class="text-primary fw-bold my-0">{{ array_key_exists("Pending",$all) ? $all['Pending'] : '0' }}</h1>
                    <h4 class="d-flex align-items-center gap-1 text-primary mt-0 mb-2">
                        <span style="font-size: 85%">{{ __("Pending") }}</span>
                        <i class="fe-arrow-left"></i>
                    </h4>
                </a>
                <div id="all-financial-chart" class="apex-charts"></div>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-around">
                <div>
                    <a href="{{ route('installments.index') }}?status=Unpaid">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #8499A6;">
                        </span>{{ __("Unpaid") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("Unpaid",$all) ? $all['Unpaid'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?status=DifficultyPaying">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF5D5D;">
                        </span> {{ __("DifficultyPaying") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("DifficultyPaying",$all) ? $all['DifficultyPaying'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?status=AskingForPayment">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF9000;">
                        </span> {{ __("AskingForPayment") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("AskingForPayment",$all) ? $all['AskingForPayment'] : "0" }}</h4>
                    </a>
                </div>
            </div>
        </div>

        <div id="visapick-financial-box" style="display: none;">
            <div class="d-flex align-items-end justify-content-between">
                <a href="{{ route('installments.index') }}?installment_type=Visapick&status=Pending">
                    <h1 class="text-primary fw-bold my-0">{{ array_key_exists("Pending",$visapick) ? $visapick['Pending'] : "0" }}</h1>
                    <h4 class="d-flex align-items-center gap-1 text-primary mt-0 mb-2">
                        <span style="font-size: 85%">{{ __("Pending") }}</span>
                        <i class="fe-arrow-left"></i>
                    </h4>
                </a>
                <div id="visapick-financial-chart" class="apex-charts"></div>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-around">
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=Visapick&status=Unpaid">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #8499A6;">
                        </span>{{ __("Unpaid") }}</h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("Unpaid",$visapick) ? $visapick['Unpaid'] : '0' }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=Visapick&status=DifficultyPaying">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF5D5D;">
                        </span> {{ __("DifficultyPaying") }}</h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("DifficultyPaying",$visapick) ? $visapick['DifficultyPaying'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=Visapick&status=AskingForPayment">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF9000;">
                        </span>{{ __("AskingForPayment") }}</h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("AskingForPayment",$visapick) ? $visapick['AskingForPayment'] : '0' }}</h4>
                    </a>
                </div>
            </div>
        </div>

        <div id="office-financial-box" style="display: none;">
            <div class="d-flex align-items-end justify-content-between">
                <a href="{{ route('installments.index') }}?installment_type=borrow&status=Pending">
                    <h1 class="text-primary fw-bold my-0">{{ array_key_exists("Pending",$immigration) ? $immigration['Pending'] : "0" }}</h1>
                    <h4 class="d-flex align-items-center gap-1 text-primary mt-0 mb-2">
                        <span style="font-size: 85%">{{ __("Pending") }}</span>
                        <i class="fe-arrow-left"></i>
                    </h4>
                </a>
                <div id="office-financial-chart" class="apex-charts"></div>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-around">
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=borrow&status=Unpaid">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #8499A6;">
                        </span> {{ __("Unpaid") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("Unpaid",$immigration) ? $immigration['Unpaid'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=borrow&status=DifficultyPaying">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF5D5D;">
                        </span> {{ __("DifficultyPaying") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("DifficultyPaying",$immigration) ? $immigration['DifficultyPaying'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=borrow&status=AskingForPayment">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF9000;">
                        </span>{{ __("AskingForPayment") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("AskingForPayment",$immigration) ? $immigration['AskingForPayment'] : "0" }}</h4>
                    </a>
                </div>
            </div>
        </div>

        <div id="third-financial-box" style="display: none;">
            <div class="d-flex align-items-end justify-content-between">
                <a href="{{ route('installments.index') }}?installment_type=ThirdParty&status=Pending">
                    <h1 class="text-primary fw-bold my-0">{{ array_key_exists("Pending",$thirdparty) ? $thirdparty['Pending'] : "0" }}</h1>
                    <h4 class="d-flex align-items-center gap-1 text-primary mt-0 mb-2">
                        <span style="font-size: 85%">{{ __("Pending") }}</span>
                        <i class="fe-arrow-left"></i>
                    </h4>
                </a>
                <div id="third-financial-chart" class="apex-charts"></div>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-around">
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=ThirdParty&status=Unpaid">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #8499A6;">
                        </span>{{ __("Unpaid") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("Unpaid",$thirdparty) ? $thirdparty['Unpaid'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=ThirdParty&status=DifficultyPaying">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF5D5D;">
                        </span>{{ __("DifficultyPaying") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("DifficultyPaying",$thirdparty) ? $thirdparty['DifficultyPaying'] : "0" }}</h4>
                    </a>
                </div>
                <div>
                    <a href="{{ route('installments.index') }}?installment_type=ThirdParty&status=AskingForPayment">
                        <h6 class="d-flex align-items-center gap-1 text-muted">
                        <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF9000;">
                        </span>{{ __("AskingForPayment") }}
                        </h6>
                        <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("AskingForPayment",$thirdparty) ? $thirdparty['AskingForPayment'] : "0" }}</h4>
                    </a>
                </div>
            </div>
        </div>

    </div>




    @push('js')
        <script src="{{asset('assets/panel/libs/apexcharts/apexcharts.min.js')}}"></script>
        <script>
            $("#financial-select").change(function () {
                let val = $(this).val();
                if (val === "1") {
                    $("[id*=financial-box]").hide();
                    $("#all-financial-box").show();
                } else if (val === "2") {
                    $("[id*=financial-box]").hide();
                    $("#visapick-financial-box").show();
                } else if (val === "3") {
                    $("[id*=financial-box]").hide();
                    $("#office-financial-box").show();
                } else if (val === "4") {
                    $("[id*=financial-box]").hide();
                    $("#third-financial-box").show();
                }
            });


            let all_financial_options = {
                series: {!! collect($all['Values'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                labels: {!! collect($all['Keys'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                colors: {!! collect($all['Colors'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                chart: {
                    type: 'donut',
                    width: 170,
                    height: 170
                },
                donut: {
                    size: '20px'
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                }
            };

            let visapick_financial_options = {
                series: {!! collect($visapick['Values'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                labels: {!! collect($visapick['Keys'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                colors: {!! collect($visapick['Colors'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                chart: {
                    type: 'donut',
                    width: 170,
                    height: 170
                },
                donut: {
                    size: '20px'
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                }
            };

            let office_financial_options = {
                series: {!! collect($immigration['Values'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                labels: {!! collect($immigration['Keys'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                colors: {!! collect($immigration['Colors'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                chart: {
                    type: 'donut',
                    width: 170,
                    height: 170
                },
                donut: {
                    size: '20px'
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                }
            };

            let third_financial_options = {
                series: {!! collect($thirdparty['Values'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                labels: {!! collect($thirdparty['Keys'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                colors: {!! collect($thirdparty['Colors'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                chart: {
                    type: 'donut',
                    width: 170,
                    height: 170
                },
                donut: {
                    size: '20px'
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                }
            };


            let all_financial_chart = new ApexCharts(document.querySelector("#all-financial-chart"), all_financial_options);
            all_financial_chart.render();
            let visapick_financial_chart = new ApexCharts(document.querySelector("#visapick-financial-chart"), visapick_financial_options);
            visapick_financial_chart.render();
            let office_financial_chart = new ApexCharts(document.querySelector("#office-financial-chart"), office_financial_options);
            office_financial_chart.render();
            let third_financial_chart = new ApexCharts(document.querySelector("#third-financial-chart"), third_financial_options);
            third_financial_chart.render();
        </script>

    @endpush


@endcan
