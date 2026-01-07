@can('applies.index')
    <div class="card border rounded-3 p-3 pb-1 shadow">

        <div class="d-flex flex-wrap gap-1 mb-3">
            <div id="applies-chart" class="apex-charts"></div>
            <div class="flex-fill p-1">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h4 class="m-0">
                        {{ __("All applies") }}
                    </h4>
                    <a href="{{ route('applies.index') }}" class="btn btn-xs btn-soft-primary">{{ array_key_exists("Total",$apply['all']) ? $apply['all']['Total'] : "0" }} {{ __("apply") }} </a>
                </div>
                <div class="row justify-content-between">
                    <a class="col-6 col-lg-3" href="{{ route('applies.index') }}?status=open" >
                        <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("OpenApply") }}
                        </h6>
                        <h5 class="fw-bold my-0">{{ array_key_exists("OpenApply",$apply['all']) ? $apply['all']['OpenApply'] : "0" }} </h5>
                    </a>
                    <a class="col-6 col-lg-3" href="{{ route('applies.index') }}?status=canceled" >
                        <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("CanceledApply") }}
                        </h6>
                        <h5 class="fw-bold my-0">{{ array_key_exists("CanceledApply",$apply['all']) ? $apply['all']['CanceledApply'] : "0" }} </h5>
                    </a>
                    <a class="col-6 col-lg-3" href="{{ route('applies.index') }}?status=granted" >
                        <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("GrantedApply") }}
                        </h6>
                        <h5 class="fw-bold my-0">{{ array_key_exists("GrantedApply",$apply['all']) ? $apply['all']['GrantedApply'] : "0" }} </h5>
                    </a>
                    <a class="col-6 col-lg-3" href="{{ route('applies.index') }}?status=rejected" >
                        <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("RejectedApply") }}
                        </h6>
                        <h5 class="fw-bold my-0">{{ array_key_exists("RejectedApply",$apply['all']) ? $apply['all']['RejectedApply'] : "0" }} </h5>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-sm-6 col-md-12 col-lg-12">
                <div class="d-flex gap-2 border rounded-3 p-2 mb-3">
                    <div class="flex-fill p-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h4 class="fw-bold m-0">
                                188
                            </h4>
                            <a href="{{ route('applies.index') }}?visa_id=3" class="btn btn-xs btn-soft-primary">{{ array_key_exists("Total",$apply['visa3']) ? $apply['visa3']['Total'] : "0" }} {{ __("apply") }}</a>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('applies.index') }}?status=open&visa_id=3" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Open") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("OpenApply",$apply['visa3']) ? $apply['visa3']['OpenApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=canceled&visa_id=3" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Canceled") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("CanceledApply",$apply['visa3']) ? $apply['visa3']['CanceledApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=granted&visa_id=3" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Granted") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("GrantedApply",$apply['visa3']) ? $apply['visa3']['GrantedApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=rejected&visa_id=3" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Rejected") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("RejectedApply",$apply['visa3']) ? $apply['visa3']['RejectedApply'] : "0" }} </h5>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-12 col-lg-12">
                <div class="d-flex gap-2 border rounded-3 p-2 mb-3">
                    <div class="flex-fill p-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h4 class="fw-bold m-0">
                                888
                            </h4>
                            <a href="{{ route('applies.index') }}?visa_id=1" class="btn btn-xs btn-soft-primary">{{ array_key_exists("Total", $apply['visa1']) ? $apply['visa1']['Total'] : "0" }} {{ __("apply") }}</a>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('applies.index') }}?status=open&visa_id=1" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Open") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("OpenApply", $apply['visa1']) ?  $apply['visa1']['OpenApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=canceled&visa_id=1" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Canceled") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("CanceledApply", $apply['visa1']) ?  $apply['visa1']['CanceledApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=granted&visa_id=1" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Granted") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("GrantedApply", $apply['visa1']) ?  $apply['visa1']['GrantedApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=rejected&visa_id=1" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Rejected") }}
                                </h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("RejectedApply", $apply['visa1']) ?  $apply['visa1']['RejectedApply'] : "0" }} </h5>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-12 col-lg-12">
                <div class="d-flex gap-2 border rounded-3 p-2 mb-3">
                    <div class="flex-fill p-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h4 class="fw-bold m-0">{{__("Skills")}}</h4>
                            <a href="{{ route('applies.index') }}?visa_id=6" class="btn btn-xs btn-soft-primary">{{ array_key_exists("Total", $apply['visa6']) ? $apply['visa6']['Total'] : "0" }} {{ __("apply") }}</a>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('applies.index') }}?status=open&visa_id=6" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Open") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("OpenApply",$apply['visa6']) ? $apply['visa6']['OpenApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=canceled&visa_id=6" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Canceled") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("CanceledApply",$apply['visa6']) ? $apply['visa6']['CanceledApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=granted&visa_id=6" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Granted") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("GrantedApply",$apply['visa6']) ? $apply['visa6']['GrantedApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=rejected&visa_id=6" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Rejected") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("RejectedApply",$apply['visa6']) ? $apply['visa6']['RejectedApply'] : "0" }} </h5>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-12 col-lg-12">
                <div class="d-flex gap-2 border rounded-3 p-2 mb-3">
                    <div class="flex-fill p-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h4 class="fw-bold m-0">{{__("Student")}}</h4>
                            <a href="{{ route('applies.index') }}?visa_id=8" class="btn btn-xs btn-soft-primary">{{ array_key_exists("Total",$apply['visa8']) ? $apply['visa8']['Total'] : "0" }} {{ __("apply") }}</a>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('applies.index') }}?status=open&visa_id=8" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Open") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("OpenApply",$apply['visa8']) ? $apply['visa8']['OpenApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=canceled&visa_id=8" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Canceled") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("CanceledApply",$apply['visa8']) ? $apply['visa8']['CanceledApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=granted&visa_id=8" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Granted") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("GrantedApply",$apply['visa8']) ? $apply['visa8']['GrantedApply'] : "0" }} </h5>
                            </a>
                            <a href="{{ route('applies.index') }}?status=rejected&visa_id=8" >
                                <h6 class="fw-light d-flex align-items-center gap-1 text-muted">{{ __("Rejected") }}</h6>
                                <h5 class="fw-bold my-0">{{ array_key_exists("RejectedApply",$apply['visa8']) ? $apply['visa8']['RejectedApply'] : "0" }} </h5>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

{{--        <button type="button" id="btnCalendar" data-bs-toggle="collapse" data-bs-target="#collapseCalendar"--}}
{{--                aria-expanded="false" aria-controls="collapseCalendar"--}}
{{--                class="btn btn-lg btn-block btn-soft-primary waves-effect waves-light d-flex align-items-center justify-content-center gap-1">--}}
{{--            <i class="fe-calendar"></i> <span style="font-size: 85%;">تقویم ویزاپیک</span></button>--}}

    </div>

    @push('js')
        <script src="{{ asset("/assets/panel/libs/apexcharts/apexcharts.min.js") }}"></script>
        <script>
            let applies_options = {
                series: {!! collect($apply['all']['Values'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                labels: {!! collect($apply['all']['Keys'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                colors: {!! collect($apply['all']['Colors'])->toJson(JSON_UNESCAPED_UNICODE) !!},
                chart: {
                    type: 'donut',
                    width: 120,
                    height: 120
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: false
                }
            };

            let applies_chart = new ApexCharts(document.querySelector("#applies-chart"), applies_options);
            applies_chart.render();
        </script>
    @endpush

@endcan
