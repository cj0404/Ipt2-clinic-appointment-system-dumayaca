<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
// import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    appointment: Object,
    qrCode: String,
});
</script>

<template>
    <Head :title="`Appointment #${appointment.id}`" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader
                :title="`Appointment #${appointment.id}`"
                description="Review booking details and use the QR code as a quick access record for the appointment."
            >
                <template #actions>
                    <Link :href="route('admin.appointments.index')" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">
                        Back to appointments
                    </Link>
                </template>
            </PageHeader>
        </template>

        <div class="grid gap-6 lg:grid-cols-[1.1fr,0.9fr]">
            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Appointment details</h2>
                <dl class="mt-6 grid gap-4 md:grid-cols-2">
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Doctor</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ appointment.doctor.user.name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Patient</dt>
                        <dd class="mt-1 font-semibold text-slate-900">{{ appointment.patient.user.name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Schedule</dt>
                        <dd class="mt-1 text-slate-700">{{ new Date(appointment.appointment_date).toLocaleString() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Status</dt>
                        <dd class="mt-1">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-700">{{ appointment.status }}</span>
                        </dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Reason</dt>
                        <dd class="mt-1 text-slate-700">{{ appointment.reason }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Symptoms</dt>
                        <dd class="mt-1 text-slate-700">{{ appointment.symptoms || 'No symptoms provided.' }}</dd>
                    </div>
                    <div class="md:col-span-2">
                        <dt class="text-xs uppercase tracking-[0.2em] text-slate-400">Notes</dt>
                        <dd class="mt-1 text-slate-700">{{ appointment.notes || 'No notes recorded.' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">QR code</h2>
                <p class="mt-2 text-sm text-slate-500">Scan or print this code to access the appointment details quickly.</p>
                <div class="mt-6 flex items-center justify-center rounded-[28px] bg-slate-50 p-8">
                    <img :src="`data:image/svg+xml;base64,${qrCode}`" alt="Appointment QR code" class="h-56 w-56" />
                </div>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
