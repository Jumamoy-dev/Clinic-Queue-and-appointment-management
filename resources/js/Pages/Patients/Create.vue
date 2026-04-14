<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    date_of_birth: '',
    address: ''
});

const submit = () => form.post(route('patients.store'));
</script>

<template>
    <Head title="New Patient Registration" />
    <AuthenticatedLayout>
        <div class="py-2 max-w-3xl mx-auto">
            <div class="mb-8">
                <Link :href="route('patients.index')" class="text-emerald-600 font-black text-xs uppercase tracking-[0.2em] flex items-center gap-2 mb-4 hover:translate-x-[-4px] transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/></svg>
                    Back to Directory
                </Link>
                <h2 class="text-4xl font-black text-slate-900 tracking-tight">Register New Patient</h2>
                <p class="text-slate-500 font-medium">Create a new medical profile for the system.</p>
            </div>

            <div class="bg-white border border-slate-100 shadow-sm rounded-[2.5rem] p-8 md:p-12">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Full Legal Name</label>
                        <input 
                            type="text" 
                            v-model="form.name" 
                            placeholder="e.g. Jane Doe"
                            class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300" 
                            required
                        >
                        <div v-if="form.errors.name" class="mt-2 text-rose-500 text-xs font-bold">{{ form.errors.name }}</div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Email Address</label>
                            <input 
                                type="email" 
                                v-model="form.email" 
                                placeholder="jane@example.com"
                                class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300" 
                                required
                            >
                            <div v-if="form.errors.email" class="mt-2 text-rose-500 text-xs font-bold">{{ form.errors.email }}</div>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Phone Number</label>
                            <input 
                                type="text" 
                                v-model="form.phone" 
                                placeholder="+1 (555) 000-0000"
                                class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300" 
                                required
                            >
                            <div v-if="form.errors.phone" class="mt-2 text-rose-500 text-xs font-bold">{{ form.errors.phone }}</div>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Date of Birth</label>
                            <input 
                                type="date" 
                                v-model="form.date_of_birth" 
                                class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Residential Address</label>
                        <textarea 
                            v-model="form.address" 
                            rows="3" 
                            placeholder="Street, City, State, Zip"
                            class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300"
                        ></textarea>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row gap-4">
                        <button 
                            type="submit" 
                            :disabled="form.processing" 
                            class="flex-1 bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-emerald-500 transition-all shadow-xl shadow-emerald-900/10 disabled:opacity-50 active:scale-95"
                        >
                            Complete Registration
                        </button>
                        <Link 
                            :href="route('patients.index')" 
                            class="px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest text-slate-400 hover:text-slate-600 bg-slate-50 text-center transition-all"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>