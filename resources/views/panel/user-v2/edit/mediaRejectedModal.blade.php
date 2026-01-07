<div class="modal fade" style="z-index: 99999999999999999999999" id="mediaRejectedModal" role="dialog"
     aria-labelledby="scrollableModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable " role="document">
        <div class="modal-content rounded-3 border border-danger">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-7">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex text-danger fs-5 gap-1">
                                <div><i class="fa fa-exclamation"></i></div>
                                <div>{{__("Reason for rejection")}}</div>
                            </div>
                            <div></div>
                        </div>
                        @component('components.form.textarea',[
                          'name' => 'rejectedText',
                          'label' => 'Enter the rejection reason text...',
                          'class' => 'text-editor',
                          'attributes'=>'rows=15 '
                        ])@endcomponent
                        <div class="d-flex justify-content-between">
                            <div></div>
                            <div>
                                <button class="btn btn-primary"
                                        onclick="rejectMedia($('#rejectedText').val())">
                                    {{__("Save")}}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 px-0">
                        <div id="modalDetails" class="mt-0 m-2 p-2 rounded-3 bg-light">
                            <div class="row mb-3">
                                <div class="col-12 fw-bold ">
                                    ایرادات قبلی
                                </div>
                            </div>
                            <div style="max-height: 500px;min-height: 500px;overflow-y: scroll; overflow-x: hidden" id="rejected_note_history"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{--@push('js')--}}
{{--    <script>--}}
{{--        $('#mediaRejectedModal').on('show.bs.modal', function (event) {--}}
{{--            tinymce.init({--}}
{{--                selector: "#text-editor-media-reject-modal",--}}
{{--                height: 350,--}}
{{--                max_chars: 10000000,--}}
{{--                browser_spellcheck: true,--}}
{{--                plugins: ["advlist autolink lists link image charmap print preview hr anchor pagebreak", "searchreplace wordcount visualblocks visualchars code fullscreen", "insertdatetime media nonbreaking save table contextmenu directionality", "emoticons template paste textcolor colorpicker textpattern"],--}}
{{--                toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media | forecolor backcolor emoticons",--}}
{{--                nowrap: false,--}}
{{--                setup: function (editor) {--}}
{{--                    editor.on('change', function () {--}}
{{--                        tinymce.triggerSave();--}}
{{--                    });--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}
{{--@endpush--}}
