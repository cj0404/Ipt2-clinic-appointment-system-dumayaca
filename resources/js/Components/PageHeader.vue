<script setup>
defineProps({
    title: String,
    description: String,
});
</script>

<template>
    <div class="rounded-[32px] border border-slate-200 bg-white/90 p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-sky-600">
            Clinic Appointment System
        </p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">
            {{ title }}
        </h1>
        <p class="mt-2 max-w-3xl text-sm text-slate-600">
            {{ description }}
        </p>
        <div
            v-if="$slots.actions"
            class="mt-5 flex flex-wrap gap-3"
        >
            <slot name="actions" />
        </div>
    </div>
</template>
