<script setup>
import { useForm, Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Create Staff Account" />

        <div class="mb-8 text-center">
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Create Account</h2>
            <p class="text-slate-500 font-medium mt-2">Register a new medical staff profile</p>
        </div>

        <form @submit.prevent="submit" class="space-y-5">
            <div>
                <label for="name" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Full Name</label>
                <input
                    id="name"
                    type="text"
                    v-model="form.name"
                    placeholder="Dr. John Smith"
                    class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300 shadow-sm"
                    required
                    autofocus
                />
                <div v-if="form.errors.name" class="text-rose-500 text-xs font-bold mt-2 ml-1">{{ form.errors.name }}</div>
            </div>

            <div>
                <label for="email" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Work Email</label>
                <input
                    id="email"
                    type="email"
                    v-model="form.email"
                    placeholder="staff@clinic.com"
                    class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300 shadow-sm"
                    required
                />
                <div v-if="form.errors.email" class="text-rose-500 text-xs font-bold mt-2 ml-1">{{ form.errors.email }}</div>
            </div>

            <div>
                <label for="password" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Password</label>
                <input
                    id="password"
                    type="password"
                    v-model="form.password"
                    placeholder="••••••••"
                    class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300 shadow-sm"
                    required
                />
                <div v-if="form.errors.password" class="text-rose-500 text-xs font-bold mt-2 ml-1">{{ form.errors.password }}</div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Confirm Password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    v-model="form.password_confirmation"
                    placeholder="••••••••"
                    class="w-full bg-slate-50 border-slate-100 rounded-2xl px-5 py-4 font-bold text-slate-900 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all placeholder:text-slate-300 shadow-sm"
                    required
                />
            </div>

            <div class="pt-4 space-y-4">
                <button
                    type="submit"
                    class="w-full bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-emerald-500 transition-all shadow-xl shadow-emerald-900/10 disabled:opacity-50 active:scale-[0.98]"
                    :disabled="form.processing"
                >
                    Register Account
                </button>

                <div class="text-center">
                    <Link 
                        href="/login" 
                        class="text-xs font-black uppercase tracking-widest text-slate-400 hover:text-emerald-600 transition-colors"
                    >
                        Already have an account? <span class="text-emerald-600 underline underline-offset-4">Log in</span>
                    </Link>
                </div>
            </div>
        </form>
    </GuestLayout>
</template>