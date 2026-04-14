<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({ doctor: Object });
const form = useForm({
    name: props.doctor.name,
    specialty: props.doctor.specialty,
    email: props.doctor.email,
    phone: props.doctor.phone || ''
});

const submit = () => form.put(route('doctors.update', props.doctor.id));
</script>

<template>
    <Head title="Edit Doctor" />
    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-6">Edit Doctor</h2>
                    <form @submit.prevent="submit">
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Name *</label>
                            <input type="text" v-model="form.name" class="w-full border-gray-300 rounded-md" required>
                            <div v-if="form.errors.name" class="text-red-600 text-sm">{{ form.errors.name }}</div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Specialty *</label>
                            <input type="text" v-model="form.specialty" class="w-full border-gray-300 rounded-md" required>
                            <div v-if="form.errors.specialty" class="text-red-600 text-sm">{{ form.errors.specialty }}</div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Email *</label>
                            <input type="email" v-model="form.email" class="w-full border-gray-300 rounded-md" required>
                            <div v-if="form.errors.email" class="text-red-600 text-sm">{{ form.errors.email }}</div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium">Phone</label>
                            <input type="text" v-model="form.phone" class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" :disabled="form.processing" class="bg-blue-600 text-white px-4 py-2 rounded">Update Doctor</button>
                            <Link :href="route('doctors.index')" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</Link>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>