<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Modal from '@/Components/Modal.vue';
import Avatar from '@/Components/Avatar.vue';
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';

const props = defineProps({
    filters: Object,
    appointments: Array,
    summary: Object,
});

const query = reactive({
    status: props.filters.status ?? '',
    doctor_id: props.filters.doctor_id ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});

const showPreviewModal = ref(false);
const previewData = ref(null);
const generating = ref(false);

const applyFilters = () => {
    router.get(route('admin.reports.index'), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilters = () => {
    query.status = '';
    query.doctor_id = '';
    query.from = '';
    query.to = '';
    applyFilters();
};

const previewReport = async () => {
    generating.value = true;
    try {
        const response = await fetch(route('admin.reports.preview', query), {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        previewData.value = await response.json();
        showPreviewModal.value = true;
    } catch (error) {
        console.error('Preview failed:', error);
    } finally {
        generating.value = false;
    }
};

const exportPdf = () => {
    window.open(route('admin.reports.export-pdf', query), '_blank');
};

const queuePdf = () => {
    router.post(route('admin.reports.queue-pdf', query));
};
</script>

<template>
    <Head title="Admin Reports - Analytics & Export" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader
                title="Reports & Analytics"
                description="Generate comprehensive reports, analyze trends, and export data for clinic management and compliance."
            >
                <template #actions>
                    <button
                        type="button"
                        class="rounded-full bg-slate-600 px-4 py-2 text-sm font-semibold text-white mr-2"
                        @click="previewReport"
                        :disabled="generating"
                    >
                        {{ generating ? 'Generating...' : 'Preview Report' }}
                    </button>
                    <button
                        type="button"
                        class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white mr-2"
                        @click="exportPdf"
                    >
                        Export PDF
                    </button>
                    <button
                        type="button"
                        class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700"
                        @click="queuePdf"
                    >
                        Queue PDF
                    </button>
                </template>
            </PageHeader>
        </template>

        <!-- Summary Statistics -->
        <div class="grid gap-4 md:grid-cols-3">
            <StatCard label="Filtered Appointments" :value="summary.totalAppointments" hint="Matching current filters" />
            <StatCard label="Doctors Included" :value="summary.appointmentsPerDoctor.length" hint="With appointments in period" />
            <StatCard label="Date Range" :value="summary.monthlyStats.length" hint="Months covered" />
        </div>

        <!-- Advanced Filters -->
        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Report Filters</h3>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select v-model="query.status" class="w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Doctor ID</label>
                    <TextInput v-model="query.doctor_id" placeholder="Enter doctor ID" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">From Date</label>
                    <TextInput v-model="query.from" type="date" class="w-full" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">To Date</label>
                    <TextInput v-model="query.to" type="date" class="w-full" />
                </div>
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white" @click="applyFilters">
                    Apply Filters
                </button>
                <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="resetFilters">
                    Reset Filters
                </button>
            </div>
        </section>

        <!-- Data Preview Tables -->
        <div class="mt-6 grid gap-6 xl:grid-cols-[1.1fr,0.9fr]">
            <!-- Appointments per Doctor -->
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900 mb-4">Appointments by Doctor</h2>
                <div class="space-y-3">
                    <div v-for="item in summary.appointmentsPerDoctor" :key="item.doctor" class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                        <span class="text-slate-700 font-medium">{{ item.doctor }}</span>
                        <div class="text-right">
                            <span class="text-lg font-semibold text-slate-900">{{ item.total }}</span>
                            <span class="text-xs text-slate-500 ml-1">appointments</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Monthly Statistics -->
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900 mb-4">Monthly Breakdown</h2>
                <div class="space-y-3">
                    <div v-for="item in summary.monthlyStats" :key="item.month" class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                        <span class="text-slate-700 font-medium">{{ item.month }}</span>
                        <div class="text-right">
                            <span class="text-lg font-semibold text-slate-900">{{ item.total }}</span>
                            <span class="text-xs text-slate-500 ml-1">appointments</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Detailed Appointments Table -->
        <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900 mb-4">Detailed Appointment Records</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b border-slate-200">
                            <tr>
                                <th class="pb-3 text-left font-semibold text-slate-700">Doctor</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Patient</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Schedule</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Status</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Reason</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Symptoms</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="appointment in appointments" :key="appointment.id" class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="py-4">
                                    <div class="flex items-center">
                                        <Avatar :name="appointment.doctor.user.name" variant="doctor" size="md" />
                                        <div class="ml-4">
                                            <p class="font-semibold text-slate-900">{{ appointment.doctor.user.name }}</p>
                                            <p class="text-sm text-slate-500">{{ appointment.doctor.specialization }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center">
                                        <Avatar :name="appointment.patient.user.name" variant="patient" size="md" />
                                        <div class="ml-4">
                                            <p class="font-medium text-slate-800">{{ appointment.patient.user.name }}</p>
                                            <p class="text-sm text-slate-500">{{ appointment.patient.user.email }}</p>
                                        </div>
                                    </div>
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
                                <td class="py-4 text-slate-600 max-w-xs truncate">
                                    {{ appointment.reason }}
                                </td>
                                <td class="py-4 text-slate-600 max-w-xs truncate">
                                    {{ appointment.symptoms || 'N/A' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="appointments.length === 0" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-slate-900">No appointments found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters to see more data.</p>
                </div>
            </div>
        </section>

        <!-- Report Preview Modal -->
        <Modal :show="showPreviewModal" max-width="4xl" @close="showPreviewModal = false">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900 mb-4">Report Preview</h2>

                <div v-if="previewData" class="space-y-6">
                    <!-- Preview Header -->
                    <div class="border-b border-slate-200 pb-4">
                        <h3 class="text-lg font-semibold text-slate-900">Clinic Appointment Report</h3>
                        <p class="text-sm text-slate-600">Generated on {{ new Date().toLocaleString() }}</p>
                        <div class="mt-2 grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium">Total Appointments:</span> {{ previewData.totalAppointments }}
                            </div>
                            <div>
                                <span class="font-medium">Date Range:</span> {{ query.from || 'All' }} to {{ query.to || 'All' }}
                            </div>
                        </div>
                    </div>

                    <!-- Preview Content -->
                    <div class="max-h-96 overflow-y-auto">
                        <table class="min-w-full text-xs border border-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="border border-slate-200 px-2 py-1 text-left font-semibold">Doctor</th>
                                    <th class="border border-slate-200 px-2 py-1 text-left font-semibold">Patient</th>
                                    <th class="border border-slate-200 px-2 py-1 text-left font-semibold">Date</th>
                                    <th class="border border-slate-200 px-2 py-1 text-left font-semibold">Status</th>
                                    <th class="border border-slate-200 px-2 py-1 text-left font-semibold">Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="appointment in previewData.appointments.slice(0, 10)" :key="appointment.id">
                                    <td class="border border-slate-200 px-2 py-1">
                                        <div class="flex items-center">
                                            <Avatar :name="appointment.doctor.user.name" variant="doctor" size="sm" />
                                            <span class="ml-2 truncate">{{ appointment.doctor.user.name }}</span>
                                        </div>
                                    </td>
                                    <td class="border border-slate-200 px-2 py-1">
                                        <div class="flex items-center">
                                            <Avatar :name="appointment.patient.user.name" variant="patient" size="sm" />
                                            <span class="ml-2 truncate">{{ appointment.patient.user.name }}</span>
                                        </div>
                                    </td>
                                    <td class="border border-slate-200 px-2 py-1">{{ new Date(appointment.appointment_date).toLocaleDateString() }}</td>
                                    <td class="border border-slate-200 px-2 py-1">{{ appointment.status }}</td>
                                    <td class="border border-slate-200 px-2 py-1">{{ appointment.reason }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <p v-if="previewData.appointments.length > 10" class="text-sm text-slate-500 mt-2">
                            Showing first 10 of {{ previewData.appointments.length }} appointments
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="showPreviewModal = false">
                        Close Preview
                    </button>
                    <PrimaryButton @click="exportPdf">
                        Export Full PDF
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
