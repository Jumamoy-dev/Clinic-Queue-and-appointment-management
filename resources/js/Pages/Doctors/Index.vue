<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({ doctors: Object });
const deleteForm = useForm({});

const destroy = (id) => {
    if (confirm('Verify: Are you sure you wish to remove this practitioner from the directory?')) {
        deleteForm.delete(route('doctors.destroy', id));
    }
};
</script>

<template>
    <Head title="Staff Directory" />
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-slate-200">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900 tracking-tight">Medical Staff Directory</h1>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Internal registry of credentialed practitioners and specialists.</p>
                </div>
                <Link 
                    :href="route('doctors.create')" 
                    class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-all shadow-sm flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Register Practitioner
                </Link>
            </div>

            <div v-if="doctors.data.length" class="space-y-4">
                <div
                    v-for="doctor in doctors.data"
                    :key="doctor.id"
                    class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:border-indigo-200 transition-colors"
                >
                    <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center font-bold border border-slate-200">
                                {{ doctor.name.split(' ').map(n => n[0]).join('') }}
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 uppercase tracking-tight">{{ doctor.name }}</h3>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100">
                                        {{ doctor.specialty || 'General Practice' }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">ID: ST-{{ 5000 + doctor.id }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:flex items-center gap-6 md:gap-12">
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Contact Email</span>
                                <span class="text-sm font-medium text-slate-700">{{ doctor.email }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Phone Extension</span>
                                <span class="text-sm font-medium text-slate-700">{{ doctor.phone || 'None' }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 md:pl-6 md:border-l border-slate-100">
                            <Link :href="route('doctors.edit', doctor.id)" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Edit</Link>
                            <button @click="destroy(doctor.id)" class="text-sm font-bold text-slate-400 hover:text-rose-600 transition-colors">Archive</button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="bg-slate-50 border border-slate-200 rounded-2xl p-16 text-center">
                <div class="max-w-xs mx-auto">
                    <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <h3 class="text-slate-900 font-bold">No Staff Registered</h3>
                    <p class="text-sm text-slate-500 mt-1">Begin by adding credentialed practitioners to your directory.</p>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>