<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import PageHeader from '@/Components/PageHeader.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import StatCard from '@/Components/StatCard.vue';
import TextInput from '@/Components/TextInput.vue';
import axios from 'axios';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, reactive, ref } from 'vue';

const props = defineProps({
    filters: Object,
    appointments: Array,
    doctors: Array,
    patients: Array,
    stats: Object,
    can: Object,
});

const page = usePage();
const userRole = computed(() => page.props.auth.user.role);

const query = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    doctor_id: props.filters.doctor_id ?? '',
    from: props.filters.from ?? '',
    to: props.filters.to ?? '',
});

const showCreateModal = ref(false);
const showStatusModal = ref(false);
const processing = ref(false);
const selectedAppointmentId = ref(null);
const createErrors = ref({});
const statusErrors = ref({});

const createForm = reactive({
    doctor_id: '',
    patient_id: '',
    appointment_date: '',
    reason: '',
    symptoms: '',
    notes: '',
});

const statusForm = reactive({
    status: 'pending',
    notes: '',
    appointment_date: '',
    doctor_id: '',
    reason: '',
    symptoms: '',
});

const applyFilters = () => {
    router.get(route('appointments.index'), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilters = () => {
    query.search = '';
    query.status = '';
    query.doctor_id = '';
    query.from = '';
    query.to = '';
    applyFilters();
};

const resetCreateForm = () => {
    createForm.doctor_id = '';
    createForm.patient_id = '';
    createForm.appointment_date = '';
    createForm.reason = '';
    createForm.symptoms = '';
    createForm.notes = '';
    createErrors.value = {};
};

const openStatusModal = (appointment) => {
    selectedAppointmentId.value = appointment.id;
    statusForm.status = appointment.status;
    statusForm.notes = appointment.notes ?? '';
    statusForm.appointment_date = appointment.appointment_date.slice(0, 16);
    statusForm.doctor_id = String(appointment.doctor_id ?? '');
    statusForm.reason = appointment.reason;
    statusForm.symptoms = appointment.symptoms ?? '';
    statusErrors.value = {};
    showStatusModal.value = true;
};

const submitCreate = async () => {
    processing.value = true;
    createErrors.value = {};

    try {
        await axios.post(route('appointments.store'), createForm);
        showCreateModal.value = false;
        resetCreateForm();
        router.reload({ only: ['appointments', 'stats', 'flash'] });
    } catch (error) {
        createErrors.value = error.response?.data?.errors ?? {};
    } finally {
        processing.value = false;
    }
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

const removeAppointment = async (id) => {
    if (!window.confirm('Delete this appointment?')) {
        return;
    }

    await axios.delete(route('appointments.destroy', id));
    router.reload({ only: ['appointments', 'stats', 'flash'] });
};

const confirmAppointment = async (id) => {
    await axios.patch(route('appointments.update', id), {
        status: 'confirmed'
    });

    router.reload({ only: ['appointments', 'stats', 'flash'] });
};
</script>

<template>
    <Head title="Appointments" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader
                title="Appointments"
                description="Search, filter, book, and update clinic appointments with a fast role-aware workflow."
            >
                <template #actions>
                    <button
                        v-if="can.create"
                        type="button"
                        class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white"
                        @click="showCreateModal = true"
                    >
                        New appointment
                    </button>
                </template>
            </PageHeader>
        </template>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <StatCard label="Total" :value="stats.total" />
            <StatCard label="Pending" :value="stats.pending" />
            <StatCard label="Confirmed" :value="stats.confirmed" />
            <StatCard label="Completed" :value="stats.completed" />
        </div>

        <section class="mt-6 rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 lg:grid-cols-5">
                <TextInput v-model="query.search" placeholder="Search doctor, patient, or reason" />
                <select v-model="query.status" class="rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">All statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <select v-model="query.doctor_id" class="rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                    <option value="">All doctors</option>
                    <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                        {{ doctor.user.name }}
                    </option>
                </select>
                <TextInput v-model="query.from" type="date" />
                <TextInput v-model="query.to" type="date" />
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white" @click="applyFilters">
                    Apply filters
                </button>
                <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="resetFilters">
                    Reset
                </button>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-slate-400">
                        <tr>
                            <th class="pb-3">Doctor</th>
                            <th class="pb-3">Patient</th>
                            <th class="pb-3">Schedule</th>
                            <th class="pb-3">Reason</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="appointment in appointments" :key="appointment.id" class="border-t border-slate-100">
                            <td class="py-4">
                                <p class="font-semibold text-slate-900">{{ appointment.doctor.user.name }}</p>
                                <p class="text-slate-500">{{ appointment.doctor.specialization }}</p>
                            </td>
                            <td class="py-4">
                                <p class="font-medium text-slate-700">{{ appointment.patient.user.name }}</p>
                                <p class="text-slate-500">{{ appointment.patient.user.email }}</p>
                            </td>
                            <td class="py-4 text-slate-600">{{ new Date(appointment.appointment_date).toLocaleString() }}</td>
                            <td class="py-4 text-slate-600">{{ appointment.reason }}</td>
                            <td class="py-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-700">{{ appointment.status }}</span>
                            </td>
                            <td class="py-4 text-right">
                                <div class="flex justify-end gap-2">

    <!-- View -->
    <Link
        :href="route('appointments.show', appointment.id)"
        class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700"
    >
        View
    </Link>

    <!-- Confirm button (Doctor only if Pending) -->
    <button
        v-if="userRole === 'doctor' && appointment.status === 'pending'"
        type="button"
        class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700"
        @click="confirmAppointment(appointment.id)"
    >
        Confirm
    </button>

    <!-- Edit -->
    <button
        v-if="can.manageStatus"
        type="button"
        class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700"
        @click="openStatusModal(appointment)"
    >
        Edit
    </button>

    <!-- Delete -->
    <button
        v-if="userRole === 'admin' || userRole === 'patient'"
        type="button"
        class="rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700"
        @click="removeAppointment(appointment.id)"
    >
        Delete
    </button>

</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <Modal :show="showCreateModal" max-width="2xl" @close="showCreateModal = false">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900">Book appointment</h2>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div>
                        <InputLabel value="Doctor" />
                        <select v-model="createForm.doctor_id" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Select doctor</option>
                            <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                {{ doctor.user.name }} - {{ doctor.specialization }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="createErrors.doctor_id?.[0]" />
                    </div>
                    <div v-if="userRole === 'admin'">
                        <InputLabel value="Patient" />
                        <select v-model="createForm.patient_id" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Select patient</option>
                            <option v-for="patient in patients" :key="patient.id" :value="patient.id">
                                {{ patient.user.name }}
                            </option>
                        </select>
                        <InputError class="mt-2" :message="createErrors.patient_id?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="Schedule" />
                        <TextInput v-model="createForm.appointment_date" type="datetime-local" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="createErrors.appointment_date?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="Reason" />
                        <TextInput v-model="createForm.reason" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="createErrors.reason?.[0]" />
                    </div>
                </div>
                <div class="mt-4">
                    <InputLabel value="Symptoms" />
                    <textarea v-model="createForm.symptoms" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                    <InputError class="mt-2" :message="createErrors.symptoms?.[0]" />
                </div>
                <div class="mt-4">
                    <InputLabel value="Notes" />
                    <textarea v-model="createForm.notes" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="showCreateModal = false">
                        Cancel
                    </button>
                    <PrimaryButton :disabled="processing" @click="submitCreate">Save appointment</PrimaryButton>
                </div>
            </div>
        </Modal>

        <Modal :show="showStatusModal" max-width="2xl" @close="showStatusModal = false">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900">Update appointment</h2>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div>
                        <InputLabel value="Status" />
                        <select v-model="statusForm.status" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                        <InputError class="mt-2" :message="statusErrors.status?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="Schedule" />
                        <TextInput v-model="statusForm.appointment_date" type="datetime-local" class="mt-1 block w-full" />
                    </div>
                    <div class="md:col-span-2">
                        <InputLabel value="Reason" />
                        <TextInput v-model="statusForm.reason" class="mt-1 block w-full" />
                    </div>
                    <div class="md:col-span-2">
                        <InputLabel value="Symptoms" />
                        <textarea v-model="statusForm.symptoms" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <InputLabel value="Notes" />
                        <textarea v-model="statusForm.notes" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="showStatusModal = false">
                        Cancel
                    </button>
                    <PrimaryButton :disabled="processing" @click="submitStatus">Update appointment</PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
