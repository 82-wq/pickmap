<template x-if="list.length == 0">
    <div>
        <template x-if="!is_fetchData"><x-empty-list loading="false" /></template>
        <template x-if="is_fetchData"><x-empty-list loading="true" /></template>
    </div>
    <div class="px-6 py-6 flex items-center justify-center gap-2 text-center text-gray-700 dark:text-white">
        <template x-if="!is_fetchData">
            <div><span class=" ">{{ __("Loading...") }}</span><x-spinner-15px /></div>
        </template>
        <template x-if="is_fetchData">
            <span class="">{{ __("List is empty!") }}</span>
        </template>
    </div>
</template>

