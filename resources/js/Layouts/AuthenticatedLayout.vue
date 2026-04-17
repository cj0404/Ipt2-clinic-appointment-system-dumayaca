<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import FlashBanner from '@/Components/FlashBanner.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const showingNavigationDropdown = ref(false);

const authUser = computed(() => page.props.auth.user);
const role = computed(() => authUser.value?.role);

const dashboardRoute = computed(() => {
    if (role.value === 'admin') {
        return 'admin.dashboard';
    }

    if (role.value === 'doctor') {
        return 'doctor.dashboard';
    }

    return 'patient.dashboard';
});
</script>

<template>
    <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.12),_transparent_28%),linear-gradient(180deg,_#f8fbff_0%,_#eef4ff_100%)]">
        <nav class="sticky top-0 z-30 border-b border-white/70 bg-white/80 backdrop-blur-xl">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-18 justify-between gap-4">
                    <div class="flex items-center gap-8">
                        <Link :href="route(dashboardRoute)">
                            <div class="flex items-center gap-3">
                                <ApplicationLogo class="h-10 w-10 fill-current text-sky-600" />
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Clinic Appointment</p>
                                    <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Operations Hub</p>
                                </div>
                            </div>
                        </Link>

                        <div class="hidden items-center gap-2 md:flex">
                            <NavLink :href="route(dashboardRoute)" :active="route().current(dashboardRoute)">
                                Dashboard
                            </NavLink>
                            <NavLink :href="route('appointments.index')" :active="route().current('appointments.*')">
                                Appointments
                            </NavLink>
                            <NavLink
                                v-if="role === 'admin'"
                                :href="route('admin.doctors.index')"
                                :active="route().current('admin.doctors.*')"
                            >
                                Doctors
                            </NavLink>
                            <NavLink
                                v-if="role === 'admin'"
                                :href="route('admin.patients.index')"
                                :active="route().current('admin.patients.*')"
                            >
                                Patients
                            </NavLink>
                            <NavLink
                                v-if="role === 'admin'"
                                :href="route('admin.users.index')"
                                :active="route().current('admin.users.*')"
                            >
                                Users
                            </NavLink>
                            <NavLink
                                v-if="role === 'admin'"
                                :href="route('admin.reports.index')"
                                :active="route().current('admin.reports.*')"
                            >
                                Reports
                            </NavLink>
                        </div>
                    </div>

                    <div class="hidden items-center md:flex">
                        <Dropdown align="right" width="56">
                            <template #trigger>
                                <button class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm text-slate-600 shadow-sm">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-sky-100 text-sm font-semibold text-sky-700">
                                        {{ authUser.name?.charAt(0) }}
                                    </span>
                                    <span class="text-left">
                                        <span class="block font-semibold text-slate-900">{{ authUser.name }}</span>
                                        <span class="block text-xs uppercase tracking-[0.2em] text-slate-400">{{ role }}</span>
                                    </span>
                                </button>
                            </template>

                            <template #content>
                                <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                                <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                            </template>
                        </Dropdown>
                    </div>

                    <div class="flex items-center md:hidden">
                        <button
                            type="button"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white p-2 text-slate-500"
                            @click="showingNavigationDropdown = !showingNavigationDropdown"
                        >
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path
                                    :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"
                                />
                                <path
                                    :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div
                :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }"
                class="border-t border-slate-200 bg-white md:hidden"
            >
                <div class="space-y-1 px-4 py-4">
                    <ResponsiveNavLink :href="route(dashboardRoute)" :active="route().current(dashboardRoute)">Dashboard</ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('appointments.index')" :active="route().current('appointments.*')">Appointments</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="role === 'admin'" :href="route('admin.doctors.index')" :active="route().current('admin.doctors.*')">Doctors</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="role === 'admin'" :href="route('admin.patients.index')" :active="route().current('admin.patients.*')">Patients</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="role === 'admin'" :href="route('admin.users.index')" :active="route().current('admin.users.*')">Users</ResponsiveNavLink>
                    <ResponsiveNavLink v-if="role === 'admin'" :href="route('admin.reports.index')" :active="route().current('admin.reports.*')">Reports</ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('profile.edit')">Profile</ResponsiveNavLink>
                    <ResponsiveNavLink :href="route('logout')" method="post" as="button">Log Out</ResponsiveNavLink>
                </div>
            </div>
        </nav>

        <div class="py-8">
            <FlashBanner />

            <header v-if="$slots.header" class="mx-auto mb-6 max-w-7xl px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </header>

            <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <slot />
            </main>
        </div>
    </div>
</template>
