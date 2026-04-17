<script setup>
import { computed, ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import FlashBanner from '@/Components/FlashBanner.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const sidebarOpen = ref(false);

const authUser = computed(() => page.props?.auth?.user ?? null);
</script>

<template>
    <div class="flex h-screen bg-slate-50">
        <!-- Sidebar -->
        <div
            :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen }"
            class="fixed inset-y-0 left-0 z-50 w-64 transform bg-white shadow-lg transition-transform duration-300 ease-in-out md:relative md:translate-x-0"
        >
            <div class="flex h-full flex-col">
                <!-- Logo -->
                <div class="flex h-16 items-center justify-center border-b border-slate-200 bg-white px-4">
                    <Link :href="route('admin.dashboard')" class="flex items-center gap-3">
                        <ApplicationLogo class="h-8 w-8 fill-current text-sky-600" />
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Clinic Admin</p>
                            <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Control Panel</p>
                        </div>
                    </Link>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 space-y-1 px-4 py-6">
                    <Link
                        :href="route('admin.dashboard')"
                        :class="[
                            'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors',
                            route().current('admin.dashboard')
                                ? 'bg-sky-50 text-sky-700'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z" />
                        </svg>
                        Dashboard
                    </Link>

                    <Link
                        :href="route('admin.appointments.index')"
                        :class="[
                            'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors',
                            route().current('admin.appointments.*')
                                ? 'bg-sky-50 text-sky-700'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Appointments
                    </Link>

                    <Link
                        :href="route('admin.users.index')"
                        :class="[
                            'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors',
                            route().current('admin.users.*')
                                ? 'bg-sky-50 text-sky-700'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                        </svg>
                        Users
                    </Link>

                    <Link
                        :href="route('admin.doctors.index')"
                        :class="[
                            'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors',
                            route().current('admin.doctors.*')
                                ? 'bg-sky-50 text-sky-700'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Doctors
                    </Link>

                    <Link
                        :href="route('admin.patients.index')"
                        :class="[
                            'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors',
                            route().current('admin.patients.*')
                                ? 'bg-sky-50 text-sky-700'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Patients
                    </Link>

                    <Link
                        :href="route('admin.reports.index')"
                        :class="[
                            'flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-colors',
                            route().current('admin.reports.*')
                                ? 'bg-sky-50 text-sky-700'
                                : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                        ]"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Reports
                    </Link>
                </nav>

                <!-- User Menu -->
                <div class="border-t border-slate-200 p-4">
                    <Dropdown align="bottom-start" width="48">
                        <template #trigger>
                            <button class="flex w-full items-center gap-3 rounded-xl p-2 text-left text-sm transition-colors hover:bg-slate-50"
                                @click="console.log('profile clicked')"
                                >
                                <span v-if="authUser" class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-100 text-sm font-semibold text-sky-700">
                                    {{ authUser.name?.charAt(0) || '?' }}
                                </span>

                                <span v-else class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-500">
                                    ?
                                </span>

                                <div class="flex-1 min-w-0">
                                    <p class="truncate font-medium text-slate-900">
                                        {{ authUser?.name || 'Loading...' }}
                                    </p>

                                    <p class="text-xs text-slate-500">
                                        Administrator
                                    </p>
                                </div>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">
                                Profile Settings
                            </DropdownLink>

                            <DropdownLink :href="route('logout')" method="post" as="button">
                                Log Out
                            </DropdownLink>
                        </template>
                        </Dropdown>
                    
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-1 flex-col overflow-x-hidden">
            <!-- Top Bar -->
            <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-6 md:px-8">
                <button
                    type="button"
                    class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 md:hidden"
                    @click="sidebarOpen = !sidebarOpen">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="flex-1"></div>

                <div class="flex items-center gap-4">
                    <FlashBanner v-if="$page.props.flash" />
                </div>
            </header>

            <!-- Page Header Slot -->
<div v-if="$slots.header" class="border-b border-slate-200 bg-white px-6 py-4 md:px-8">
    <div class="mx-auto max-w-7xl">
        <slot name="header" />
    </div>
</div>

<!-- Page Content -->
<main class="flex-1 overflow-y-auto bg-slate-50 p-6 md:p-8">
    <div class="mx-auto max-w-7xl">
        <slot />
    </div>
</main>
        </div>

        <!-- Mobile Overlay -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-50 bg-black bg-opacity-50 md:hidden pointer-events-auto"
            @click="sidebarOpen = false"
        ></div>
    </div>
</template>