<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';
import PageHeader from '@/Components/PageHeader.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Avatar from '@/Components/Avatar.vue';
import axios from 'axios';
import { Head, router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';

const props = defineProps({
    filters: Object,
    patients: Array,
});

const query = reactive({
    search: props.filters.search ?? '',
});

const showModal = ref(false);
const processing = ref(false);
const editingPatient = ref(null);
const errors = ref({});
const form = reactive({
    name: '',
    email: '',
    password: '',
    phone: '',
    gender: '',
    date_of_birth: '',
    emergency_contact: '',
    address: '',
    profile_photo: null,
});

const applyFilters = () => {
    router.get(route('admin.patients.index'), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const openCreate = () => {
    editingPatient.value = null;
    Object.assign(form, {
        name: '',
        email: '',
        password: '',
        phone: '',
        gender: '',
        date_of_birth: '',
        emergency_contact: '',
        address: '',
        profile_photo: null,
    });
    errors.value = {};
    showModal.value = true;
};

const openEdit = (patient) => {
    editingPatient.value = patient;
    Object.assign(form, {
        name: patient.user.name,
        email: patient.user.email,
        password: '',
        phone: patient.phone ?? '',
        gender: patient.gender ?? '',
        date_of_birth: patient.date_of_birth ?? '',
        emergency_contact: patient.emergency_contact ?? '',
        address: patient.address ?? '',
        profile_photo: null,
    });
    errors.value = {};
    showModal.value = true;
};

const submit = async () => {
    processing.value = true;
    errors.value = {};

    const payload = new FormData();
    Object.entries(form).forEach(([key, value]) => {
        if (value !== null && value !== '') {
            payload.append(key, value);
        }
    });

    try {
        if (editingPatient.value) {
            payload.append('_method', 'PATCH');
            await axios.post(route('admin.patients.update', editingPatient.value.id), payload);
        } else {
            await axios.post(route('admin.patients.store'), payload);
        }

        showModal.value = false;
        router.reload({ only: ['patients', 'flash'] });
    } catch (error) {
        errors.value = error.response?.data?.errors ?? {};
    } finally {
        processing.value = false;
    }
};

const removePatient = async (patientId) => {
    if (!window.confirm('Delete this patient profile?')) {
        return;
    }

    await axios.delete(route('admin.patients.destroy', patientId));
    router.reload({ only: ['patients', 'flash'] });
};
</script>

<template>
    <Head title="Patients" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader title="Patient management" description="Manage patient records, contact details, uploads, and supporting information.">
                <template #actions>
                    <button type="button" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate">
                        Add patient
                    </button>
                </template>
            </PageHeader>
        </template>

        <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row">
                <TextInput v-model="query.search" class="w-full" placeholder="Search patient by name or contact" />
                <button type="button" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white" @click="applyFilters">Search</button>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-slate-400">
                        <tr>
                            <th class="pb-3">Patient</th>
                            <th class="pb-3">Phone</th>
                            <th class="pb-3">Gender</th>
                            <th class="pb-3">Emergency contact</th>
                            <th class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="patient in patients" :key="patient.id" class="border-t border-slate-100">
                            <td class="py-4">
                                <div class="flex items-center">
                                    <Avatar :name="patient.user.name" variant="patient" size="md" />
                                    <div class="ml-4">
                                        <p class="font-semibold text-slate-900">{{ patient.user.name }}</p>
                                        <p class="text-slate-500">{{ patient.user.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-slate-600">{{ patient.phone || 'N/A' }}</td>
                            <td class="py-4 text-slate-600">{{ patient.gender || 'N/A' }}</td>
                            <td class="py-4 text-slate-600">{{ patient.emergency_contact || 'N/A' }}</td>
                            <td class="py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700" @click="openEdit(patient)">Edit</button>
                                    <button type="button" class="rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700" @click="removePatient(patient.id)">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <Modal :show="showModal" max-width="2xl" @close="showModal = false">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900">{{ editingPatient ? 'Edit patient' : 'Add patient' }}</h2>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <div>
                        <InputLabel value="Name" />
                        <TextInput v-model="form.name" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="errors.name?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="Email" />
                        <TextInput v-model="form.email" type="email" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="errors.email?.[0]" />
                    </div>
                    <div v-if="!editingPatient">
                        <InputLabel value="Temporary password" />
                        <TextInput v-model="form.password" type="text" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="errors.password?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="Phone" />
                        <TextInput v-model="form.phone" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Gender" />
                        <select v-model="form.gender" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                            <option value="">Select gender</option>
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <InputLabel value="Date of birth" />
                        <TextInput v-model="form.date_of_birth" type="date" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Emergency contact" />
                        <TextInput v-model="form.emergency_contact" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Profile photo" />
                        <input type="file" class="mt-1 block w-full text-sm" @change="form.profile_photo = $event.target.files[0]" />
                    </div>
                    <div class="md:col-span-2">
                        <InputLabel value="Address" />
                        <textarea v-model="form.address" rows="4" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="showModal = false">Cancel</button>
                    <PrimaryButton :disabled="processing" @click="submit">{{ editingPatient ? 'Update patient' : 'Create patient' }}</PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
