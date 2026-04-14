<script setup>
import { Head, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref, onMounted } from 'vue';
import { route } from 'ziggy-js';
import axios from 'axios';

const props = defineProps({ doctors: Array, queueStats: Object });
const realtimeStats = ref(props.queueStats);

const updateStatus = (appointment, status) => {
    if (status === 'cancelled' && appointment.previousStatus !== 'cancelled') {
        const confirmed = confirm('Clinical Warning: Cancelling this appointment will remove it from the active queue flow. Proceed?');
        if (!confirmed) {
            appointment.status = appointment.previousStatus;
            return;
        }
    }

    router.patch(
        route('queue.update-status', appointment.id),
        { status },
        { preserveScroll: true, onSuccess: () => fetchRealtimeStats() }
    );
};

const callNextPatient = (doctorId) => {
    router.post(route('queue.call-next', doctorId), {}, { preserveScroll: true, onSuccess: () => fetchRealtimeStats() });
};

const fetchRealtimeStats = async () => {
    const response = await axios.get('/api/queue-stats');
    realtimeStats.value = response.data;
};

onMounted(() => {
    fetchRealtimeStats();
    setInterval(fetchRealtimeStats, 10000);
});
</script>

<template>
    <Head title="Live Queue Monitor" />
    <AuthenticatedLayout>
        <div class="py-6 max-w-7xl mx-auto">
            
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Live Clinic Triage</h1>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Real-time patient flow and provider queue management</p>
                </div>
                
                <div class="flex items-center gap-3 px-4 py-2 bg-white border border-slate-200 rounded-lg shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-600">System Synced</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 border border-slate-200 border-t-4 border-t-amber-500 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Awaiting Triage</p>
                        <p class="text-3xl font-semibold text-slate-900">{{ realtimeStats.total_waiting }}</p>
                    </div>
                    <div class="h-12 w-12 bg-amber-50 rounded-lg flex items-center justify-center text-amber-600 border border-amber-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 border border-slate-200 border-t-4 border-t-indigo-500 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Active Sessions</p>
                        <p class="text-3xl font-semibold text-slate-900">{{ realtimeStats.total_in_progress }}</p>
                    </div>
                    <div class="h-12 w-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 border border-indigo-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 border border-slate-200 border-t-4 border-t-slate-400 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-1">Discharged Today</p>
                        <p class="text-3xl font-semibold text-slate-900">{{ realtimeStats.total_completed_today }}</p>
                    </div>
                    <div class="h-12 w-12 bg-slate-50 rounded-lg flex items-center justify-center text-slate-500 border border-slate-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div v-for="doctor in doctors" :key="doctor.id" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
                    
                    <div class="bg-slate-50 border-b border-slate-200 px-6 py-4 flex justify-between items-center gap-4">
                        <div class="flex items-center gap-3 flex-1">
                            <div class="h-10 w-10 bg-indigo-100 border border-indigo-200 rounded text-indigo-700 flex items-center justify-center text-sm font-bold shadow-sm">
                                {{ doctor.name.split(' ').map(n => n[0]).join('') }}
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">{{ doctor.name }}</h3>
                                <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mt-0.5">{{ doctor.specialty }}</p>
                            </div>
                        </div>
                        <button 
                            @click="callNextPatient(doctor.id)" 
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm transition-all flex items-center gap-2 active:scale-95 shrink-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            CALL NEXT
                        </button>
                    </div>

                    <div class="divide-y divide-slate-100 flex-1 bg-white">
                        <div v-for="appointment in doctor.appointments" :key="appointment.id" class="p-5 hover:bg-slate-50/50 transition-colors flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            
                            <div class="flex items-start gap-4">
                                <div class="relative mt-1">
                                    <div class="w-8 h-8 bg-slate-100 rounded flex items-center justify-center text-slate-600 text-xs font-bold border border-slate-200">
                                        {{ appointment.patient.name.charAt(0) }}
                                    </div>
                                    <div :class="{
                                        'bg-amber-400': appointment.status === 'waiting',
                                        'bg-indigo-500 animate-pulse': appointment.status === 'in-progress',
                                        'bg-slate-400': appointment.status === 'completed',
                                        'bg-rose-500': appointment.status === 'cancelled'
                                    }" class="absolute -bottom-1 -right-1 w-3 h-3 border-2 border-white rounded-full"></div>
                                </div>
                                
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">{{ appointment.patient.name }}</h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[11px] font-semibold text-slate-500 flex items-center gap-1">
                                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ new Date(appointment.appointment_time).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}
                                        </span>
                                        <span v-if="appointment.notes" class="text-[10px] font-medium text-slate-500 truncate max-w-[120px] px-1.5 py-0.5 bg-slate-100 rounded border border-slate-200" title="appointment.notes">
                                            Note attached
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 w-full sm:w-auto">
                                <span :class="{
                                    'bg-amber-50 text-amber-700 border-amber-200': appointment.status === 'waiting',
                                    'bg-indigo-50 text-indigo-700 border-indigo-200': appointment.status === 'in-progress',
                                    'bg-slate-50 text-slate-600 border-slate-200': appointment.status === 'completed',
                                    'bg-rose-50 text-rose-700 border-rose-200': appointment.status === 'cancelled'
                                }" class="px-2 py-1 rounded text-[9px] font-bold uppercase tracking-widest border hidden md:inline-block">
                                    {{ appointment.status.replace('-', ' ') }}
                                </span>

                                <select
                                    v-model="appointment.status"
                                    @focus="appointment.previousStatus = appointment.status"
                                    @change="updateStatus(appointment, appointment.status)"
                                    class="w-full sm:w-auto border-slate-200 rounded-lg text-xs font-semibold bg-white text-slate-700 focus:ring-indigo-500 focus:border-indigo-500 py-1.5 shadow-sm cursor-pointer"
                                >
                                    <option value="waiting">Queue: Waiting</option>
                                    <option value="in-progress">Status: In Session</option>
                                    <option value="completed">Action: Discharge</option>
                                    <option value="cancelled">Action: Cancel</option>
                                </select>
                            </div>
                        </div>

                        <div v-if="doctor.appointments.length === 0" class="p-10 flex flex-col items-center justify-center h-full min-h-[160px] bg-slate-50/50">
                            <svg class="w-8 h-8 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <p class="text-sm text-slate-400 font-medium">Queue is currently empty</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>