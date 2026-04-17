<script setup>
import { ref, reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PageHeader from '@/Components/PageHeader.vue';
import FlashBanner from '@/Components/FlashBanner.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import InputError from '@/Components/InputError.vue';
import Modal from '@/Components/Modal.vue';
import Avatar from '@/Components/Avatar.vue';

const props = defineProps({
    filters: Object,
    users: Object,  // Now LengthAwarePaginator
    flash: Object,
});

const query = reactive({
    search: props.filters.search ?? '',
});

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showViewModal = ref(false);
const showDeleteModal = ref(false);
const selectedUser = ref(null);

const createForm = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'patient',
    phone: '',
});
const editForm = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'patient',
    phone: '',
});
const createErrors = ref({});
const editErrors = ref({});
const processing = ref(false);

const applyFilters = () => {
    router.get(route('admin.users.index'), query, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const openCreateModal = () => {
    Object.assign(createForm, {
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        role: 'patient',
        phone: '',
    });
    createErrors.value = {};
    showCreateModal.value = true;
};

const openEditModal = (user) => {
    Object.assign(editForm, {
        name: user.name,
        email: user.email,
        role: user.role,
        phone: user.phone || '',
    });
    editErrors.value = {};
    selectedUser.value = user;
    showEditModal.value = true;
};

const openViewModal = (user) => {
    selectedUser.value = user;
    showViewModal.value = true;
};

const openDeleteModal = (user) => {
    selectedUser.value = user;
    showDeleteModal.value = true;
};

const storeUser = async () => {
    processing.value = true;
    createErrors.value = {};
    try {
        await axios.post(route('admin.users.store'), createForm);
        router.reload({ only: ['users', 'flash'] });
        showCreateModal.value = false;
    } catch (error) {
        if (error.response?.status === 422) {
            createErrors.value = error.response.data.errors;
        }
    } finally {
        processing.value = false;
    }
};

const updateUser = async () => {
    if (!selectedUser.value) return;
    processing.value = true;
    editErrors.value = {};
    try {
        await axios.put(route('admin.users.update', selectedUser.value.id), editForm);
        router.reload({ only: ['users', 'flash'] });
        showEditModal.value = false;
    } catch (error) {
        if (error.response?.status === 422) {
            editErrors.value = error.response.data.errors;
        }
    } finally {
        processing.value = false;
    }
};

const viewUser = async () => {
    if (!selectedUser.value) return;
    try {
        const response = await axios.get(route('admin.users.show', selectedUser.value.id));
        selectedUser.value = response.data.user;
    } catch (error) {
        console.error('View error:', error);
    }
};

const deleteUser = async () => {
    if (!selectedUser.value?.id) return;
    try {
        await axios.delete(route('admin.users.destroy', selectedUser.value.id));
        router.reload({ only: ['users', 'flash'] });
    } catch (error) {
        console.error('Delete error:', error);
    } finally {
        showDeleteModal.value = false;
    }
};

const closeModal = (modal) => {
    if (modal === 'create') showCreateModal.value = false;
    if (modal === 'edit') showEditModal.value = false;
    if (modal === 'view') showViewModal.value = false;
    if (modal === 'delete') showDeleteModal.value = false;
};
</script>

<template>
    <Head title="Users" />

    <AuthenticatedLayout>
        <FlashBanner v-if="$page.props.flash" :flash="$page.props.flash" />
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <PageHeader title="Users Management" description="Manage clinic users (Doctors, Patients, Admins) with full CRUD operations." />
                </div>
                <PrimaryButton @click="openCreateModal">
                    + Add User
                </PrimaryButton>
            </div>
        </template>

        <section class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-sm">
            <!-- Search -->
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex flex-col gap-4 md:flex-row">
                    <TextInput v-model="query.search" class="w-full md:w-64" placeholder="Search by name or email..." />
                    <button 
                        type="button" 
                        class="rounded-full bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition-colors" 
                        @click="applyFilters"
                    >
                        Search
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="mt-8 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">User</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Phone</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Created</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <tr v-for="user in users.data" :key="user.id">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <Avatar :name="user.name" size="md" />
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-slate-900">{{ user.name }}</div>
                                        <div class="text-sm text-slate-500">{{ user.email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ user.phone || '-' }}</td>
                            <td class="px-6 py-4">
                                <span :class="{
                                    'bg-emerald-100 text-emerald-800': user.role === 'admin',
                                    'bg-blue-100 text-blue-800': user.role === 'doctor',
                                    'bg-indigo-100 text-indigo-800': user.role === 'patient'
                                }" 
                                class="inline-flex px-3 py-1 rounded-full text-xs font-semibold uppercase">
                                    {{ user.role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ new Date(user.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button 
                                        type="button"
                                        class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100" 
                                        @click="openViewModal(user)"
                                    >
                                        View
                                    </button>
                                    <button 
                                        type="button"
                                        class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100" 
                                        @click="openEditModal(user)"
                                    >
                                        Edit
                                    </button>
                                    <button 
                                        type="button"
                                        class="rounded-full bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100" 
                                        @click="openDeleteModal(user)"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination removed per feedback -->
            </div>
        </section>

        <!-- Create Modal -->
        <Modal :show="showCreateModal" max-width="2xl">
            <form @submit.prevent="storeUser">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-slate-900 mb-6">Create New User</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="name" value="Name" />
                            <TextInput 
                                id="name" 
                                v-model="createForm.name" 
                                class="mt-1 block w-full" 
                                required 
                                autofocus 
                            />
                            <InputError v-if="createErrors.name" :message="createErrors.name" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="email" value="Email" />
                            <TextInput 
                                id="email" 
                                type="email" 
                                v-model="createForm.email" 
                                class="mt-1 block w-full" 
                                required 
                            />
                            <InputError v-if="createErrors.email" :message="createErrors.email" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="role" value="Role" />
                            <select 
                                id="role" 
                                v-model="createForm.role" 
                                class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                                required
                            >
                                <option value="admin">Admin</option>
                                <option value="doctor">Doctor</option>
                                <option value="patient">Patient</option>
                            </select>
                            <InputError v-if="createErrors.role" :message="createErrors.role" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="phone" value="Phone" />
                            <TextInput 
                                id="phone" 
                                v-model="createForm.phone" 
                                class="mt-1 block w-full" 
                            />
                            <InputError v-if="createErrors.phone" :message="createErrors.phone" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="password" value="Password" />
                            <TextInput 
                                id="password" 
                                type="password" 
                                v-model="createForm.password" 
                                class="mt-1 block w-full" 
                                required 
                            />
                            <InputError v-if="createErrors.password" :message="createErrors.password" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="password_confirmation" value="Confirm Password" />
                            <TextInput 
                                id="password_confirmation" 
                                type="password" 
                                v-model="createForm.password_confirmation" 
                                class="mt-1 block w-full" 
                                required 
                            />
                        </div>
                    </div>
                </div>
                <div class="flex justify-end px-6 py-4 bg-slate-50 border-t border-slate-200 rounded-b-lg space-x-3">
                    <SecondaryButton @click="closeModal('create')">Cancel</SecondaryButton>
                    <PrimaryButton :disabled="processing" type="submit">
                        {{ processing ? 'Creating...' : 'Create User' }}
                    </PrimaryButton>
                </div>
            </form>
        </Modal>

        <!-- Edit Modal -->
        <Modal :show="showEditModal" max-width="2xl">
            <form @submit.prevent="updateUser">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-slate-900 mb-6">Edit {{ editForm.name }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <InputLabel for="edit_name" value="Name" />
                            <TextInput 
                                id="edit_name" 
                                v-model="editForm.name" 
                                class="mt-1 block w-full" 
                                required 
                            />
                            <InputError v-if="editErrors.name" :message="editErrors.name" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="edit_email" value="Email" />
                            <TextInput 
                                id="edit_email" 
                                type="email" 
                                v-model="editForm.email" 
                                class="mt-1 block w-full" 
                                required 
                            />
                            <InputError v-if="editErrors.email" :message="editErrors.email" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="edit_role" value="Role" />
                            <select 
                                id="edit_role" 
                                v-model="editForm.role" 
                                class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-sky-500 focus:ring-sky-500"
                            >
                                <option value="admin">Admin</option>
                                <option value="doctor">Doctor</option>
                                <option value="patient">Patient</option>
                            </select>
                            <InputError v-if="editErrors.role" :message="editErrors.role" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="edit_phone" value="Phone" />
                            <TextInput 
                                id="edit_phone" 
                                v-model="editForm.phone" 
                                class="mt-1 block w-full" 
                            />
                            <InputError v-if="editErrors.phone" :message="editErrors.phone" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="edit_password" value="Password (leave blank to keep current)" />
                            <TextInput 
                                id="edit_password" 
                                type="password" 
                                v-model="editForm.password" 
                                class="mt-1 block w-full" 
                                autocomplete="new-password"
                            />
                            <InputError v-if="editErrors.password" :message="editErrors.password" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel for="edit_password_confirmation" value="Confirm Password" />
                            <TextInput 
                                id="edit_password_confirmation" 
                                type="password" 
                                v-model="editForm.password_confirmation" 
                                class="mt-1 block w-full" 
                            />
                        </div>
                    </div>
                </div>
                <div class="flex justify-end px-6 py-4 bg-slate-50 border-t border-slate-200 rounded-b-lg space-x-3">
                    <SecondaryButton @click="closeModal('edit')">Cancel</SecondaryButton>
                    <PrimaryButton :disabled="processing" type="submit">
                        {{ processing ? 'Updating...' : 'Update User' }}
                    </PrimaryButton>
                </div>
            </form>
        </Modal>

        <!-- View Modal -->
        <Modal :show="showViewModal" max-width="2xl">
            <div class="p-6">
                <h2 class="text-xl font-bold text-slate-900 mb-6">User Details</h2>
                <div v-if="selectedUser" class="space-y-4">
                    <div class="flex items-center space-x-4">
                        <div class="h-16 w-16 rounded-full bg-gradient-to-r from-sky-400 to-blue-500 flex items-center justify-center text-white font-semibold text-lg">
                            {{ selectedUser.name.charAt(0).toUpperCase() }}
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">{{ selectedUser.name }}</h3>
                            <p class="text-slate-500">{{ selectedUser.email }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t">
                        <div>
                            <span class="text-sm font-medium text-slate-500">Phone:</span>
                            <p class="text-lg font-semibold">{{ selectedUser.phone || 'Not provided' }}</p>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-slate-500">Role:</span>
                            <span :class="{
                                'bg-emerald-100 text-emerald-800': selectedUser.role === 'admin',
                                'bg-blue-100 text-blue-800': selectedUser.role === 'doctor',
                                'bg-indigo-100 text-indigo-800': selectedUser.role === 'patient'
                            }" class="inline-flex px-3 py-1 rounded-full text-sm font-semibold uppercase ml-2">
                                {{ selectedUser.role }}
                            </span>
                        </div>
                        <div>
                            <span class="text-sm font-medium text-slate-500">Created:</span>
                            <p class="text-lg">{{ new Date(selectedUser.created_at).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' }) }}</p>
                        </div>
                        <div v-if="selectedUser.doctor">
                            <span class="text-sm font-medium text-slate-500">Specialty:</span>
                            <p class="text-lg">{{ selectedUser.doctor.specialization }}</p>
                        </div>
                        <div v-if="selectedUser.patient">
                            <span class="text-sm font-medium text-slate-500">Patient ID:</span>
                            <p class="text-lg">#{{ selectedUser.patient.id }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-end px-6 py-4 bg-slate-50 border-t border-slate-200 rounded-b-lg">
                <PrimaryButton @click="closeModal('view')">Close</PrimaryButton>
            </div>
        </Modal>

        <!-- Delete Confirmation Modal -->
        <Modal :show="showDeleteModal" max-width="md">
            <div class="p-6">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-rose-100">
                    <svg class="h-6 w-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h2 class="mt-4 text-xl font-bold text-slate-900">
                    Delete {{ selectedUser?.name }}
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Are you sure you want to delete this user? This action cannot be undone.
                </p>
            </div>
            <div class="bg-slate-50 px-6 py-4 rounded-b-lg">
                <div class="flex justify-end space-x-3">
                    <SecondaryButton @click="closeModal('delete')">Cancel</SecondaryButton>
                    <DangerButton :disabled="processing" @click="deleteUser">
                        {{ processing ? 'Deleting...' : 'Delete User' }}
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>


