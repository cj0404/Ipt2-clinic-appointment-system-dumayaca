<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Clinic Appointment System" />

    <div class="min-h-screen bg-[linear-gradient(135deg,_#e0f2fe_0%,_#f8fafc_45%,_#e0f7fa_100%)] px-6 py-8 text-slate-900">
        <div class="mx-auto max-w-6xl">
            <div class="flex items-center justify-between rounded-full border border-white/70 bg-white/80 px-5 py-3 shadow-sm backdrop-blur">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-sky-700">Clinic Appointment System</p>
                    <p class="text-xs text-slate-500">Laravel 12 + Vue 3 + MySQL workflow</p>
                </div>
                <div class="flex gap-3">
                    <Link v-if="canLogin" :href="route('login')" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Log in</Link>
                    <Link v-if="canRegister" :href="route('register')" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-medium text-white shadow-sm">Get started</Link>
                </div>
            </div>

            <div class="mt-10 grid gap-8 lg:grid-cols-[1.3fr,0.9fr]">
                <section class="rounded-[40px] border border-white/70 bg-white/85 p-8 shadow-xl shadow-sky-100">
                    <p class="text-sm font-semibold uppercase tracking-[0.35em] text-sky-600">Digital care coordination</p>
                    <h1 class="mt-4 max-w-3xl text-5xl font-semibold tracking-tight text-slate-900">
                        Book, manage, and report on clinic appointments from one polished workspace.
                    </h1>
                    <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">
                        Patients can book appointments, doctors can manage schedules and status updates, and admins get analytics, PDF reports, queue-powered emails, and QR-enabled appointment records.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link v-if="canRegister" :href="route('register')" class="rounded-full bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Create patient account</Link>
                        <Link v-if="canLogin" :href="route('login')" class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">Open dashboard</Link>
                    </div>
                </section>

                <section class="grid gap-4">
                    <div class="rounded-[32px] bg-slate-900 p-6 text-white shadow-lg">
                        <p class="text-xs uppercase tracking-[0.28em] text-sky-300">Modules</p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-200">
                            <li>Role-based dashboards for admin, doctor, and patient</li>
                            <li>Interactive appointment booking and status workflows</li>
                            <li>Mailtrap email notifications via queued Laravel jobs</li>
                            <li>PDF reporting, analytics, uploads, and QR codes</li>
                        </ul>
                    </div>
                    <div class="rounded-[32px] border border-sky-100 bg-white p-6 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.28em] text-slate-400">Patient journey</p>
                        <p class="mt-3 text-2xl font-semibold text-slate-900">Register, book, get notified, and scan in.</p>
                        <p class="mt-3 text-sm leading-7 text-slate-600">
                            The system is tuned for a smoother front-desk flow, from self-service scheduling to downloadable reports for management.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>
