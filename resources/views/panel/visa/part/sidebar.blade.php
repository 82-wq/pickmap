<div class="card">
    <div class="card-body" style="background: url('{{ asset("assets/images/bg.webp") }}'); background-repeat: no-repeat;background-size: cover; background-position: center;">
        <div class="row text-center cursor-pointer" data-bs-target="#showTrelloModal" data-bs-toggle="modal" onclick="showTrelloModel()">
            <i class="mdi mdi-passport d-block" style="font-size: 65px"></i>
            <h4 class="card-title d-block text-center fw-bolder" style="font-size: 32px;">
                {{ isset($visa) ?   $visa->short_name : '' }}</h4>
            <span id="apply_label_badge text-wrap" dir="rtl">
                {{ isset($visa) ? $visa->type : '' }}
            </span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <ul class="ub-sidebar-menu apply-menu">
            <li class="">
                <a class="text-decoration-none fw-bold" href="javascript:void(0);">
                    <i class="fe-circle"></i>
                    {{ __("labels") }}
                </a>
                <ul class="nav-second-level">
                    <li>
                        <a class="{{ (request()->get('section') == 'label') && (request()->get('file') == 'section') ? 'active' : 'text-muted' }}"
                           href="{{ route('visas.show',['visa'=>$visa->id]) }}?section=label&file=section&visa_id={{ $visa->id }}">
                            <i class="fe-check-square"></i>
                            {{ __("List view") }}
                        </a>
                    </li>
                    <li>
                        <a class="{{ (request()->get('section') == 'label') && (request()->get('file') == 'treeView') ? 'active' : 'text-muted' }}"
                           href="{{ route('visas.show',['visa'=>$visa->id]) }}?section=label&file=treeView&visa_id={{ $visa->id }}">
                            <i class="fe-git-merge"></i>
                            {{ __("Tree view") }}
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</div>
