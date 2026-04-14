<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import axios from 'axios';
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    doctors: Array,
    patients: Array,
    isAdmin: Boolean,
    currentPatient: Object
});
const page = usePage();

const form = useForm({
    doctor_id: '',
    patient_id: props.isAdmin ? '' : (props.currentPatient?.id ?? ''),
    appointment_time: '',
    notes: ''
});

const selectedDate = ref('');
const availableSlots = ref([]);
const loadingSlots = ref(false);
const slotError = ref('');

const canCreateAppointment = computed(() => {
    if (props.isAdmin) {
        return props.doctors.length > 0 && props.patients.length > 0;
    }

    return props.doctors.length > 0;
});
const canLoadSlots = computed(() => canCreateAppointment.value && form.doctor_id && selectedDate.value);

const loadAvailableSlots = async () => {
    availableSlots.value = [];
    form.appointment_time = '';
    slotError.value = '';

    if (!canLoadSlots.value) {
        return;
    }

    loadingSlots.value = true;

    try {
        const response = await axios.get('/api/available-slots', {
            params: {
                doctor_id: form.doctor_id,
                date: selectedDate.value,
            },
        });

        availableSlots.value = response.data.available_slots ?? [];
    } catch (error) {
        slotError.value = 'Unable to load available slots right now. Please try again.';
    } finally {
        loadingSlots.value = false;
    }
};

watch(() => form.doctor_id, loadAvailableSlots);
watch(selectedDate, loadAvailableSlots);

const pickSlot = (slot) => {
    form.appointment_time = toInputDateTime(slot);
};

const isSelectedSlot = (slot) => form.appointment_time === toInputDateTime(slot);

const toInputDateTime = (slot) => {
    const date = new Date(slot.replace(' ', 'T'));
    const year = date.getFullYear();
    const month = `${date.getMonth() + 1}`.padStart(2, '0');
    const day = `${date.getDate()}`.padStart(2, '0');
    const hours = `${date.getHours()}`.padStart(2, '0');
    const minutes = `${date.getMinutes()}`.padStart(2, '0');
    return `${year}-${month}-${day}T${hours}:${minutes}`;
};

const formatSlotLabel = (slot) => {
    const date = new Date(slot.replace(' ', 'T'));
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
};

const formatSelectedLabel = (value) => {
    if (!value) {
        return '';
    }

    const date = new Date(value);
    return date.toLocaleString();
};

const submit = () => {
    form.post('/appointments');
};
</script>

<template>
    <Head title="Schedule Appointment" />

    <AuthenticatedLayout>
        <div class="py-12 bg-slate-50 min-h-screen">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                    <div class="p-8 sm:p-12">
                        <div class="mb-8">
                            <h2 class="text-3xl font-extrabold text-slate-900">New Appointment</h2>
                            <p class="text-slate-500 mt-2">Fill in the details below to schedule a new consultation.</p>
                        </div>

                        <div v-if="!canCreateAppointment" class="mb-6 p-4 bg-amber-50 rounded-2xl border border-amber-100 flex gap-3 text-amber-800">
                            <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span v-if="props.isAdmin" class="text-sm">Incomplete records: Ensure you have doctors and patients registered first.</span>
                            <span v-else class="text-sm">No doctors are available yet. Please contact admin.</span>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Assign Doctor</label>
                                    <select v-model="form.doctor_id" class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all" required>
                                        <option value="">Choose a Specialist</option>
                                        <option v-for="doctor in doctors" :key="doctor.id" :value="doctor.id">
                                            Dr. {{ doctor.name }} ({{ doctor.specialty }})
                                        </option>
                                    </select>
                                </div>

                                <div v-if="props.isAdmin">
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Patient Name</label>
                                    <select v-model="form.patient_id" class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-all" required>
                                        <option value="">Select Patient</option>
                                        <option v-for="patient in patients" :key="patient.id" :value="patient.id">{{ patient.name }}</option>
                                    </select>
                                </div>
                                <div v-else>
                                    <label class="block text-sm font-semibold text-slate-700 mb-2">Patient Name</label>
                                    <input
                                        type="text"
                                        :value="props.currentPatient?.name ?? page.props.auth.user?.name ?? 'Current User'"
                                        class="w-full border-slate-200 rounded-xl bg-slate-100 text-slate-600"
                                        readonly
                                    >
                                </div>
                            </div>

                            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                                <label class="block text-sm font-semibold text-slate-700 mb-3">Select Date</label>
                                <input type="date" v-model="selectedDate" class="w-full border-slate-200 rounded-xl mb-6 focus:ring-emerald-500" :min="new Date().toISOString().split('T')[0]">

                                <div v-if="canLoadSlots">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="text-sm font-semibold text-slate-600">Available Time Slots</span>
                                        <span v-if="loadingSlots" class="text-xs text-emerald-600 animate-pulse font-medium">Updating...</span>
                                    </div>
                                    
                                    <div v-if="availableSlots.length > 0" class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                                        <button v-for="slot in availableSlots" :key="slot" type="button" @click="pickSlot(slot)"
                                            :class="[ 'py-2.5 rounded-xl text-sm font-medium transition-all border', 
                                                isSelectedSlot(slot) ? 'bg-emerald-600 border-emerald-600 text-white shadow-md' : 'bg-white border-slate-200 text-slate-600 hover:border-emerald-400 hover:text-emerald-600' ]">
                                            {{ formatSlotLabel(slot) }}
                                        </button>
                                    </div>
                                    <p v-else-if="!loadingSlots" class="text-sm text-slate-500 italic text-center py-4">No slots available for this date.</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Consultation Notes (Optional)</label>
                                <textarea v-model="form.notes" rows="3" class="w-full border-slate-200 rounded-xl focus:ring-emerald-500 focus:border-emerald-500" placeholder="Describe symptoms or reason for visit..."></textarea>
                            </div>

                            <div class="flex items-center gap-4 pt-4">
                                <button type="submit" :disabled="form.processing || !form.appointment_time" 
                                    class="flex-1 bg-emerald-600 text-white py-3.5 rounded-xl font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-200 disabled:opacity-50">
                                    Schedule Appointment
                                </button>
                                <Link href="/appointments" class="px-8 py-3.5 text-slate-600 font-semibold hover:text-slate-900 transition-colors">Cancel</Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
