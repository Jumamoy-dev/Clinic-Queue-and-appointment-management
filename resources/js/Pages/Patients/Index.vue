<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({ patients: Object });
const deleteForm = useForm({});

const destroy = (id) => {
    if (confirm('Clinical Safety Alert: Removing this patient will archive all medical history. Proceed?')) {
        deleteForm.delete(route('patients.destroy', id));
    }
};
</script>

<template>
    <Head title="Patient Registry" />
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Patient Registry</h1>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Global access to electronic health records and demographic data.</p>
                </div>
                <Link :href="route('patients.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    New Admission
                </Link>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-400">Patient Details</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-400">Date of Birth</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-400">Contact Information</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-400">Status</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="patient in patients.data" :key="patient.id" class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-indigo-50 text-indigo-700 rounded flex items-center justify-center font-black text-xs">
                                        {{ patient.name.charAt(0) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-slate-900">{{ patient.name }}</div>
                                        <div class="text-[10px] font-medium text-slate-400 uppercase tracking-tighter">MRN: #{{ 1000 + patient.id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-slate-600">
                                {{ patient.date_of_birth || 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-slate-700">{{ patient.email }}</div>
                                <div class="text-[11px] text-slate-400">{{ patient.phone }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    Active
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-4">
                                <Link :href="route('patients.edit', patient.id)" class="text-sm font-bold text-indigo-600 hover:underline">Edit</Link>
                                <button @click="destroy(patient.id)" class="text-sm font-bold text-slate-400 hover:text-rose-600">Archive</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>