<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const page = usePage();

const user = computed(() => page.props?.auth?.user ?? null);
const isAdmin = computed(() => user.value?.role === 'admin');

const stats = ref({
    waiting: 0,
    in_progress: 0,
    completed_today: 0
});

const fetchStats = async () => {
    try {
        const response = await axios.get('/api/queue-stats');
        stats.value = response.data;
    } catch (error) {
        console.log('Queue stats error:', error);
    }
};

onMounted(() => {
    fetchStats();
    setInterval(fetchStats, 30000);
});
</script>

<template>
    <Head title="Clinic Dashboard" />

    <AuthenticatedLayout>
        <div class="py-2">
            <div class="relative overflow-hidden bg-slate-900 rounded-[2.5rem] p-8 md:p-12 mb-8 shadow-2xl shadow-slate-200">
                <div class="absolute top-0 right-0 p-12 opacity-10">
                    <svg class="w-48 h-48 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                    </svg>
                </div>

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-400 text-[10px] font-black uppercase tracking-widest mb-4">
                        {{ isAdmin ? 'Live System Status' : 'My Dashboard' }}
                    </span>
                    <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                        Welcome back, <span class="text-emerald-400">{{ user?.name?.split(' ')[0] ?? 'User' }}</span>!
                    </h1>
                    <p class="text-slate-400 mt-3 font-medium text-lg">
                        <template v-if="isAdmin">
                            You have <span class="text-white font-bold">{{ stats.waiting }} patients</span> waiting in the queue.
                            Let&apos;s provide some excellent care today.
                        </template>
                        <template v-else>
                            Here is your appointment overview for today. Stay on top of your schedule.
                        </template>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm transition-transform hover:scale-[1.02]">
                    <div class="flex items-center justify-between mb-4">
                        <div class="h-12 w-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">Pending</span>
                    </div>
                    <p class="text-slate-500 text-sm font-bold uppercase tracking-wider">Waiting Room</p>
                    <p class="text-5xl font-black text-slate-900 mt-1">{{ stats.waiting }}</p>
                </div>

                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm transition-transform hover:scale-[1.02]">
                    <div class="flex items-center justify-between mb-4">
                        <div class="h-12 w-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">In Session</span>
                    </div>
                    <p class="text-slate-500 text-sm font-bold uppercase tracking-wider">Currently Treating</p>
                    <p class="text-5xl font-black text-slate-900 mt-1">{{ stats.in_progress }}</p>
                </div>

                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm transition-transform hover:scale-[1.02]">
                    <div class="flex items-center justify-between mb-4">
                        <div class="h-12 w-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">Goal Met</span>
                    </div>
                    <p class="text-slate-500 text-sm font-bold uppercase tracking-wider">Completed Today</p>
                    <p class="text-5xl font-black text-slate-900 mt-1">{{ stats.completed_today }}</p>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8 md:p-10">
                <div class="flex items-center gap-4 mb-8">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Operational Controls</h2>
                    <div class="flex-1 h-px bg-slate-100"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <Link
                        :href="route('appointments.create')"
                        class="group flex flex-col items-center justify-center p-6 rounded-[2rem] bg-emerald-600 text-white hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100"
                    >
                        <svg class="w-8 h-8 mb-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span class="font-bold">New Appointment</span>
                    </Link>

                    <Link
                        v-if="isAdmin"
                        :href="route('queue.index')"
                        class="group flex flex-col items-center justify-center p-6 rounded-[2rem] bg-slate-900 text-white hover:bg-slate-800 transition-all shadow-lg shadow-slate-200"
                    >
                        <svg class="w-8 h-8 mb-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span class="font-bold">Live Queue</span>
                    </Link>

                    <Link
                        v-if="isAdmin"
                        :href="route('doctors.index')"
                        class="group flex flex-col items-center justify-center p-6 rounded-[2rem] border-2 border-slate-100 text-slate-600 hover:border-emerald-600 hover:text-emerald-600 transition-all"
                    >
                        <svg class="w-8 h-8 mb-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="font-bold">Staff Roster</span>
                    </Link>

                    <Link
                        :href="route('appointments.index')"
                        class="group flex flex-col items-center justify-center p-6 rounded-[2rem] border-2 border-slate-100 text-slate-600 hover:border-emerald-600 hover:text-emerald-600 transition-all"
                    >
                        <svg class="w-8 h-8 mb-3 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="font-bold">Full Archive</span>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
