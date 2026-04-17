<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    appointments: Array,
    doctorDirectory: Array,
});
</script>

<template>
    <Head title="Patient Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader title="Patient dashboard" description="Review your schedule, discover available doctors, and manage your upcoming visits.">
                <template #actions>
                    <Link :href="route('appointments.index')" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white">Book appointment</Link>
                </template>
            </PageHeader>
        </template>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Appointments" :value="stats.totalAppointments" />
            <StatCard label="Upcoming" :value="stats.upcomingAppointments" />
            <StatCard label="Confirmed" :value="stats.confirmedAppointments" />
            <StatCard label="Completed" :value="stats.completedAppointments" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.1fr,0.9fr]">
            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Recent appointments</h2>
                    <Link :href="route('appointments.index')" class="text-sm font-semibold text-sky-700">View all</Link>
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="appointment in appointments" :key="appointment.id" class="rounded-3xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">{{ appointment.doctor.user.name }}</p>
                                <p class="text-sm text-slate-500">{{ appointment.reason }}</p>
                            </div>
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase text-slate-700 shadow-sm">{{ appointment.status }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ new Date(appointment.appointment_date).toLocaleString() }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Doctor directory</h2>
                <div class="mt-5 space-y-4">
                    <div v-for="doctor in doctorDirectory" :key="doctor.id" class="rounded-3xl border border-slate-100 p-4">
                        <p class="font-semibold text-slate-900">{{ doctor.user.name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ doctor.specialization }}</p>
                        <p class="mt-2 text-xs uppercase tracking-[0.2em] text-sky-700">{{ doctor.available_from || '--:--' }} to {{ doctor.available_to || '--:--' }}</p>
                    </div>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
