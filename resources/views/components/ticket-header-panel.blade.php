<li class="d-none d-lg-inline-block" id="ticket-topbar-dropdown" x-data="TicketMessageTopbarObject">
    <div class="dropdown">
        <a class="dropdown-toggle border rounded-pill px-0 background-item-topbar border-color-item-topbar-border position-relative text-white py-1 px-2 d-flex align-items-center gap-1 justify-content-center"
           style="width: 37px;height: 37px"
           href="#"
           role="button"
           @click="fetchTicketMessagesTopBar"
           data-bs-toggle="dropdown"
           aria-haspopup="false"
           aria-expanded="false">
            <i class="fas fa-comments" style="transform: rotateY(180deg);"></i>
            <span class="badge bg-danger rounded-circle position-absolute p-1"
                  style="top: -10px;right: -7px;"
                  x-text="ticketUnreadMessageCount">0</span>
        </a>
        <div class="dropdown-menu  rounded-3" style="width: 550px;" onclick="event.stopPropagation()">
            <div id="UserTicketSection" onclick="event.stopPropagation()"
                 style="max-height: 350px;overflow-y: scroll">
                <template x-if="is_fetching">
                        <span class="py-4 m-auto d-flex justify-content-center gap-2">
                                <x-spinner-15px/>
                                <span>درحال دریافت...</span>
                        </span>
                </template>
                <div x-show="!is_fetching">
                    <template x-if="list.length == 0">
                        <div class="d-block w-100 p-2 alert alert-light text-center">
                            چیزی یافت نشد
                        </div>
                    </template>
                    <template x-for="value in list">
                        <div class="user-ticket-item border-bottom border-light p-1"
                             x-bind:class="value.is_read == 0 ? 'text-dark' : 'text-muted'"
                             :id="`user-ticket-item-${value?.id}`">
                            <div class="mb-1 d-flex justify-content-between align-items-center">
                                <div class="d-flex justify-content-start gap-1 align-items-center">
                                    <template x-if="value?.is_read == 1">
                                        <i class="fas fa-envelope-open-text text-muted"></i>
                                    </template>
                                    <template x-if="value?.is_read == 0">
                                        <i class="fas fa-envelope badge-soft-danger"></i>
                                    </template>

                                    <a :href="value?.link" class="mb-0 font-12 link"
                                    x-bind:class="value?.is_read == 0 ? 'text-dark' : 'text-muted'"
                                    x-text="value?.user?.full_name"></a>
                                </div>
                                <p style="font-size:8px"
                                   class="mb-0 "
                                   dir="ltr"
                                   x-text="value?.created_at_jalali +' '+ value?.created_at_time_jalali"></p>
                            </div>
                            <p class="font-10 mb-0 " x-text="value?.short_content"></p>
                        </div>
                    </template>
                </div>
            </div>
            <div class="row justify-content-end py-2 align-items-center border-top border-light">
                <div class="col-md-12 d-flex justify-content-end align-items-center gap-2 text-left">
                    <a href="{{ url('/tickets?status=waiting&apply_status=in_progress') }}" class="btn btn-soft-primary btn-xs">
                        تمام تیکت های من
                        <i class="mdi mdi-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</li>


@push('js')
    <script>

        function TicketMessageTopbarObject(){
            return {
                parent: $("#ticket-topbar-dropdown"),
                list: [],
                ticketUnreadMessageCount: 0,
                is_fetching: false,
                init(){
                    this.fetchTicketMessagesTopBar();
                },
                fetchTicketMessagesTopBar(){
                    this.is_fetching = true;
                    let parameter = {'topbar-counter':1,};
                    let URL = `{{ url('/') }}/api/panel/v3/tickets?_t=${Math.random() * (9999 - 1111) + 1111}`;
                    axiosGet(URL,parameter,function (res){
                        this.ticketUnreadMessageCount = res?.data?.count;
                        this.list = res?.data?.list;
                    }.bind(this)).then(()=>this.is_fetching = false);
                }
            }
        }
    </script>
@endpush
