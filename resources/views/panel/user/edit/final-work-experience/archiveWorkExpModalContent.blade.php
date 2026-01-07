<div id="workArchiveTab" class="mb-3">
    @if(sizeof($WorkExperienceArchive) > 0)
        @foreach($WorkExperienceArchive as $item)
            <div class="card mb-1">
                <div
                    class="card-header border d-flex flex-column justify-content-between rounded-3 p-3 bg-light shadow-hover final-work-exp-box-434"
                    id="headingOne">
                    <h5 class="m-0">
                        <a class="text-dark" data-bs-toggle="collapse" href="#work-archive-{{$item->id}}" aria-expanded="false">
                            <div class="mb-2 cursor-pointer">
                                <div class="">
                                    <div class="mb-2 d-flex align-items-center justify-content-between">
                                        <div
                                            class="fw-semibold text-dark my-0 py-1 text-truncate w-100 text-nowrap d-flex gap-1 align-items-center"
                                            style="font-size:18px">
                                            <div>{{$item->title}}</div>
                                            <div>-</div>
                                            <div class="fw-normal fs-5">{{$item->name}}</div>
                                            <div class="fw-normal fs-6 text-muted">{{$item->code}}</div>
                                        </div>
                                        <div style="text-align:left">
                                            @if($item->status == 'pending')
                                                <span
                                                    class="text-warning fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap"
                                                    style="font-size:12px">
                                                    {{__($item->status)}}
                                                </span>
                                            @endif
                                            @if($item->status == 'accepted')
                                                <span
                                                    class="text-success fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap"
                                                    style="font-size:12px">
                                                    {{__($item->status)}}
                                                </span>
                                            @endif
                                            @if($item->status == 'rejected')
                                                <span
                                                    class="text-danger fw-semibold bg-white px-1 text-nowrap rounded-pill text-nowrap"
                                                    style="font-size:12px">
                                                    {{__($item->status)}}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-end">
                                        <div class="d-flex align-items-start flex-wrap justify-content-start"
                                             style="gap: 20px 30px;">
                                            <div>
                                                <div class="text-muted text-nowrap mb-1" style="font-size:12px">
                                                    {{__("Type of Activity")}}
                                                </div>
                                                <div class="text-dark text-nowrap" style="font-size:16px">
                                                    {{ $item->type == 'full_time' ? __("Full time") : __("Part-time") }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-muted text-nowrap mb-1" style="font-size:12px">
                                                    {{__("Use direction")}}
                                                </div>
                                                <div class="text-dark text-nowrap" style="font-size:16px">
                                                        <?php
                                                        $used_for = !empty($item->used_for) ? explode(',', $item->used_for) : [];
                                                    if (sizeof($used_for) > 0){
                                                    foreach ($used_for as $used) {
                                                        ?>
                                                    <span class="">{{__($used)}},</span>
                                                    <?php }
                                                    } ?>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-muted text-nowrap mb-1" style="font-size:12px">
                                                    {{ __("Province/state") }}
                                                </div>
                                                <div class="text-dark text-nowrap" style="font-size:16px">
                                                    {{ $item->state ? $item->state->name  : ''}}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-muted text-nowrap mb-1" style="font-size:12px">
                                                    {{__("City")}}
                                                </div>
                                                <div class="text-dark text-nowrap" style="font-size:16px">
                                                    {{ $item->city ? $item->city->name : '' }}
                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-muted text-nowrap mb-1" style="font-size:12px">
                                                    {{__("Start date")}}
                                                </div>
                                                <div class="text-dark text-nowrap" style="font-size:16px">
                                                    {{ date('Y-m-d', strtotime($item->from_date)) }}

                                                </div>
                                            </div>
                                            <div>
                                                <div class="text-muted text-nowrap mb-1" style="font-size:12px">
                                                    {{__("End date")}}
                                                </div>
                                                <div class="text-dark text-nowrap" style="font-size:16px">
                                                    {{ $item->is_until_now == 1 ?  __("Busy with activity") : date('Y-m-d', strtotime($item->to_date)) }}
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </h5>
                </div>

                <div id="work-archive-{{$item->id}}" class="collapse" aria-labelledby="headingOne"
                     data-bs-parent="#workArchiveTab"
                     style="">
                    <div class="card-body">
                        <div class=" p-3 mb-3">
                            <div class="row">
                                <div class="col-12 col-lg-8">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->title,
                                        'name' => 'title-archive-modal',
                                        'label'=>'Job title',
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-4">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->company,
                                        'name' => 'company-archive-modal',
                                        'label'=>'The name of the place of activity',
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-4 pb-4">
                                    <label class="form-label">{{ __("Type of Activity") }}</label>
                                    <select class="form-control select2-multiple" name="type-archive-modal">
                                        <option
                                            value="full_time" {{ $item->type == 'full_time' ? 'selected' : '' }}>{{__("Full time")}}</option>
                                        <option
                                            value="part_time" {{ $item->type == 'part_time' ? 'selected' : '' }}>{{__("Part-time")}}</option>
                                    </select>
                                </div>
                                <div class="col-12 col-lg-4 pb-4">
                                    <label class="form-label"
                                           for="used_for-archive-modal">{{ __("Used for") }}</label>
                                    <p class="d-block">

                                            <?php
                                            $used_for = !empty($item->used_for) ? explode(',', $item->used_for) : [];
                                        if (sizeof($used_for) > 0){
                                        foreach ($used_for as $used) {
                                            ?>
                                        <span class="mx-1 alert alert-primary p-1">{{__($used)}}</span>
                                        <?php }
                                        } ?>
                                    </p>
                                </div>
                                <div class="col-12 col-lg-4">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->code,
                                        'name' => 'code-archive-modal',
                                        'label'=>'Job code',
                                        'class'=>'ltr'
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-12 pb-4">
                                    <label
                                        class="fw-normal">{{__("The general framework of the intended employment code in Australia")}}</label>
                                    <textarea rows="5" type="text" class="form-control ltr"
                                              name="code_description-archive-modal">{{$item->code_description}}</textarea>
                                </div>
                                <div class="col-12 pb-4">
                                    <label class="fw-normal">{{__("Standard job description in Australia")}}</label>
                                    <textarea rows="5" type="text" class="form-control ltr" id="final-work-desc"
                                              name="description-archive-modal">{{$item->description}}</textarea>
                                </div>
                            </div>
                            <div class="row px-0 mx-0">
                                @if($item->country)
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.selectReadOnly',[
                                              'items' => [$item->country->name],
                                            'selected' => $item->country->name,
                                            'name'=>'country-archive-modal',
                                            'label'=> 'Country of operation',
                                        ])@endcomponent
                                    </div>
                                @endif

                                @if($item->state)
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.selectReadOnly',[
                                             'items' => [$item->state->name],
                                            'selected' => $item->state->name,
                                            'name'=>'state-archive-modal',
                                            'label'=> 'Province/state of operation',
                                        ])@endcomponent
                                    </div>
                                @endif

                                @if($item->city)
                                    <div class="col-12 col-lg-6 col-xl-4">
                                        @component('components.form.selectReadOnly',[
                                            'items' => [$item->city->name],
                                            'selected' => $item->city->name,
                                            'name'=>'city-archive-modal',
                                            'label'=> 'City of operation',
                                        ])@endcomponent
                                    </div>
                                @endif

                                <div class="col-12">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->address,
                                        'name' => 'address-archive-modal',
                                        'label'=>'The address of the place of activity',
                                        'id'=>'final-work-address',
                                    ])@endcomponent
                                </div>
                                <div class="col-3">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->from_date,
                                        'name' => 'from-date-archive-modal',
                                        'label'=>'Activity start date',
                                    ])@endcomponent
                                </div>
                                <div class="col-3">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->to_date,
                                        'name' => 'to-date-archive-modal',
                                        'label'=>'End date of activity',
                                    ])@endcomponent
                                </div>
                                <div class="col-3">
                                    @component('components.form.inputReadOnly',[
                                        'value' => $item->hours,
                                        'name' => 'to-date-archive-modal',
                                        'label'=>'Working hours at seven',
                                    ])@endcomponent
                                </div>
                                <div class="col-12 col-lg-3 d-flex d-flex justify-content-start py-4">
                                    <div class="d-flex align-items-center form-check form-switch">
                                        <input type="checkbox" id="final-work-exp-activity-archive-modal"
                                               class="form-check-input mb-1 bg-green-color"

                                               {{ $item->is_until_now == 1 ? 'checked="checked"' : '' }}
                                               style="width: 40px;height:20px;">
                                        <label class="form-check-label mx-1"
                                               for="final-work-exp-activity">{{__("Busy with activity")}}</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="py-1">
                                            <textarea type="text" rows="10"
                                                      placeholder="{{__("Enter the text of the work letter for confirmation")}} ..."
                                                      class="form-control border-0"
                                                      name="final-work-exp-draft-archive-modal"
                                                      style="resize: none;line-height: 25px">{{ $item->user_draft }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <script>
            $(".archiveWorkExpArchiveName").html("({{$item->archive_name??''}})");
        </script>
    @else
        <div class="text-center">
            {{ __("No records found") }}
        </div>
    @endif
</div>
