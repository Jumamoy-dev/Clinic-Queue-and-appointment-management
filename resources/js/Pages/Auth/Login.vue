<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Login" />

        <div class="text-center mb-8">
            <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-600 shadow-lg shadow-emerald-200 mb-4">
                <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Welcome Back</h1>
            <p class="text-slate-500 font-medium text-sm mt-1">CareClinic Portal</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1 ml-1">Work Email</label>
                <input
                    id="email"
                    type="email"
                    v-model="form.email"
                    class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 text-slate-900 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-all shadow-sm"
                    placeholder="name@careclinic.com"
                    required
                    autofocus
                />
                <div v-if="form.errors.email" class="text-rose-600 text-xs font-bold mt-1.5 ml-1">{{ form.errors.email }}</div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-1 ml-1">
                    <label for="password" class="text-xs font-bold uppercase tracking-widest text-slate-400">Password</label>
                </div>
                <input
                    id="password"
                    type="password"
                    v-model="form.password"
                    class="block w-full px-4 py-3 rounded-2xl border-slate-200 bg-slate-50 text-slate-900 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-all shadow-sm"
                    placeholder="••••••••"
                    required
                />
                <div v-if="form.errors.password" class="text-rose-600 text-xs font-bold mt-1.5 ml-1">{{ form.errors.password }}</div>
            </div>

            <div class="flex items-center justify-between px-1">
                <label class="flex items-center group cursor-pointer">
                    <input 
                        type="checkbox" 
                        v-model="form.remember" 
                        class="rounded-lg border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500 focus:ring-offset-0 transition-all" 
                    />
                    <span class="ml-2 text-sm font-semibold text-slate-500 group-hover:text-slate-700 transition-colors">Keep me signed in</span>
                </label>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-emerald-700 active:scale-[0.98] transition-all shadow-xl shadow-emerald-100 disabled:opacity-50"
                    :disabled="form.processing"
                >
                    <span v-if="!form.processing">Authorize Access</span>
                    <span v-else class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Authenticating...
                    </span>
                </button>
            </div>
            
            <div class="text-center mt-6">
                <p class="text-sm font-semibold text-slate-400">
                    Don't have an account? 
                    <Link href="/register" class="text-emerald-600 hover:text-emerald-700 hover:underline transition-all">Register here</Link>
                </p>
            </div>
        </form>
    </GuestLayout>
</template>