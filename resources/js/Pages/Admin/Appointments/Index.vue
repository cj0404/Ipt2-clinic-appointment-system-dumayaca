<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
// import AdminLayout from '@/Layouts/AdminLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import StatCard from '@/Components/StatCard.vue';
import TextInput from '@/Components/TextInput.vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Avatar from '@/Components/Avatar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    filters: Object,
    appointments: Object,
    doctors: Array,
    patients: Array,
    stats: Object,
});

const query = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    doctor_id: props.filters.doctor_id ?? '',
    patient_id: props.filters.patient_id ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});

const showStatusModal = ref(false);
const processing = ref(false);
const selectedAppointmentId = ref(null);
const statusErrors = ref({});

const statusForm = reactive({
    status: 'pending',
    notes: '',
});

const applyFilters = () => {
    router.get(route('admin.appointments.index'), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilters = () => {
    query.search = '';
    query.status = '';
    query.doctor_id = '';
    query.patient_id = '';
    query.from = '';
    query.to = '';
    applyFilters();
};

const openStatusModal = (appointment) => {
    selectedAppointmentId.value = appointment.id;
    statusForm.status = appointment.status;
    statusForm.notes = appointment.notes ?? '';
    statusErrors.value = {};
    showStatusModal.value = true;
};

const submitStatus = async () => {
    processing.value = true;
    statusErrors.value = {};

    try {
        await axios.patch(route('appointments.update', selectedAppointmentId.value), statusForm);
        showStatusModal.value = false;
        router.reload({ only: ['appointments', 'stats', 'flash'] });
    } catch (error) {
        statusErrors.value = error.response?.data?.errors ?? {};
    } finally {
        processing.value = false;
    }
};

const deleteAppointment = async (id) => {
    if (!window.confirm('Are you sure you want to delete this appointment? This action cannot be undone.')) {
        return;
    }

    try {
        await axios.delete(route('appointments.destroy', id));
        router.reload({ only: ['appointments', 'stats', 'flash'] });
    } catch (error) {
        // Handle error
    }
};

const getStatusColor = (status) => {
    const colors = {
        pending: 'bg-yellow-100 text-yellow-800',
        confirmed: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800',
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
};
</script>

<template>
    <Head title="Admin - Appointments Management" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader
                title="Appointments Management"
                description="Oversee all clinic appointments, update statuses, and manage the appointment lifecycle."
            >
                <template #actions>
                    <Link :href="route('admin.dashboard')" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">
                        Back to Dashboard
                    </Link>
                </template>
            </PageHeader>
        </template>

        <!-- Statistics Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <StatCard label="Total Appointments" :value="stats.total" />
            <StatCard label="Pending" :value="stats.pending" />
            <StatCard label="Confirmed" :value="stats.confirmed" />
            <StatCard label="Completed" :value="stats.completed" />
        </div>

        <!-- Filters Section -->
        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900 mb-4">Filter Appointments</h3>
            <div class="grid gap-4 md:grid-cols-3 lg:grid-cols-6">
                <TextInput v-model="query.search" placeholder="Search doctor/patient/reason" />
                <select v-model="query.status" class="rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <select v-model="query.doctor_id" class="rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">All Doctors</option>
                    <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                        {{ doctor.user.name }}
                    </option>
                </select>
                <select v-model="query.patient_id" class="rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">All Patients</option>
                    <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                        {{ patient.user.name }}
                    </option>
                </select>
                <TextInput v-model="query.from" type="date" placeholder="From Date" />
                <TextInput v-model="query.to" type="date" placeholder="To Date" />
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

        <!-- Appointments Table -->
        <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-slate-900 mb-4">All Appointments</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="border-b border-slate-200">
                            <tr>
                                <th class="pb-3 text-left font-semibold text-slate-700">Doctor</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Patient</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Schedule</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Reason</th>
                                <th class="pb-3 text-left font-semibold text-slate-700">Status</th>
                                <th class="pb-3 text-right font-semibold text-slate-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="appointment in appointments.data" :key="appointment.id" class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="py-4">
                                    <div class="flex items-center">
                                        <Avatar :name="appointment.doctor.user.name" variant="doctor" size="md" />
                                        <div class="ml-4">
                                            <p class="font-semibold text-slate-900">{{ appointment.doctor?.user?.name ?? 'Unknown Doctor' }}</p>
                                            <p class="text-sm text-slate-500">{{ appointment.doctor.specialization }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <div class="flex items-center">
                                        <Avatar :name="appointment.doctor?.user?.name ?? 'Unknown Doctor'" variant="doctor" size="md" />
                                        <div class="ml-4">
                                            <p class="font-medium text-slate-800">{{ appointment.patient?.user?.name ?? 'Unknown Patient' }}</p>
                                            <p class="text-sm text-slate-500">{{ appointment.patient?.user?.email ?? '—' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 text-slate-600">
                                    {{ new Date(appointment.appointment_date).toLocaleString() }}
                                </td>
                                <td class="py-4 text-slate-600 max-w-xs truncate">
                                    {{ appointment.reason }}
                                </td>
                                <td class="py-4">
                                    <span :class="['inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium', getStatusColor(appointment.status)]">
                                        {{ appointment.status.charAt(0).toUpperCase() + appointment.status.slice(1) }}
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <Link :href="route('admin.appointments.show', appointment.id)" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            View Details
                                        </Link>
                                        <button
                                            type="button"
                                            class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100"
                                            @click="openStatusModal(appointment)"
                                        >
                                            Update Status
                                        </button>
                                        <button
                                            type="button"
                                            class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100"
                                            @click="deleteAppointment(appointment.id)"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="appointments.data.length === 0" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-slate-900">No appointments found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                </div>
            </div>
        </section>

        <!-- Status Update Modal -->
        <Modal :show="showStatusModal" max-width="md" @close="showStatusModal = false">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900">Update Appointment Status</h2>
                <div class="mt-5">
                    <InputLabel value="Status" />
                    <select v-model="statusForm.status" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <InputError class="mt-2" :message="statusErrors.status?.[0]" />
                </div>
                <div class="mt-4">
                    <InputLabel value="Notes (Optional)" />
                    <textarea v-model="statusForm.notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                    <InputError class="mt-2" :message="statusErrors.notes?.[0]" />
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="showStatusModal = false">
                        Cancel
                    </button>
                    <PrimaryButton :disabled="processing" @click="submitStatus">
                        Update Status
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>