<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const success = computed(() => page.props.flash?.success);
const error = computed(() => page.props.flash?.error);
</script>

<template>
    <div
        v-if="success || error"
        class="mx-auto mb-6 max-w-7xl px-4 sm:px-6 lg:px-8"
    >
        <div
            class="rounded-3xl border px-5 py-4 text-sm shadow-sm"
            :class="success
                ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
                : 'border-rose-200 bg-rose-50 text-rose-800'"
        >
            {{ success || error }}
        </div>
    </div>
</template>
