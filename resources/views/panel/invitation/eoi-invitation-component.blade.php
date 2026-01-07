<div class="p-2" id="container-body">


    <div class=" ">
        @foreach ($apply->eoi as $eoi)
            <div class="card-body bg-light border-light rounded-3 mb-3 shadow-sm" id="section{{ $eoi->id }}" data-id="1">
                <div class="d-flex align-items-center gap-2 justify-content-start">
                    <div class="">
                        <h2 class="font-20">{{ $eoi->state ? $eoi->state->name : __("not determined") }}
                        @if($eoi->subclass) <span> - {{ $eoi->subclass }}</span>@endif
                        </h2>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        @if ($eoi->date_received)
                            <span class="badge badge-soft-primary p-2 rounded-pill">
                                        {{ __("leading to invitations") }}
                                    </span>
                        @endif
                        <div class="dropdown">
                            @switch($eoi->status)
                                @case('active')
                                    <span data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                          class="bg-white status-pill text-success p-1 px-2 rounded-pill">Active</span>
                                    @break

                                @case('suspend')
                                    <span data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        class="bg-white status-pill text-danger p-1 px-2 rounded-pill">Suspend</span>
                                    @break

                                @case('withdrawn')
                                    <span data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        class="bg-white  status-pill text-warning p-1 px-2 rounded-pill">Withdrawn</span>
                                    @break
                            @endswitch
                            <div class="dropdown-menu" style="">
                                <a class="dropdown-item text-success" href="javacript:void(0)"
                                   data-status="active"
                                   data-id="{{ $eoi->id }}"
                                   onclick="changeStatusCard(this)">Active</a>
                                <a class="dropdown-item text-danger " href="javacript:void(0)"
                                   data-status="suspend"
                                   data-id="{{ $eoi->id }}"
                                   onclick="changeStatusCard(this)">Suspend</a>
                                <a class="dropdown-item text-warning " href="javacript:void(0)"
                                   data-status="withdrawn"
                                   data-id="{{ $eoi->id }}"
                                   onclick="changeStatusCard(this)">Withdrawn</a>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-2 mt-2">
                    @if($eoi->created_at)
                        <div class="col">
                            <div class="item-data">
                                    <span class="d-block text-muted mb-1 font-13">
                                        {{ __("Date of Registration") }}
                                    </span>
                                <span class="d-block fw-bold text-dark">
                                        {{ $eoi->created_at->format('Y-m-d') }}
                                    </span>
                            </div>
                        </div>
                    @endif
                    @if($eoi->pure_score)
                        <div class="col">
                            <div class="item-data">
                                    <span class="d-block text-muted mb-1 font-13">
                                        {{ __("net score") }}
                                    </span>
                                <span class="d-block fw-bold text-dark">
                                        {{ $eoi->pure_score }}
                                    </span>
                            </div>
                        </div>
                    @endif
                    @if($eoi->date_initial_invitation)
                        <div class="col">
                            <div class="item-data">
                                    <span class="d-block text-muted mb-1 font-13">
                                        {{ __("The date of receipt of the initial invitation") }}
                                    </span>
                                <span class="d-block fw-bold text-dark">
                                        {{ $eoi->date_initial_invitation }}
                                    </span>
                            </div>
                        </div>
                    @endif
                    @if($eoi->date_received)
                        <div class="col">
                            <div class="item-data">
                                    <span class="d-block text-muted mb-1 font-13">
                                        {{ __("Date of receiving the final invitation") }}
                                    </span>
                                <span class="d-block fw-bold text-dark">
                                        {{ $eoi->date_received }}
                                    </span>
                            </div>
                        </div>
                    @endif
                </div>
                @if($eoi->description_eoi)
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="item-data">
                                    <span class="d-block text-muted mb-1 font-13">
                                        {{ __("Description of EOI registration") }}
                                    </span>
                                <span class="d-block fw-bold text-dark">
                                            {{ strip_tags($eoi->description_eoi) }}
                                    </span>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="d-flex justify-content-between align-items-center">
                    <div class="col">
                        @if($eoi->description_invitation)
                            <div class="item-data">
                                    <span class="d-block text-muted mb-1 font-13">
                                        {{ __("Description of invitation registration") }}
                                    </span>
                                <span class="d-block fw-bold text-dark">
                                            {{ strip_tags($eoi->description_invitation) }}
                                    </span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <a href="javascript:void(0)" class="d-inline-block font-18 text-decoration-none" data-bs-target="#editFileNoteModal" data-bs-toggle="modal" data-id="{{$eoi->id}}">
                            <i class="fa fa-edit"></i>
                        </a>
                    </div>
                </div>


                <div class="row my-2">
                    <div class="col-12 px-0 rounded-3 overflow-hidden">
                        <div class="accordion custom-accordion" id="custom-accordion-one">
                            <div class="card mb-0">
                                <div class="card-header bg-white" id="headingFive">
                                    <h5 class="m-0 position-relative">
                                        <a class="custom-accordion-title text-reset collapsed d-block py-1"
                                           data-bs-toggle="collapse" href="#collapseFive" aria-expanded="true"
                                           aria-controls="collapseFive">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    {{ __("History of updates") }}
                                                </div>
                                                <div class="d-flex justify-content-between gap-3 align-items-center">
                                                   <span>

                                                       <button type="button"
                                                               data-bs-toggle="modal"
                                                               data-id="{{ $eoi->id }}"
                                                               data-in-apply-page="1"
                                                               data-parentid="{{ $eoi->id }}"
                                                               data-subclass="{{ $eoi->subclass }}"
                                                               data-stateid="{{ $eoi->state_id }}"
                                                               data-deadline_date="{{ $eoi->eoi_update_date }}"
                                                               data-id="{{ $eoi->id }}"  data-bs-target="#createNewFileNoteModal"
                                                               class="btn btn-soft-primary  updateEoiBtn  waves-effect waves-light ms-1">
                                                           {{ __("Update EOI") }}
                                                        </button>
                                                    </span>
                                                    <span>
                                                       <i class="mdi mdi-chevron-down accordion-arrow"></i>
                                                   </span>
                                                </div>
                                            </div>
                                        </a>
                                    </h5>
                                </div>
                                <div id="collapseFive" class="collapse show " aria-labelledby="headingFive"
                                     data-bs-parent="#custom-accordion-one">
                                    <div class="card-body">
                                        <table class="table  table-hover ">
                                            <thead>
                                            <tr>
                                                <th>{{__("Date of Registration")}}</th>
                                                <th>{{__("Subclass")}}</th>
                                                <th>{{__("Description of EOI update")}}</th>
                                                <th class="text-left"></th>
                                            </tr>
                                            </thead>
                                            @if ($eoi->eoiUpdateHistory->count())
                                                <tbody>
                                                @foreach ($eoi->eoiUpdateHistory as $eoiUpdateHistoryItem)
                                                    <tr id="tr{{ $eoiUpdateHistoryItem->id }}">
                                                        <td>{{ $eoiUpdateHistoryItem->eoi_update_date }}</td>
                                                        <td>{{ $eoiUpdateHistoryItem->subclass }}</td>
                                                        <td>
                                                            {{ strip_tags($eoiUpdateHistoryItem->description_eoi) }}
                                                        </td>
                                                        <td class="text-left">
                                                            <span class="text-primary edit-eoi-button font-20"
                                                                  data-bs-toggle="modal"
                                                                  data-bs-target="#editFileNoteModal"
                                                                  data-id="{{ $eoiUpdateHistoryItem->id }}">
                                                            <i class="fa fa-edit"></i></span>
                                                            <span class="text-danger btn-sm font-20"
                                                                  onClick="deleteEOI({{ $eoiUpdateHistoryItem->id }})">
                                                                <i class="fa fa-trash-alt"></i></span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach
    </div>




</div>
