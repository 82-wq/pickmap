{{--<div class="modal fade" id="moveToFinalWorkExperienceModal" role="dialog" aria-hidden="true">--}}
{{--    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">--}}
{{--        <div class="modal-content">--}}
{{--            <div class="modal-header bg-light">--}}
{{--                <h5 class="modal-title">--}}
{{--                    {{__("Move")}}--}}
{{--                </h5>--}}
{{--            </div>--}}
{{--            <div class="modal-body">--}}
{{--                        <span class="text-justify ">--}}
{{--                            {{ __("By confirming this option, all the client's primary job records will be transferred to this section and you can change them for the scenario. Be careful that if you have already transferred the primary records, all the items will be deleted and the job records will be transferred again.") }}--}}
{{--                        </span>--}}
{{--                <div class="w-100 text-end mx-auto mt-2">--}}
{{--                    <button type="button" class="btn btn-danger px-4 d-inline-block m-auto "--}}
{{--                            onclick="MoveToFinalWorkExperience()">--}}
{{--                        <span class="loadingMoveToFinalWorkExperienceModal d-none"><x-spinner-15px color="text-primary"/></span>--}}
{{--                        {{__("Move")}}--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--@push('js')--}}
{{--    <script>--}}
{{--        function MoveToFinalWorkExperience() {--}}
{{--            let loadingModal = 'loadingMoveToFinalWorkExperienceModal';--}}
{{--            openLoading(true, loadingModal);--}}
{{--            let url = '/api/panel/v1/user/' + UserId + '/work-experiences/copy-for-scenario';--}}
{{--            let data = new FormData;--}}
{{--            data.append('_token', '{{ csrf_token() }}');--}}
{{--            $.ajax({--}}
{{--                url: url,--}}
{{--                type: 'post',--}}
{{--                data: data,--}}
{{--                contentType: false,--}}
{{--                processData: false,--}}
{{--                success: function (response) {--}}
{{--                    openLoading(false, loadingModal);--}}
{{--                    getFinalWorkExperienceData();--}}
{{--                    $('#moveToFinalWorkExperienceModal').modal('hide');--}}
{{--                    flash('{{__("Successful operation")}}', 'success');--}}
{{--                },--}}
{{--                error: function (data) {--}}
{{--                    $.each(data.responseJSON.errors, function (key, value) {--}}
{{--                        $('#moveToFinalWorkExperienceModal').modal('hide');--}}
{{--                        openLoading(false, loadingModal);--}}
{{--                        flash(value[0], 'error');--}}
{{--                    });--}}
{{--                },--}}
{{--            });--}}
{{--        }--}}
{{--    </script>--}}
{{--@endpush--}}
