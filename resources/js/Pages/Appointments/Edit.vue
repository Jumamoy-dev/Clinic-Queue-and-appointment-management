<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    appointment: Object,
    doctors: Array,
    patients: Array
});

const form = useForm({
    doctor_id: props.appointment.doctor_id,
    patient_id: props.appointment.patient_id,
    appointment_time: props.appointment.appointment_time?.slice(0, 16), // datetime-local format
    status: props.appointment.status,
    notes: props.appointment.notes || ''
});

const submit = () => {
    if (form.status === 'cancelled' && props.appointment.status !== 'cancelled') {
        const confirmed = confirm('Warning: Cancelling this appointment may affect the queue and schedule. Continue?');
        if (!confirmed) {
            return;
        }
    }

    form.put(`/appointments/${props.appointment.id}`);
};
</script>

<template>
    <Head title="Modify Appointment" />
    <AuthenticatedLayout>
        <div class="py-12 bg-slate-50 min-h-screen">
            <div class="max-w-2xl mx-auto px-4">
                <div class="bg-white rounded-3xl shadow-xl p-8 sm:p-10 border border-slate-100">
                    <h2 class="text-2xl font-bold text-slate-900 mb-8">Update Appointment</h2>
                    
                    <form @submit.prevent="submit" class="space-y-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Practitioner</label>
                                <select v-model="form.doctor_id" class="w-full mt-1 border-slate-200 rounded-xl focus:ring-emerald-500">
                                    <option v-for="doc in doctors" :key="doc.id" :value="doc.id">Dr. {{ doc.name }}</option>
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Date & Time</label>
                                    <input type="datetime-local" v-model="form.appointment_time" class="w-full mt-1 border-slate-200 rounded-xl focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Status</label>
                                    <select v-model="form.status" class="w-full mt-1 border-slate-200 rounded-xl focus:ring-emerald-500">
                                        <option value="scheduled">Scheduled</option>
                                        <option value="waiting">Waiting</option>
                                        <option value="in-progress">In Progress</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Notes</label>
                                <textarea v-model="form.notes" rows="4" class="w-full mt-1 border-slate-200 rounded-xl focus:ring-emerald-500"></textarea>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-slate-50">
                            <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition-all">
                                Save Changes
                            </button>
                            <Link href="/appointments" class="text-center px-8 py-3 text-slate-500 font-semibold hover:bg-slate-50 rounded-xl transition-colors">
                                Back to List
                            </Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>