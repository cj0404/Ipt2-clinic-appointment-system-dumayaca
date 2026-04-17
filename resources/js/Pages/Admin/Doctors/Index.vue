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
    doctors: Array,
});

const query = reactive({
    search: props.filters.search ?? '',
});

const showModal = ref(false);
const processing = ref(false);
const editingDoctor = ref(null);
const errors = ref({});
const form = reactive({
    name: '',
    email: '',
    password: '',
    phone: '',
    specialization: '',
    license_number: '',
    bio: '',
    consultation_fee: '',
    available_from: '',
    available_to: '',
    profile_photo: null,
});

const applyFilters = () => {
    router.get(route('admin.doctors.index'), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const openCreate = () => {
    editingDoctor.value = null;
    Object.assign(form, {
        name: '',
        email: '',
        password: '',
        phone: '',
        specialization: '',
        license_number: '',
        bio: '',
        consultation_fee: '',
        available_from: '',
        available_to: '',
        profile_photo: null,
    });
    errors.value = {};
    showModal.value = true;
};

const openEdit = (doctor) => {
    editingDoctor.value = doctor;
    Object.assign(form, {
        name: doctor.user.name,
        email: doctor.user.email,
        password: '',
        phone: doctor.phone ?? '',
        specialization: doctor.specialization ?? '',
        license_number: doctor.license_number ?? '',
        bio: doctor.bio ?? '',
        consultation_fee: doctor.consultation_fee ?? '',
        available_from: doctor.available_from ?? '',
        available_to: doctor.available_to ?? '',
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
        if (editingDoctor.value) {
            payload.append('_method', 'PATCH');
            await axios.post(route('admin.doctors.update', editingDoctor.value.id), payload);
        } else {
            await axios.post(route('admin.doctors.store'), payload);
        }

        showModal.value = false;
        router.reload({ only: ['doctors', 'flash'] });
    } catch (error) {
        errors.value = error.response?.data?.errors ?? {};
    } finally {
        processing.value = false;
    }
};

const removeDoctor = async (doctorId) => {
    if (!window.confirm('Delete this doctor profile?')) {
        return;
    }

    await axios.delete(route('admin.doctors.destroy', doctorId));
    router.reload({ only: ['doctors', 'flash'] });
};
</script>

<template>
    <Head title="Doctors" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader title="Doctor management" description="Create and maintain doctor profiles, specializations, schedules, and image uploads.">
                <template #actions>
                    <button type="button" class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white" @click="openCreate">
                        Add doctor
                    </button>
                </template>
            </PageHeader>
        </template>

        <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row">
                <TextInput v-model="query.search" class="w-full" placeholder="Search doctor or specialization" />
                <button type="button" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white" @click="applyFilters">Search</button>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-slate-400">
                        <tr>
                            <th class="pb-3">Doctor</th>
                            <th class="pb-3">Specialization</th>
                            <th class="pb-3">Schedule</th>
                            <th class="pb-3">Fee</th>
                            <th class="pb-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="doctor in doctors" :key="doctor.id" class="border-t border-slate-100">
                            <td class="py-4">
                                <div class="flex items-center">
                                    <Avatar :name="doctor.user.name" variant="doctor" size="md" />
                                    <div class="ml-4">
                                        <p class="font-semibold text-slate-900">{{ doctor.user.name }}</p>
                                        <p class="text-slate-500">{{ doctor.user.email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-slate-600">{{ doctor.specialization }}</td>
                            <td class="py-4 text-slate-600">{{ doctor.available_from || '--:--' }} to {{ doctor.available_to || '--:--' }}</td>
                            <td class="py-4 text-slate-600">{{ doctor.consultation_fee || 'N/A' }}</td>
                            <td class="py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button type="button" class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700" @click="openEdit(doctor)">Edit</button>
                                    <button type="button" class="rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700" @click="removeDoctor(doctor.id)">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <Modal :show="showModal" max-width="2xl" @close="showModal = false">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-slate-900">{{ editingDoctor ? 'Edit doctor' : 'Add doctor' }}</h2>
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
                    <div v-if="!editingDoctor">
                        <InputLabel value="Temporary password" />
                        <TextInput v-model="form.password" type="text" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="errors.password?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="Phone" />
                        <TextInput v-model="form.phone" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Specialization" />
                        <TextInput v-model="form.specialization" class="mt-1 block w-full" />
                        <InputError class="mt-2" :message="errors.specialization?.[0]" />
                    </div>
                    <div>
                        <InputLabel value="License number" />
                        <TextInput v-model="form.license_number" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Consultation fee" />
                        <TextInput v-model="form.consultation_fee" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Profile photo" />
                        <input type="file" class="mt-1 block w-full text-sm" @change="form.profile_photo = $event.target.files[0]" />
                    </div>
                    <div>
                        <InputLabel value="Available from" />
                        <TextInput v-model="form.available_from" type="time" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <InputLabel value="Available to" />
                        <TextInput v-model="form.available_to" type="time" class="mt-1 block w-full" />
                    </div>
                    <div class="md:col-span-2">
                        <InputLabel value="Bio" />
                        <textarea v-model="form.bio" rows="4" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="showModal = false">Cancel</button>
                    <PrimaryButton :disabled="processing" @click="submit">{{ editingDoctor ? 'Update doctor' : 'Create doctor' }}</PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
