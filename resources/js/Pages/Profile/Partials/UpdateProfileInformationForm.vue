<script setup>
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const form = useForm({
    name: user.name,
    email: user.email,
});
</script>

<template>
    <section class="max-w-2xl">
        <header class="pb-5 border-b border-slate-200 mb-6 flex items-center gap-3">
            <div class="h-10 w-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 border border-indigo-100 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                    System Credentials
                </h2>
                <p class="mt-0.5 text-xs font-medium text-slate-500">
                    Manage administrative access and institutional contact details.
                </p>
            </div>
        </header>

        <form @submit.prevent="form.patch(route('profile.update'))" class="space-y-6">
            
            <div>
                <label for="name" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">
                    Authorized Display Name
                </label>
                <input
                    id="name"
                    type="text"
                    class="w-full border-slate-200 rounded-lg text-sm font-medium text-slate-900 focus:border-indigo-500 focus:ring-indigo-500/10 shadow-sm transition-all"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                />
                <p v-if="form.errors.name" class="mt-2 text-[10px] font-bold uppercase tracking-wide text-rose-600">
                    {{ form.errors.name }}
                </p>
            </div>

            <div>
                <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">
                    Institutional Email Address
                </label>
                <input
                    id="email"
                    type="email"
                    class="w-full border-slate-200 rounded-lg text-sm font-medium text-slate-900 focus:border-indigo-500 focus:ring-indigo-500/10 shadow-sm transition-all"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />
                <p v-if="form.errors.email" class="mt-2 text-[10px] font-bold uppercase tracking-wide text-rose-600">
                    {{ form.errors.email }}
                </p>
            </div>

            <div v-if="mustVerifyEmail && user.email_verified_at === null" class="bg-amber-50 border border-amber-200 rounded-lg p-4 flex gap-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <p class="text-sm font-bold text-amber-800">Unverified Security Clearance</p>
                    <p class="mt-1 text-xs text-amber-700 font-medium">
                        Your current email address lacks system verification.
                        <Link
                            :href="route('verification.send')"
                            method="post"
                            as="button"
                            class="font-bold underline hover:text-amber-900 focus:outline-none transition-colors ml-1"
                        >
                            Transmit verification link.
                        </Link>
                    </p>
                    <div v-show="status === 'verification-link-sent'" class="mt-2 text-xs font-bold text-emerald-600 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Secure link dispatched to your inbox.
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center gap-5">
                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm transition-all active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    Update Credentials
                </button>

                <Transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="opacity-0 -translate-x-2"
                    leave-active-class="transition ease-in duration-200"
                    leave-to-class="opacity-0"
                >
                    <div v-if="form.recentlySuccessful" class="flex items-center gap-2 text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-md border border-emerald-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <p class="text-xs font-bold uppercase tracking-wide">Registry Synced</p>
                    </div>
                </Transition>
            </div>
        </form>
    </section>
</template>