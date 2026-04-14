<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const page = usePage();
const sidebarOpen = ref(false);

const user = computed(() => page.props?.auth?.user ?? null);
const isAdmin = computed(() => user.value?.role === 'admin');
const currentPath = computed(() => page.url.split('?')[0]);

const mainNavigation = computed(() => [
    {
        name: 'Dashboard',
        href: '/dashboard',
        icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    },
    {
        name: 'Appointments',
        href: '/appointments',
        icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    },
    {
        name: 'Schedule New',
        href: '/appointments/create',
        icon: 'M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z',
    },
]);

const adminNavigation = computed(() => [
    {
        name: 'Doctors',
        href: '/doctors',
        icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
    },
    {
        name: 'Patients',
        href: '/patients',
        icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
    },
    {
        name: 'Live Queue',
        href: '/queue',
        icon: 'M13 10V3L4 14h7v7l9-11h-7z',
    },
]);

const isActiveLink = (href) =>
    currentPath.value === href || (href !== '/dashboard' && currentPath.value.startsWith(`${href}/`));

const closeSidebar = () => { sidebarOpen.value = false; };
</script>

<template>
    <div class="min-h-screen bg-[#f8fafc] text-slate-900 font-sans">
        <div
            v-if="sidebarOpen"
            @click="closeSidebar"
            class="fixed inset-0 z-40 bg-slate-900/20 backdrop-blur-sm lg:hidden transition-opacity"
        ></div>

        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/80 backdrop-blur-md">
            <div class="mx-auto flex h-18 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8 py-3">
                <div class="flex items-center gap-4">
                    <button
                        @click="sidebarOpen = !sidebarOpen"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 lg:hidden transition-colors"
                    >
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <Link href="/dashboard" class="flex items-center gap-3 group">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 shadow-lg shadow-emerald-200 group-hover:scale-105 transition-transform">
                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-xl font-black text-slate-800 tracking-tight leading-none">CareClinic</p>
                            <p class="text-[10px] uppercase font-bold tracking-widest text-emerald-600 mt-0.5">Health Portal</p>
                        </div>
                    </Link>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden text-right md:block">
                        <p class="text-sm font-bold text-slate-800">{{ user?.name }}</p>
                        <p class="text-[10px] font-bold uppercase text-slate-400 tracking-tighter">{{ isAdmin ? 'Administrator' : 'User' }}</p>
                    </div>
                    <Link href="/profile" class="relative group">
                        <div class="h-10 w-10 rounded-xl bg-slate-100 flex items-center justify-center border-2 border-transparent group-hover:border-emerald-500 transition-all overflow-hidden">
                            <span class="text-sm font-bold text-slate-600 group-hover:text-emerald-600">{{ user?.name?.charAt(0) }}</span>
                        </div>
                    </Link>
                </div>
            </div>
        </header>

        <div class="mx-auto flex w-full max-w-7xl gap-8 px-4 py-8 sm:px-6 lg:px-8">
            <aside
                :class="[
                    'fixed inset-y-0 left-0 z-50 w-64 transform bg-white p-6 shadow-2xl transition-all duration-300 lg:static lg:block lg:w-64 lg:translate-x-0 lg:bg-transparent lg:p-0 lg:shadow-none',
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full'
                ]"
            >
                <div class="flex flex-col h-full lg:h-auto">
                    <div class="mb-8 p-5 rounded-3xl bg-white border border-slate-100 shadow-sm hidden lg:block">
                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Clinic Duty</p>
                        <p class="truncate text-sm font-bold text-slate-800">{{ user?.name }}</p>
                        <div class="mt-3 flex items-center gap-2">
                           <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                           <span class="text-xs font-semibold text-emerald-600">Active Session</span>
                        </div>
                    </div>

                    <nav class="space-y-6">
                        <div>
                            <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Navigation</p>
                            <div class="space-y-1">
                                <Link
                                    v-for="item in mainNavigation"
                                    :key="item.name"
                                    :href="item.href"
                                    @click="closeSidebar"
                                    :class="[
                                        'flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold transition-all duration-200',
                                        isActiveLink(item.href)
                                            ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-100'
                                            : 'text-slate-500 hover:bg-white hover:text-emerald-600 hover:shadow-sm'
                                    ]"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                                    </svg>
                                    <span>{{ item.name }}</span>
                                </Link>
                            </div>
                        </div>

                        <div v-if="isAdmin">
                            <p class="mb-3 px-3 text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">Management</p>
                            <div class="space-y-1">
                                <Link
                                    v-for="item in adminNavigation"
                                    :key="item.name"
                                    :href="item.href"
                                    @click="closeSidebar"
                                    :class="[
                                        'flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-bold transition-all duration-200',
                                        isActiveLink(item.href)
                                            ? 'bg-slate-800 text-white shadow-lg shadow-slate-200'
                                            : 'text-slate-500 hover:bg-white hover:text-slate-800 hover:shadow-sm'
                                    ]"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="item.icon" />
                                    </svg>
                                    <span>{{ item.name }}</span>
                                </Link>
                            </div>
                        </div>
                    </nav>

                    <div class="mt-auto pt-10 lg:mt-10 lg:pt-0">
                        <Link
                            href="/logout"
                            method="post"
                            as="button"
                            class="flex w-full items-center justify-center gap-2 rounded-2xl bg-rose-50 px-4 py-3 text-sm font-bold text-rose-600 transition-all hover:bg-rose-600 hover:text-white group"
                        >
                            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Sign Out
                        </Link>
                    </div>
                </div>
            </aside>

            <main class="min-w-0 flex-1">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
/* Custom scrollbar for a cleaner medical app look */
::-webkit-scrollbar {
  width: 6px;
}
::-webkit-scrollbar-track {
  background: transparent;
}
::-webkit-scrollbar-thumb {
  background: #e2e8f0;
  border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
  background: #cbd5e1;
}
</style>
