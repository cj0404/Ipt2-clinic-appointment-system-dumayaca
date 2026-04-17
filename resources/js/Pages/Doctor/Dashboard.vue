<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    upcomingAppointments: Array,
    monthlyStats: Array,
});
</script>

<template>
    <Head title="Doctor Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader title="Doctor dashboard" description="Track your upcoming consultations and keep patient status updates moving." />
        </template>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Appointments" :value="stats.totalAppointments" />
            <StatCard label="Pending" :value="stats.pendingAppointments" />
            <StatCard label="Confirmed" :value="stats.confirmedAppointments" />
            <StatCard label="Completed" :value="stats.completedAppointments" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Upcoming appointments</h2>
                    <Link :href="route('appointments.index')" class="text-sm font-semibold text-sky-700">Open all</Link>
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="appointment in upcomingAppointments" :key="appointment.id" class="rounded-3xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ appointment.patient.user.name }}</p>
                                <p class="text-sm text-slate-500">{{ appointment.reason }}</p>
                            </div>
                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase text-slate-700 shadow-sm">{{ appointment.status }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-600">{{ new Date(appointment.appointment_date).toLocaleString() }}</p>
                    </div>
                </div>
            </section>

            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Monthly activity</h2>
                <div class="mt-5 space-y-3">
                    <div v-for="item in monthlyStats" :key="item.month" class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                        <span class="text-slate-600">{{ item.month }}</span>
                        <span class="font-semibold text-slate-900">{{ item.total }}</span>
                    </div>
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
