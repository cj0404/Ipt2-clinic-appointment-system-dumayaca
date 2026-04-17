<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    appointmentsPerDoctor: Array,
    monthlyStats: Array,
    recentAppointments: Array,
});
</script>

<template>
    <Head title="Admin Dashboard - Clinic Control Panel" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader
                title="Clinic Control Panel"
                description="Monitor system-wide activity, manage users and appointments, and access administrative tools."
            >
                <template #actions>
                    <Link :href="route('admin.reports.index')" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white">
                        View Reports
                    </Link>
                    <Link :href="route('admin.appointments.index')" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">
                        Manage Appointments
                    </Link>
                </template>
            </PageHeader>
        </template>

        <!-- System Overview Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <StatCard label="Total Users" :value="stats.totalUsers" hint="Doctors + Patients" />
            <StatCard label="Total Appointments" :value="stats.totalAppointments" hint="All-time bookings" />
            <StatCard label="Active Doctors" :value="stats.totalDoctors" hint="Registered doctors" />
            <StatCard label="Registered Patients" :value="stats.totalPatients" hint="Active patients" />
        </div>

        <!-- Appointment Status Overview -->
        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <StatCard label="Pending Appointments" :value="stats.pendingAppointments" hint="Awaiting confirmation" />
            <StatCard label="Confirmed Today" :value="stats.todayAppointments" hint="Scheduled for today" />
            <StatCard label="Completed This Month" :value="stats.completedThisMonth" hint="Successfully completed" />
            <StatCard label="Cancellation Rate" :value="stats.cancellationRate" hint="Percentage cancelled" />
        </div>

        <!-- Main Dashboard Grid -->
        <div class="mt-6 grid gap-6 xl:grid-cols-[1.1fr,0.9fr]">
            <!-- Appointments per Doctor -->
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-slate-900">Doctor Workload</h2>
                    <Link :href="route('admin.doctors.index')" class="text-sm text-sky-600 hover:text-sky-700">
                        Manage Doctors →
                    </Link>
                </div>
                <div class="space-y-4">
                    <div v-for="doctor in appointmentsPerDoctor" :key="doctor.id" class="rounded-lg border border-slate-100 p-4 hover:bg-slate-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="font-semibold text-slate-800">{{ doctor.name }}</p>
                                <p class="text-sm text-slate-500">{{ doctor.specialization }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-bold text-slate-900">{{ doctor.count }}</span>
                                <p class="text-xs text-slate-500">appointments</p>
                            </div>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-slate-100">
                            <div
                                class="h-2 rounded-full bg-sky-500 transition-all duration-300"
                                :style="{ width: `${Math.min(100, (doctor.count / Math.max(...appointmentsPerDoctor.map(d => d.count))) * 100)}%` }"
                            ></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Monthly Trends -->
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-slate-900">Monthly Trends</h2>
                    <Link :href="route('admin.reports.index')" class="text-sm text-sky-600 hover:text-sky-700">
                        View Full Report →
                    </Link>
                </div>
                <div class="space-y-3">
                    <div v-for="item in monthlyStats" :key="item.month" class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                        <span class="font-medium text-slate-700">{{ item.month }}</span>
                        <div class="text-right">
                            <span class="text-lg font-semibold text-slate-900">{{ item.total }}</span>
                            <span class="text-xs text-slate-500 ml-1">appointments</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Recent Appointments Management -->
        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-slate-900">Recent Appointments</h2>
                <Link :href="route('admin.appointments.index')" class="text-sm text-sky-600 hover:text-sky-700">
                    View All →
                </Link>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-slate-200">
                        <tr>
                            <th class="pb-3 text-left font-semibold text-slate-700">Doctor</th>
                            <th class="pb-3 text-left font-semibold text-slate-700">Patient</th>
                            <th class="pb-3 text-left font-semibold text-slate-700">Schedule</th>
                            <th class="pb-3 text-left font-semibold text-slate-700">Status</th>
                            <th class="pb-3 text-left font-semibold text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="appointment in recentAppointments" :key="appointment.id" class="border-b border-slate-100 hover:bg-slate-50">
                            <td class="py-4">
                                <p class="font-semibold text-slate-900">{{ appointment.doctor.user.name }}</p>
                                <p class="text-sm text-slate-500">{{ appointment.doctor.specialization }}</p>
                            </td>
                            <td class="py-4">
                                <p class="font-medium text-slate-800">{{ appointment.patient.user.name }}</p>
                                <p class="text-sm text-slate-500">{{ appointment.patient.user.email }}</p>
                            </td>
                            <td class="py-4 text-slate-600">
                                {{ new Date(appointment.appointment_date).toLocaleString() }}
                            </td>
                            <td class="py-4">
                                <span
                                    :class="[
                                        'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium',
                                        appointment.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                        appointment.status === 'confirmed' ? 'bg-blue-100 text-blue-800' :
                                        appointment.status === 'completed' ? 'bg-green-100 text-green-800' :
                                        'bg-red-100 text-red-800'
                                    ]"
                                >
                                    {{ appointment.status.charAt(0).toUpperCase() + appointment.status.slice(1) }}
                                </span>
                            </td>
                            <td class="py-4">
                                <div class="flex gap-2">
                                    <Link
                                        :href="route('appointments.show', appointment.id)"
                                        class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200"
                                    >
                                        View
                                    </Link>
                                    <Link
                                        :href="route('admin.appointments.index')"
                                        class="rounded-lg bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 hover:bg-sky-200"
                                    >
                                        Manage
                                    </Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900 mb-4">Quick Actions</h2>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <Link
                    :href="route('admin.users.index')"
                    class="flex items-center gap-3 rounded-lg border border-slate-200 p-4 hover:bg-slate-50 transition-colors"
                >
                    <div class="rounded-lg bg-blue-100 p-2">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Manage Users</p>
                        <p class="text-sm text-slate-500">Add/edit user roles</p>
                    </div>
                </Link>

                <Link
                    :href="route('admin.doctors.index')"
                    class="flex items-center gap-3 rounded-lg border border-slate-200 p-4 hover:bg-slate-50 transition-colors"
                >
                    <div class="rounded-lg bg-green-100 p-2">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Doctor Directory</p>
                        <p class="text-sm text-slate-500">Manage doctor profiles</p>
                    </div>
                </Link>

                <Link
                    :href="route('admin.patients.index')"
                    class="flex items-center gap-3 rounded-lg border border-slate-200 p-4 hover:bg-slate-50 transition-colors"
                >
                    <div class="rounded-lg bg-purple-100 p-2">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Patient Records</p>
                        <p class="text-sm text-slate-500">View patient data</p>
                    </div>
                </Link>

                <Link
                    :href="route('admin.reports.index')"
                    class="flex items-center gap-3 rounded-lg border border-slate-200 p-4 hover:bg-slate-50 transition-colors"
                >
                    <div class="rounded-lg bg-orange-100 p-2">
                        <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900">Generate Reports</p>
                        <p class="text-sm text-slate-500">Export analytics</p>
                    </div>
                </Link>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
