<li class="dropdown d-lg-inline-block"
    id="currency-price-topbar-dropdown"
    x-data="currencyPriceTopBarObject">
    <div class="dropdown">
        <a class="dropdown-toggle border rounded-pill px-0 background-item-topbar border-color-item-topbar-border position-relative text-white d-flex align-items-center gap-1 justify-content-center"
           style="padding: 1px 7px !important;"
           data-bs-toggle="dropdown"
           href="javascript:void(0);"
           @click="fetchCurrencyPriceData()"
           role="button"
           aria-haspopup="false"
           aria-expanded="false">

            <div class="d-block ">
                <p x-text="data?.created_at_jalali" class="mb-0 ms-2 text-muted" style="font-size: 8px"></p>
                <div class="d-flex gap-1 align-items-center justify-content-center">
                    <span class="bg-danger d-inline-block rounded-circle" style="height: 6px;width: 6px;"></span>
                    <div>
                        <span class="" x-text="data?.price_number_format"></span>
                        <span class="text-center font-10">ریال</span>
                    </div>
                </div>
            </div>
            <span class="text-white">
                <i class="mdi mdi-chevron-down"></i>
            </span>

        </a>
        <div class="dropdown-menu rounded-3 dropdown-menu-end"
             x-bind:class="is_open ? 'show' : '' "
             style="width: 400px;"
             onclick="event.stopPropagation()">
            <div onclick="event.stopPropagation()">
                <template x-if="is_fetching">
                        <span class="py-4 m-auto d-flex justify-content-center gap-2">
                                <x-spinner-15px/>
                                <span>درحال دریافت...</span>
                        </span>
                </template>
                <div x-show="!is_fetching">
                    <div class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom border-light">
                        <div class="d-flex">
                            @can('currency-prices.create')
                                <button class="btn py-0 px-1 me-1"
                                        type="button"
                                        @click="is_form_open=!is_form_open">
                                    <i class="fa fa-plus"></i>
                                </button>
                            @endcan
                            <p class="mb-0 fw-bold">
                                قیمت دلار استرالیا
                                <span x-text="`(`+data?.created_at_jalali+`)`" class="mx-1 fw-light font-11"></span>
                            </p>
                        </div>

                        <div>
                            <div class="d-flex gap-1 align-items-center justify-content-center">
                                <div>
                                    <span class="text-center font-10">ریال</span>
                                    <span class="fw-bold" x-text="data?.price_number_format"></span>
                                </div>
                                <span class="bg-danger d-inline-block rounded-circle"
                                      style="height: 6px;width: 6px;"></span>
                            </div>
                        </div>
                    </div>
                    <template x-if="is_form_open">
                        <div class="d-block w-100 px-2 py-2 border-bottom border-light">
                            <div class="">
                                <label>
                                    قیمت امروز دلار استرالیا را وارد کنید
                                </label>
                                <div class="position-relative mb-2 rounded-3 overflow-hidden">
                                    <input type="text"
                                           name="price"
                                           id="price"
                                           oninput="returnNumberFormat(this)"
                                           class="form-control text-center inputNumberEn">
                                    <span class="position-absolute bg-light"
                                          style="top: 0px;left: 0;padding: 10px 24px;">
                                    ریال
                                </span>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button @click="storeCurrencyPrice" type="button" class="btn btn-soft-primary btn-xs">
                                        ثبت قیمت دلار
                                        <span x-show="is_sending"><x-spinner-15px /></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <template x-for="value in list">
                        <div class="d-flex align-items-center justify-content-between px-2 py-2">
                            <div>
                                <div class="d-flex gap-1 align-items-center justify-content-center">
                                      <span class="bg-warning d-inline-block rounded-circle"
                                            style="height: 6px;width: 6px;"></span>
                                    <div>
                                        <span class="fw-bold" x-text="value?.price_number_format"></span>
                                        <span class="text-center font-10">ریال</span>
                                    </div>
                                </div>
                            </div>
                            <div class="ltr">
                                <span x-text="value?.created_at_jalali" class="mx-1 fw-light font-11"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            <div class="row justify-content-end align-items-center border-top border-light d-none">
                <div class="col-md-12">
                    <a href="#"
                       target="_blank"
                       class="d-block w-100 p-2 text-center disabled" disabled="disabled">
                        نمایش همه
                    </a>
                </div>
            </div>
        </div>
    </div>
</li>


@push('js')
    <script>
        function currencyPriceTopBarObject() {
            return {
                parent: $("#currency-price-topbar-dropdown"),
                is_open: false,
                list: [],
                data: {
                    created_at_jalali: "{{ \Illuminate\Support\Carbon::now()->format('Y/m/d') }}",
                    price_number_format: '000,000'
                },
                todayPrice: 83000,
                is_fetching: false,
                is_sending: false,
                is_form_open: false,
                init() {
                    this.fetchCurrencyPriceData();
                },
                fetchCurrencyPriceData() {
                    this.is_fetching = true;
                    let url = `{{ url('/') }}/api/panel/v3/currency-prices?today=1`;
                    axiosGet(url, null, function (res) {
                        this.data = res?.data?.today;
                        this.list = res?.data?.list;
                    }.bind(this)).then(() => {
                        this.is_fetching = false;
                    });
                },
                storeCurrencyPrice() {
                    let body = {
                        price: this.parent.find("input#price").val().replaceAll(',',''),
                    };
                    let url = `{{ url('/') }}/api/panel/v3/currency-prices`;
                    this.is_sending = true;
                    axiosPost(url, body, function (res) {
                        this.fetchCurrencyPriceData();
                    }.bind(this)).then(() => this.is_sending = false);
                },
            }
        }
    </script>
@endpush
