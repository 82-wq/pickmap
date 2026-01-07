
<div class="modal fade" id="createNewMediaModal" role="dialog" aria-labelledby="createNewMediaModal" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" id="modal_body">
            <div class="modal-header">
                {{ __("Choose Document") }}
            </div>
            <div class="modal-body">
                <form action="{{ route('medias.store')  }}" class="" method="POST" data-log="false">
                    <input name="user_id" type="hidden" value="{{ request()->get('user_id')  }}">
                    <input name="visa_id" type="hidden" value="{{ request()->get('visa_id')  }}">
                    <input name="apply_id" type="hidden" value="{{ request()->get('apply_id')  }}">
                    <input name="redirectBack" type="hidden" value="{{ url()->full() }}">
                    @csrf
                    @method('POST')

                    <div class="row" dir="ltr">
                        <div class="col-sm-12 m-auto">
                            <x-document-list id="my_multi_select"/>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12" dir="auto">
                            <button type="submit" class="btn btn-success btn-block">{{ __("Save And Update") }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

