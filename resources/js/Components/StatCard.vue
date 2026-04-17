<script setup>
defineProps({
    label: String,
    value: [String, Number],
    hint: String,
});
</script>

<template>
    <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">
            {{ label }}
        </p>
        <p class="mt-3 text-3xl font-semibold text-slate-900">
            {{ value }}
        </p>
        <p
            v-if="hint"
            class="mt-2 text-sm text-slate-500"
        >
            {{ hint }}
        </p>
    </div>
</template>
