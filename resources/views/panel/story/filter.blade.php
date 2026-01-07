<div id="actions" class="row filter_box" xmlns="">
    <div>
        <div class="row justify-content-between">
            <div class="col-md-3">
                    <input type="text" class="form-control border-radius-15px SetSearchAndReload"
                           x-model="parameters.search"
                           @change="this.setSearch(parameters.search)"
                           placeholder="{{ __("Search") }}"
                           name="search" id="search">
            </div>
            <div class="col-md-6">
                <div class="d-flex  justify-content-end gap-2">
                    <a href="{{ url('/stories') }}" title="حذف فیلتر ها"
                       class="btn btn-outline-danger">
                        <i class="fa fa-trash-alt"></i>
                    </a>
                    <button @click="fetchData();" type="button" class="btn border-primary btn-soft-primary">
                        <i class="mdi mdi-refresh"></i>
                        <span class="reloadingMessages d-none"><x-spinner-15px color="text-primary"/></span>
                    </button>
                    <button data-bs-target="#createStoryModal"
                            data-bs-toggle="modal"
                            data-id="0"
                            class="btn border-primary btn-soft-primary">
                        <i class="fa fa-plus"></i>
                        {{ __("Create new") }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


