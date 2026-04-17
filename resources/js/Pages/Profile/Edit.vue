<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PageHeader from '@/Components/PageHeader.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    profile: Object,
});

const page = usePage();

const form = useForm({
    name: props.profile.user.name ?? '',
    email: props.profile.user.email ?? '',
    phone: props.profile.user.phone ?? '',
    avatar: null,
    address: props.profile.patient?.address ?? '',
    gender: props.profile.patient?.gender ?? '',
    date_of_birth: props.profile.patient?.date_of_birth ?? '',
    emergency_contact: props.profile.patient?.emergency_contact ?? '',
    specialization: props.profile.doctor?.specialization ?? '',
    license_number: props.profile.doctor?.license_number ?? '',
    bio: props.profile.doctor?.bio ?? '',
    consultation_fee: props.profile.doctor?.consultation_fee ?? '',
    available_from: props.profile.doctor?.available_from ?? '',
    available_to: props.profile.doctor?.available_to ?? '',
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const userRole = page.props.auth.user.role;

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'patch',
    })).post(route('profile.update'), {
        forceFormData: true,
    });
};

const updatePassword = () => {
    passwordForm.put(route('password.update'), {
        onSuccess: () => passwordForm.reset(),
    });
};

const onAvatarChange = (event) => {
    form.avatar = event.target.files[0];
};
</script>

<template>
    <Head title="Profile" />

    <AuthenticatedLayout>
        <template #header>
            <PageHeader
                title="Profile settings"
                description="Update your account, role-specific details, and profile image used across the clinic system."
            />
        </template>

        <div class="grid gap-6 lg:grid-cols-[1.5fr,1fr]">
            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Personal information</h2>
                <form class="mt-5 space-y-4" @submit.prevent="submit">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <InputLabel for="name" value="Full name" />
                            <TextInput id="name" class="mt-1 block w-full" v-model="form.name" />
                            <InputError class="mt-2" :message="form.errors.name" />
                        </div>
                        <div>
                            <InputLabel for="email" value="Email" />
                            <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" />
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <InputLabel for="phone" value="Phone" />
                            <TextInput id="phone" class="mt-1 block w-full" v-model="form.phone" />
                            <InputError class="mt-2" :message="form.errors.phone" />
                        </div>
                        <div>
                            <InputLabel for="avatar" value="Profile image" />
                            <input id="avatar" type="file" class="mt-1 block w-full text-sm" @change="onAvatarChange" />
                            <InputError class="mt-2" :message="form.errors.avatar" />
                        </div>
                    </div>

                    <template v-if="userRole === 'patient'">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <InputLabel for="gender" value="Gender" />
                                <select id="gender" v-model="form.gender" class="mt-1 block w-full rounded-xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                                    <option value="">Select gender</option>
                                    <option value="Female">Female</option>
                                    <option value="Male">Male</option>
                                    <option value="Other">Other</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.gender" />
                            </div>
                            <div>
                                <InputLabel for="date_of_birth" value="Date of birth" />
                                <TextInput id="date_of_birth" type="date" class="mt-1 block w-full" v-model="form.date_of_birth" />
                                <InputError class="mt-2" :message="form.errors.date_of_birth" />
                            </div>
                        </div>
                        <div>
                            <InputLabel for="address" value="Address" />
                            <textarea id="address" v-model="form.address" rows="3" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                            <InputError class="mt-2" :message="form.errors.address" />
                        </div>
                        <div>
                            <InputLabel for="emergency_contact" value="Emergency contact" />
                            <TextInput id="emergency_contact" class="mt-1 block w-full" v-model="form.emergency_contact" />
                            <InputError class="mt-2" :message="form.errors.emergency_contact" />
                        </div>
                    </template>

                    <template v-if="userRole === 'doctor'">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <InputLabel for="specialization" value="Specialization" />
                                <TextInput id="specialization" class="mt-1 block w-full" v-model="form.specialization" />
                                <InputError class="mt-2" :message="form.errors.specialization" />
                            </div>
                            <div>
                                <InputLabel for="license_number" value="License number" />
                                <TextInput id="license_number" class="mt-1 block w-full" v-model="form.license_number" />
                                <InputError class="mt-2" :message="form.errors.license_number" />
                            </div>
                        </div>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <InputLabel for="consultation_fee" value="Consultation fee" />
                                <TextInput id="consultation_fee" class="mt-1 block w-full" v-model="form.consultation_fee" />
                            </div>
                            <div>
                                <InputLabel for="available_from" value="Available from" />
                                <TextInput id="available_from" type="time" class="mt-1 block w-full" v-model="form.available_from" />
                            </div>
                            <div>
                                <InputLabel for="available_to" value="Available to" />
                                <TextInput id="available_to" type="time" class="mt-1 block w-full" v-model="form.available_to" />
                            </div>
                        </div>
                        <div>
                            <InputLabel for="bio" value="Professional bio" />
                            <textarea id="bio" v-model="form.bio" rows="4" class="mt-1 block w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500"></textarea>
                        </div>
                    </template>

                    <PrimaryButton :disabled="form.processing">Save changes</PrimaryButton>
                </form>
            </section>

            <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Change password</h2>
                <form class="mt-5 space-y-4" @submit.prevent="updatePassword">
                    <div>
                        <InputLabel for="current_password" value="Current password" />
                        <TextInput id="current_password" type="password" class="mt-1 block w-full" v-model="passwordForm.current_password" />
                        <InputError class="mt-2" :message="passwordForm.errors.current_password" />
                    </div>
                    <div>
                        <InputLabel for="password" value="New password" />
                        <TextInput id="password" type="password" class="mt-1 block w-full" v-model="passwordForm.password" />
                        <InputError class="mt-2" :message="passwordForm.errors.password" />
                    </div>
                    <div>
                        <InputLabel for="password_confirmation" value="Confirm password" />
                        <TextInput id="password_confirmation" type="password" class="mt-1 block w-full" v-model="passwordForm.password_confirmation" />
                    </div>
                    <PrimaryButton :disabled="passwordForm.processing">Update password</PrimaryButton>
                </form>
            </section>
        </div>
    </AuthenticatedLayout>
</template>
