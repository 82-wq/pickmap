<h4>
    {{ __("Family members") }}
</h4>
<div class="card" id="UserTopBarMenu">
    <div class="card-body collapse navbar-collapse py-0">
        <div class="row">
            <div class="col-12 col-md-2 border-end">
                <div class="d-flex gap-2 py-2">
                    <div class="position-relative border border-light rounded-pill" style="width: 60px;height: 60px">
                        <img src="" id="MainUserAvatar" class="d-block w-100 rounded-3 h-100" alt="">
                    </div>
                    <div>
                        <h5 id="MainUserFullName" class="m-0"></h5>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md px-0">
                <div class="d-flex" id="MainUserFamilyList" style="overflow-x: scroll">
                    <x-spinner-15px  color="text-primary"/>
                </div>
            </div>
            <div class="col-12 col-md-1 align-content-center">
                <div  class="d-flex  py-2 justify-content-end ">
                    <button class="btn btn-primary btn-sm d-grid align-content-center" data-bs-toggle="modal" data-bs-target="#addUserToFamilyModal" style="height: 30px">
                        <ic class="fa fa-plus"></ic>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


