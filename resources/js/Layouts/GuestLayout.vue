<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.18),_transparent_32%),linear-gradient(180deg,_#eaf5ff_0%,_#f8fbff_100%)] px-4 py-10">
        <div class="w-full max-w-md">
            <Link href="/">
                <div class="mb-6 flex items-center justify-center gap-3">
                    <ApplicationLogo class="h-14 w-14 fill-current text-sky-600" />
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Clinic</p>
                        <p class="text-lg font-semibold text-slate-900">Appointment System</p>
                    </div>
                </div>
            </Link>

            <div class="overflow-hidden rounded-[32px] border border-white/70 bg-white/90 px-6 py-6 shadow-xl shadow-sky-100 backdrop-blur">
                <slot />
            </div>
        </div>
    </div>
</template>
