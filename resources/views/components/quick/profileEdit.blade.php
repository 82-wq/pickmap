<div class="modal fade"
     id="profileEditModal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body ">
                <div class="card">
                    <div class="card-body" x-data="{
                        init(){
                            $('.dropify').dropify();
                        }
                    }">
                        <form action="{{ route('users.update', ['user' => auth()->user()]) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('patch')
                            <input type="hidden" name="redirectBack" value="{{ url()->full() }}">
                            <input type="hidden" name="id" value="{{ auth()->user()->id }}">
                            <div class="row">
                                <div class="col-sm-3"></div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <input type="file" name="avatar" class="dropify" id="avatar" data-max-file-size="1M" data-default-file="{{ auth()->user()->avatar_url }}"/>
                                        @include('components.form.error', ['name'=>'logo'])
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <hr class="mt-1 mb-1">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'value' => auth()->user()->first_name,
                                        'label' => 'First Name',
                                        'name' => 'first_name',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'value' => auth()->user()->last_name,
                                        'label' => 'Last Name',
                                        'name' => 'last_name',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'value' => auth()->user()->en_first_name,
                                        'label' => 'En first Name',
                                        'name' => 'en_first_name',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'value' => auth()->user()->en_last_name,
                                        'label' => 'En Last Name',
                                        'name' => 'en_last_name',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                                <div class="col-md-6">
                                    @component('components.form.input',[
                                        'value' => auth()->user()->mobile,
                                        'label' => 'Mobile',
                                        'name' => 'mobile',
                                        'required' => 'required',
                                    ])@endcomponent
                                </div>
                            </div>
                            <button class="btn btn-success btn-block w-100 waves-effect">
                                {{ __("Save and update") }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
