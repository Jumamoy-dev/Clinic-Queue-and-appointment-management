<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({ appointments: Object });

const destroy = (id) => {
    if (!confirm('Warning: This will permanently delete the appointment. This action cannot be undone. Continue?')) {
        return;
    }

    router.delete(`/appointments/${id}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Appointments" />
    <AuthenticatedLayout>
        <div class="py-10 bg-slate-50 min-h-screen">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10">
                    <div>
                        <h1 class="text-4xl font-black text-slate-900 tracking-tight">Schedule</h1>
                        <p class="text-slate-500 font-medium">Manage and track clinic appointments</p>
                    </div>
                    <Link href="/appointments/create" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3.5 rounded-2xl font-bold hover:bg-emerald-700 shadow-xl shadow-emerald-100 transition-all transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        New Appointment
                    </Link>
                </div>

                <div class="grid gap-6">
                    <div v-for="appointment in appointments.data" :key="appointment.id" 
                        class="group bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                            
                            <div class="flex items-start gap-5">
                                <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-emerald-50 group-hover:text-emerald-500 transition-colors">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900">{{ appointment.patient.name }}</h3>
                                    <div class="flex flex-wrap items-center gap-y-1 gap-x-4 mt-1">
                                        <div class="flex items-center gap-1.5 text-sm font-medium text-slate-500">
                                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                            Dr. {{ appointment.doctor.name }}
                                        </div>
                                        <div class="flex items-center gap-1.5 text-sm font-medium text-slate-500">
                                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            {{ new Date(appointment.appointment_time).toLocaleDateString([], { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between lg:justify-end gap-4 border-t lg:border-t-0 pt-4 lg:pt-0">
                                <span :class="{
                                    'bg-amber-50 text-amber-700 border-amber-100': appointment.status === 'waiting',
                                    'bg-blue-50 text-blue-700 border-blue-100': appointment.status === 'in-progress',
                                    'bg-emerald-50 text-emerald-700 border-emerald-100': appointment.status === 'completed',
                                    'bg-rose-50 text-rose-700 border-rose-100': appointment.status === 'cancelled',
                                    'bg-slate-50 text-slate-700 border-slate-100': appointment.status === 'scheduled'
                                }" class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border">
                                    {{ appointment.status }}
                                </span>
                                
                                <div class="flex gap-2">
                                    <Link :href="`/appointments/${appointment.id}/edit`" class="p-2.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </Link>
                                    <button @click="destroy(appointment.id)" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex justify-center gap-4">
                    <Link v-if="appointments.prev_page_url" :href="appointments.prev_page_url" class="px-6 py-2.5 bg-white border border-slate-200 rounded-xl font-bold text-slate-600 hover:border-emerald-500 hover:text-emerald-600 transition-all shadow-sm">Previous</Link>
                    <Link v-if="appointments.next_page_url" :href="appointments.next_page_url" class="px-6 py-2.5 bg-white border border-slate-200 rounded-xl font-bold text-slate-600 hover:border-emerald-500 hover:text-emerald-600 transition-all shadow-sm">Next Page</Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>