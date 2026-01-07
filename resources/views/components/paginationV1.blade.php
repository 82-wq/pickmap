<div class=" align-items-center justify-content-between border-top border-light py-2 px-1" dir="ltr">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <div class="w-fit">
                <select name="limit"
                        class="d-inline-block bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full py-2.5 px-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 min-w-[60px] rtl"
                        id="limit" x-model="limit" @change="changeLimit(limit)">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                </select>
            </div>
            <p class="text-sm text-gray-700 mb-0">
                {{ __("Showing") }}
                <span class="font-medium" x-text="meta.from">1</span>
                {{ __("To") }}
                <span class="font-medium" x-text="meta.to">10</span>
                {{ __("From") }}
                <span class="font-medium" x-text="meta.total"></span>
                {{ __("Result") }}
            </p>
        </div>
        <div class="d-flex rtl align-items-center gap-2">
            <nav class="isolate d-inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                <template x-for="link in generatePagination()">
                    <button
                        @click="changePage(link)"
                        x-bind:class="link == parameters?.page ? 'bg-light text-secondary' : ' bg-white' "
                        class="position-relative d-inline-flex align-items-center px-2 py-1 text-sm font-semibold text-secondary border border-light">
                        <span x-html="link"></span>
                    </button>
                </template>
            </nav>
            <span x-show="is_fetchData"><x-spinner-15px /></span>
        </div>
    </div>
</div>
