<div class="modal fade" id="editStoryModal" role="dialog" aria-modal="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" id="editStoryModal-content">
            <div class="modal-header">
                <div class="d-flex justify-content-between w-100">
                    <div>
                        <span class="fw-bold font-16 title"></span>
                    </div>
                </div>
                <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="editStoryModal-body">
                <form action="#" method="PATCH">
                    @csrf
                    @method('PATCH')

                    <div class="row">
                        <div class="col-md-8">
                            @component('components.form.input',[
                                'name' => 'title',
                                'required' => true,
                                'label' => "Title",
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            <x-visa-list-group :filter="true"/>
                        </div>
                        <div class="col-md-12">
                            @component('components.form.textarea',[
                                'name' => 'content',
                                'label' => "Content",
                                'rows' => 5
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'file_link',
                                'type' => 'text',
                                'label' => 'file link',
                                 'alertTextLabel' => '(jpg,png,mp4,mp3)'
                            ])@endcomponent
                        </div>
                        <div class="col-md-6">
                            @component('components.form.input',[
                                'name' => 'cover',
                                'type' => 'file',
                                'label' => 'choose cover image',
                                'alertTextLabel' => '(jpg,png)'
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'url',
                                'label' => 'Link to'
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.input',[
                                'name' => 'sort',
                                'type' => 'number',
                                'label' => 'Position',
                                'value' => 1
                            ])@endcomponent
                        </div>
                        <div class="col-md-4">
                            @component('components.form.select',[
                                'items' => \App\Constants\StoryConstant::TYPES,
                                'name' => 'type',
                                'label' => 'Type',
                            ])@endcomponent
                        </div>
                    </div>
                    <div class="row justify-content-end">
                       <div class="">
                           <button class="btn btn-primary" type="button" @click="updateStory()">
                               <span>{{ __("Save and update") }}</span>
                               <span x-show="is_sending"><x-spinner-15px /></span>
                           </button>
                       </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('js')
    <script>
        // $("#createStoryModal").on('show.bs.modal', function (event) {
        //    // $("#createStoryModal").find("form").reset();
        //     $("#createStoryModal").find("input").val('');
        //     $("#createStoryModal").find("select").val('').change();
        //     $("#createStoryModal").find("textarea").val('');
        //
        // });
    </script>
@endpush
