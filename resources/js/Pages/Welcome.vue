<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
    doctors: Array,
});

const page = usePage();

// Auth check
const isAuthenticated = computed(() => !!page.props?.auth?.user);

// Booking state
const doctorId = ref('');
const selectedDate = ref('');
const availableSlots = ref([]);
const loading = ref(false);

// Fetch slots
const checkAvailability = async () => {
    if (!doctorId.value || !selectedDate.value) return;

    loading.value = true;

    try {
        const response = await axios.get('/api/available-slots', {
            params: {
                doctor_id: doctorId.value,
                date: selectedDate.value
            }
        });

        availableSlots.value = response.data.available_slots;
    } catch (error) {
        console.error(error);
    } finally {
        loading.value = false;
    }
};

const scrollToBooking = () => {
    document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
};
</script>

<template>
    <Head>
        <title>CareClinic – Modern Healthcare Solutions</title>
    </Head>

    <div class="min-h-screen bg-white text-slate-900 font-sans selection:bg-emerald-100 selection:text-emerald-900">

        <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">

                <div class="flex items-center gap-2 group cursor-default">
                    <div class="h-9 w-9 bg-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-200">
                         <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <span class="text-xl font-black tracking-tight text-slate-800">Care<span class="text-emerald-600">Clinic</span></span>
                </div>

                <div class="flex items-center gap-3">
                    <template v-if="isAuthenticated">
                        <Link href="/dashboard"
                            class="px-5 py-2.5 bg-slate-900 text-white text-sm font-bold rounded-2xl hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                            Go to Dashboard
                        </Link>
                    </template>

                    <template v-else>
                        <Link href="/login"
                            class="px-5 py-2.5 text-sm font-bold text-slate-600 hover:text-emerald-600 transition">
                            Login
                        </Link>

                        <Link href="/register"
                            class="px-5 py-2.5 bg-emerald-600 text-white text-sm font-bold rounded-2xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
                            Register
                        </Link>
                    </template>
                </div>

            </div>
        </nav>

        <section class="relative pt-20 pb-32 overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 opacity-40">
                <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-emerald-100 blur-[120px] rounded-full"></div>
                <div class="absolute bottom-0 right-[-5%] w-[30%] h-[30%] bg-blue-100 blur-[100px] rounded-full"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold uppercase tracking-widest mb-6">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Now accepting new patients
                </div>
                
                <h1 class="text-5xl md:text-7xl font-black text-slate-900 tracking-tight leading-[1.1]">
                    Your Health, Our <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Only Priority.</span>
                </h1>

                <p class="mt-8 text-lg md:text-xl text-slate-500 max-w-2xl mx-auto font-medium leading-relaxed">
                    Experience seamless medical scheduling with the city's top-rated specialists. 
                    Professional care is just a few clicks away.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <button @click="scrollToBooking"
                        class="px-8 py-4 bg-emerald-600 text-white font-bold rounded-2xl text-lg hover:bg-emerald-700 hover:scale-105 transition-all shadow-xl shadow-emerald-200 w-full sm:w-auto">
                        Book Appointment Now
                    </button>
                    <a href="#doctors" class="px-8 py-4 text-slate-600 font-bold hover:text-slate-900 transition w-full sm:w-auto">
                        Meet Our Doctors
                    </a>
                </div>
            </div>
        </section>

        <section id="doctors" class="py-24 bg-slate-50">
            <div class="max-w-7xl mx-auto px-4">

                <div class="flex flex-col items-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">World-Class Specialists</h2>
                    <div class="h-1.5 w-20 bg-emerald-500 rounded-full mt-4"></div>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    <div v-for="doc in doctors" :key="doc.id"
                        class="group bg-white rounded-[2rem] border border-slate-100 p-8 text-center transition-all duration-300 hover:shadow-2xl hover:shadow-emerald-100 hover:-translate-y-2">

                        <div class="relative w-28 h-28 mx-auto mb-6">
                            <div class="absolute inset-0 bg-emerald-100 rounded-3xl rotate-6 group-hover:rotate-12 transition-transform"></div>
                            <div class="relative w-full h-full rounded-3xl bg-slate-900 text-white flex items-center justify-center text-4xl font-black shadow-lg">
                                {{ doc.name.charAt(0) }}
                            </div>
                        </div>

                        <h3 class="text-xl font-bold text-slate-900 leading-tight">
                            {{ doc.name }}
                        </h3>

                        <p class="text-emerald-600 text-xs font-black uppercase tracking-widest mt-2 mb-4">
                            {{ doc.specialty }}
                        </p>

                        <div class="pt-4 border-t border-slate-50">
                            <button
                                @click="
                                    doctorId = doc.id;
                                    scrollToBooking();
                                "
                                class="w-full bg-slate-50 text-slate-600 font-bold py-3 rounded-2xl group-hover:bg-emerald-600 group-hover:text-white transition-all">
                                Select Doctor
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="booking" class="py-24 bg-white relative">
            <div class="max-w-4xl mx-auto px-4">

                <div class="bg-white rounded-[3rem] shadow-[0_32px_64px_-12px_rgba(0,0,0,0.08)] border border-slate-100 overflow-hidden">

                    <div class="bg-slate-900 px-8 py-10 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-8 opacity-10">
                             <svg class="w-32 h-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
                        </div>
                        <h2 class="text-3xl font-black text-white tracking-tight relative z-10">Check Availability</h2>
                        <p class="text-slate-400 font-medium mt-2 relative z-10">Select your preferred date and consultant</p>
                    </div>

                    <div class="p-8 md:p-12">

                        <div class="grid md:grid-cols-2 gap-8">

                            <div>
                                <label class="block text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-3 ml-1">Consulting Specialist</label>
                                <select v-model="doctorId" class="w-full px-5 py-4 rounded-2xl border-slate-200 bg-slate-50 text-slate-900 font-bold focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                                    <option value="">Choose a doctor</option>
                                    <option v-for="doc in doctors" :key="doc.id" :value="doc.id">
                                        {{ doc.name }} ({{ doc.specialty }})
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-black uppercase tracking-[0.2em] text-slate-400 mb-3 ml-1">Appointment Date</label>
                                <input type="date" v-model="selectedDate"
                                    class="w-full px-5 py-4 rounded-2xl border-slate-200 bg-slate-50 text-slate-900 font-bold focus:ring-emerald-500 focus:border-emerald-500 transition-all" />
                            </div>

                        </div>

                        <button @click="checkAvailability"
                            class="mt-10 w-full bg-emerald-600 text-white py-5 rounded-2xl font-black text-lg hover:bg-emerald-700 shadow-xl shadow-emerald-100 transition-all active:scale-[0.99] disabled:opacity-50">
                            <span v-if="!loading">View Available Slots</span>
                            <span v-else class="flex items-center justify-center gap-3">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Synchronizing...
                            </span>
                        </button>

                        <div v-if="availableSlots.length" class="mt-12 animate-in fade-in slide-in-from-bottom-4 duration-500">

                            <div class="flex items-center gap-3 mb-6">
                                <h3 class="font-black text-slate-900 text-lg">Morning & Afternoon Slots</h3>
                                <div class="flex-1 h-px bg-slate-100"></div>
                            </div>

                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                                <div v-for="slot in availableSlots" :key="slot"
                                    class="group bg-emerald-50 border border-emerald-100 p-4 rounded-2xl text-center cursor-pointer hover:bg-emerald-600 transition-all">
                                    <p class="text-emerald-700 font-bold group-hover:text-white transition-colors">
                                        {{ new Date(slot).toLocaleTimeString([], {
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        }) }}
                                    </p>
                                </div>

                            </div>
                            
                            <p class="mt-8 text-center text-slate-400 text-sm font-medium">
                                Selected a slot? 
                                <Link href="/login" class="text-emerald-600 font-bold hover:underline">Log in</Link> to finalize your booking.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <footer class="bg-slate-950 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 flex flex-col items-center">
                <div class="flex items-center gap-2 mb-6">
                    <div class="h-8 w-8 bg-emerald-600 rounded-lg flex items-center justify-center">
                         <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <span class="text-lg font-black tracking-tight">CareClinic</span>
                </div>
                <p class="text-slate-500 font-medium">© 2026 CareClinic Medical Group. All rights reserved.</p>
                <div class="flex gap-6 mt-8 text-sm font-bold text-slate-400">
                    <a href="#" class="hover:text-emerald-500">Privacy Policy</a>
                    <a href="#" class="hover:text-emerald-500">Terms of Service</a>
                    <a href="#" class="hover:text-emerald-500">Support</a>
                </div>
            </div>
        </footer>

    </div>
</template>

<style scoped>
.animate-in {
    animation-fill-mode: both;
}
</style>