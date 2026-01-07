@extends(panelBladeType(), ["page_title"=> __('Document list')])



@section('content')
    <div class="container-fluid">
        @component('components.html.breadcrumb',[
            'active'=> __('Document Edit')
        ])@endcomponent
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row gx-5">
                            <div class="col-7">

                                <div style="max-width: 800px; margin: 0 auto;">
                                    <input id="mediaId" type="hidden">
                                    <div class="d-flex align-items-center gap-4 mt-3">
                                        <h4><span class="badge badge-soft-success" id="mediaOk"></span> <small> تعداد کل
                                                مدارک برسی شده</small>
                                        </h4>
                                        <h4><span class="badge badge-soft-secondary" id="mediaAll"></span> <small> تعداد
                                                کل مدارک</small>
                                        </h4>
                                        <h5 class="flex-fill text-end text-muted">مسئول بررسی: <span>{{ Auth::user()->full_name }} <span class="badge badge-soft-success" id="mediaOkExpert"></span></span>
                                        </h5>
                                    </div>

                                    <hr>

                                    <div id="activityButton">
                                        <h6 class="text-muted mt-4">حالت قبلی</h6>
                                        <div class="d-flex align-items-center gap-3 bg-light rounded-3 p-2 pe-3">
                                            <img id="MainUserImage" src="" class="rounded-3" width="80px" height="80px">
                                            <div class="flex-fill">
                                                <h4 class="fw-semibold" id="MainUserName"></h4>
                                                <div class="d-flex align-items-center gap-1">
                                                    <h5 class="text-muted">نوع شخص: </h5>
                                                    <h4><span class="badge bg-secondary my-0"> نفر اصلی پرونده</span></h4>
                                                </div>
                                            </div>
                                            <h4 class="fw-semibold" id="MainUserDoc"></h4>
                                        </div>

                                        <h6 class="text-muted mt-5">حالت بعداز تبدیل</h6>
                                        <div class="d-flex align-items-center gap-3 border rounded-3 p-2 pe-3 shadow">
                                            <img id="SubUserImage" src="" class="rounded-3" width="80px" height="80px">
                                            <div class="flex-fill">
                                                <h4 class="fw-semibold" id="SubUserName"></h4>
                                                <div class="d-flex align-items-center gap-1">
                                                    <h5 class="text-muted">نوع وابستگی: </h5>
                                                    <h4><span class="badge bg-primary my-0" id="SubUserType"></span></h4>
                                                </div>
                                            </div>
                                            <h4 class="fw-semibold" id="SubUserDoc"></h4>
                                        </div>

                                        <div class="d-flex gap-2 mt-5 mb-4">
                                            <button type="button" class="flex-fill py-3 btn btn-lg btn-success waves-effect waves-light" onclick="changeStatus('yes')">
                                                تائید می‌کنم
                                            </button>
                                            <button type="button" class="flex-fill py-3 btn btn-lg btn-danger waves-effect waves-light" onclick="changeStatus('no')">رد
                                                می‌کنم
                                            </button>
                                        </div>
                                    </div>


                                </div>

                            </div>

                            <div class="col-5">
                                <embed id="DocUrl" src="" width="100%" height="100%" type="application/pdf">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script>
        getMedia();

        function getMedia() {

            const fullUrl = "{{ route('medias.edit', ['media'=>1]) }}";
            $paramet = "getRandom=yes";
            ajaxSender(fullUrl, "Get", "Get", $paramet, function (reponse) {
                makeObject(reponse);
            });
        }


        function changeStatus(isOk = 'yes') {
            var mediaId = $("#mediaId").val();
            const fullUrl = "{{ route('medias.edit', ['media'=>1]) }}";
            $paramet = "media_id=" + mediaId + "&isOk=" + isOk;
            ajaxSender(fullUrl, "Get", "Get", $paramet, function (reponse) {
                flash(reponse.message, 'success');
                makeObject(reponse);
            });

        }


        function makeObject(reponse){
            var res = reponse.data;
            var data = reponse.data.media;

            $("#mediaAll").html(res.mediaAll);
            $("#mediaOk").html(res.mediaOk);
            $("#mediaOkExpert").html(res.mediaOkExpert);


            if(!isEmpty(data)){
                $('#activityButton').show();
                $("#mediaId").val(data.id);
                $("#MainUserImage").attr('src', data.user.avatar_url);
                $("#MainUserName").html(data.user.full_name);
                $("#MainUserDoc").html(data.document.full_name);

                $("#SubUserImage").attr('src', data.new_user.avatar_url);
                $("#SubUserName").html(data.new_user.full_name);
                $("#SubUserType").html(data.relationship);
                $("#SubUserDoc").html(data.new_document.full_name);

                $("#DocUrl").attr('src', data.url);
            }
            else{
                $('#activityButton').hide();
            }




        }
    </script>
@endpush