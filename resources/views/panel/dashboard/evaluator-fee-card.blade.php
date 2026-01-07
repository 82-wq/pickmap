@can('evaluatorfee.index')
    <div class="border rounded-3 p-3">
        <h4 class="mt-0" style="margin-bottom: -22px;">{{ __("Evaluator fee") }}</h4>
        <div class="d-flex align-items-end justify-content-between">
            <a href="{{ route('evaluatorfee.index') }}?status=DepositRequest">
                <h1 class="text-primary fw-bold my-0">{{ array_key_exists("DepositRequest",$all) ? $all['DepositRequest'] : "0" }}</h1>
                <h4 class="d-flex align-items-center gap-1 text-primary mt-0 mb-2">
                    <span style="font-size: 85%">{{ __("Deposit Request") }}</span>
                    <i class="fe-arrow-left"></i>
                </h4>
            </a>
            <div id="evaluatorfee-chart" class="apex-charts"></div>
        </div>
        <hr class="my-2">
        <div class="d-flex justify-content-around">
            <div>
                <a href="{{ route('evaluatorfee.index') }}?status=Unpaid">
                    <h6 class="d-flex align-items-center gap-1 text-muted">
                    <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #8499A6;">
                    </span>{{ __("Unpaid") }}
                    </h6>
                    <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("Unpaid",$all) ? $all['Unpaid'] : "0" }}</h4>
                </a>
            </div>
            <div>
                <a href="{{ route('evaluatorfee.index') }}?status=DifficultyPaying">
                    <h6 class="d-flex align-items-center gap-1 text-muted">
                    <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF5D5D;">
                    </span>{{ __("DifficultyPaying") }}
                    </h6>
                    <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("DifficultyPaying",$all) ? $all['DifficultyPaying'] : "0" }}</h4>
                </a>
            </div>
            <div>
                <a href="{{ route('evaluatorfee.index') }}?status=PaidAndReceipt">
                    <h6 class="d-flex align-items-center gap-1 text-muted">
                    <span class="d-inline-block border border-light rounded-circle" style="padding: 0.2rem; background-color: #FF9000;">
                    </span>{{ __("PaidAndReceipt") }}
                    </h6>
                    <h4 class="fw-bold my-0 ps-2">{{ array_key_exists("PaidAndReceipt",$all) ? $all['PaidAndReceipt'] : "0" }}</h4>
                </a>
            </div>
        </div>
    </div>


    @push('js')
        <script src="{{asset('assets/panel/libs/apexcharts/apexcharts.min.js')}}"></script>
        <script>

            let evaluatorfee_options = {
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

            let evaluatorfee_chart = new ApexCharts(document.querySelector("#evaluatorfee-chart"), evaluatorfee_options);
            evaluatorfee_chart.render();
        </script>

    @endpush


@endcan
