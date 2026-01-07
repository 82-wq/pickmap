<div class="modal fade" id="showOperatorUserReportModal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen  modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom" id="showOperatorUserReportModal-header">
                <div class="d-flex align-items-center">
                    <img src="" class="avatar-sm rounded-circle avatar" alt="">
                    <span class="full_name px-2">...</span>
                </div>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="showOperatorUserReportModal-body">
                <div class="row">
                    <div class="col-sm-2 ">
                        <div class="nav flex-column nav-pills nav-pills-tab apply-tab" id="v-pills-tab2" role="tablist" aria-orientation="vertical">

                        </div>
                    </div>
                    <div class="col-sm-10 apply-content" >
                        <div class="tab-content pt-0" id="v-pills-tabContent">
                            <div class="tab-pane fade" id="v-pills-home2" role="tabpanel" aria-labelledby="v-pills-home-tab2">
                                <p>Cillum ad ut irure tempor velit nostrud occaecat ullamco aliqua anim Lorem sint. Veniam sint duis incididunt
                                    do esse magna mollit excepteur laborum qui. Id id reprehenderit sit est eu aliqua occaecat quis et velit
                                    excepteur laborum mollit dolore eiusmod. Ipsum dolor in occaecat commodo et voluptate minim reprehenderit
                                    mollit pariatur. Deserunt non laborum enim et cillum eu deserunt excepteur ea incididunt minim occaecat.</p>
                            </div>
                            <div class="tab-pane fade active show" id="v-pills-profile2" role="tabpanel" aria-labelledby="v-pills-profile-tab2">
                                <p>Culpa dolor voluptate do laboris laboris irure reprehenderit id incididunt duis pariatur mollit aute magna
                                    pariatur consectetur. Eu veniam duis non ut dolor deserunt commodo et minim in quis laboris ipsum velit
                                    id veniam. Quis ut consectetur adipisicing officia excepteur non sit. Ut et elit aliquip labore Lorem
                                    enim eu. Ullamco mollit occaecat dolore ipsum id officia mollit qui esse anim eiusmod do sint minim consectetur
                                    qui.</p>
                            </div>
                            <div class="tab-pane fade" id="v-pills-messages2" role="tabpanel" aria-labelledby="v-pills-messages-tab2">
                                <p>Fugiat id quis dolor culpa eiusmod anim velit excepteur proident dolor aute qui magna. Ad proident laboris
                                    ullamco esse anim Lorem Lorem veniam quis Lorem irure occaecat velit nostrud magna nulla. Velit et et
                                    proident Lorem do ea tempor officia dolor. Reprehenderit Lorem aliquip labore est magna commodo est ea
                                    veniam consectetur.</p>
                            </div>
                            <div class="tab-pane fade" id="v-pills-settings2" role="tabpanel" aria-labelledby="v-pills-settings-tab2">
                                <p>Eu dolore ea ullamco dolore Lorem id cupidatat excepteur reprehenderit consectetur elit id dolor proident
                                    in cupidatat officia. Voluptate excepteur commodo labore nisi cillum duis aliqua do. Aliqua amet qui
                                    mollit consectetur nulla mollit velit aliqua veniam nisi id do Lorem deserunt amet. Culpa ullamco sit
                                    adipisicing labore officia magna elit nisi in aute tempor commodo eiusmod.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        $("#showOperatorUserReportModal").on('shown.bs.modal', function (event){
            let user_id = $(event.relatedTarget).data('id');
            const parent = $("#showOperatorUserReportModal");
            const showOperatorUserReportModalHeader = parent.find('#showOperatorUserReportModal-header');
            const showOperatorUserReportModalBody = parent.find('#showOperatorUserReportModal-body');

            resetModal();

            ajaxSender('/operatorreport/'+user_id,'get','get','',function (res){
                let data = res.data;
                setHeaderData(data);
                setBodyData(data);

            });
            //reset header to loadin mode
            function resetModal(){
                showOperatorUserReportModalHeader.find(".avatar").attr('src','{{ asset('assets/panel/images/avatar-null.png') }}');
                showOperatorUserReportModalHeader.find(".full_name").html(loadingSpinner('50px'));
                showOperatorUserReportModalBody.find('.apply-tab').html(loadingSpinner('50px'));
                showOperatorUserReportModalBody.find('.apply-content').html(loadingSpinner('50px'));
            }
            //set header data
            function setHeaderData(data){
                //set avatar src
                showOperatorUserReportModalHeader.find(".avatar").attr('src',data.avatar_url);
                //set operator name
                showOperatorUserReportModalHeader.find(".full_name").html(data.full_name);
            }


            //set body list of apply of user by users.id = applies.operator_id
            function setBodyData(data){
                showOperatorUserReportModalBody.find('.apply-tab').html(generateTab(data.apply_operator));


                function generateTab(apply_operator){
                    let row = '';
                    apply_operator.map((item)=> row += generateTabItem(item))
                    return row;
                    function generateTabItem(item){
                        let row =`<a class="nav-link show mb-1" id="v-pills-home-tab2" data-bs-toggle="pill" href="#v-pills-apply-${item.id}" role="tab" aria-controls="v-pills-apply-${item.id}" aria-selected="false">
                                ${item.user.full_name} <span class="font-10 px-2 border border-light rounded-3">${item.visa.full_name}</span></a>`;
                        return row;
                    }
                }
            }
        });
    </script>
@endpush
