<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section class="max-w-2xl">
        <header class="pb-5 border-b border-slate-200 mb-6 flex items-center gap-3">
            <div class="h-10 w-10 bg-slate-900 rounded-lg flex items-center justify-center text-white shrink-0 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                    Security & Access Protocol
                </h2>
                <p class="mt-0.5 text-xs font-medium text-slate-500">
                    Maintain institutional security by rotating your access credentials regularly.
                </p>
            </div>
        </header>

        <form @submit.prevent="updatePassword" class="space-y-6">
            <div>
                <label for="current_password" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">
                    Verify Identity (Current Password)
                </label>
                <input
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="w-full border-slate-200 rounded-lg text-sm font-medium focus:border-indigo-500 focus:ring-indigo-500/10 shadow-sm transition-all"
                    autocomplete="current-password"
                />
                <p v-if="form.errors.current_password" class="mt-2 text-[10px] font-bold uppercase tracking-wide text-rose-600">
                    {{ form.errors.current_password }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">
                        New Security Key
                    </label>
                    <input
                        id="password"
                        ref="passwordInput"
                        v-model="form.password"
                        type="password"
                        class="w-full border-slate-200 rounded-lg text-sm font-medium focus:border-indigo-500 focus:ring-indigo-500/10 shadow-sm transition-all"
                        autocomplete="new-password"
                    />
                    <p v-if="form.errors.password" class="mt-2 text-[10px] font-bold uppercase tracking-wide text-rose-600">
                        {{ form.errors.password }}
                    </p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">
                        Re-type Security Key
                    </label>
                    <input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        class="w-full border-slate-200 rounded-lg text-sm font-medium focus:border-indigo-500 focus:ring-indigo-500/10 shadow-sm transition-all"
                        autocomplete="new-password"
                    />
                    <p v-if="form.errors.password_confirmation" class="mt-2 text-[10px] font-bold uppercase tracking-wide text-rose-600">
                        {{ form.errors.password_confirmation }}
                    </p>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center gap-5">
                <button 
                    type="submit" 
                    :disabled="form.processing"
                    class="bg-slate-900 hover:bg-slate-800 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm transition-all active:scale-[0.98] disabled:opacity-50"
                >
                    Update Key
                </button>

                <Transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="opacity-0 -translate-x-2"
                    leave-active-class="transition ease-in duration-200"
                    leave-to-class="opacity-0"
                >
                    <div v-if="form.recentlySuccessful" class="flex items-center gap-2 text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-md border border-indigo-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <p class="text-xs font-bold uppercase tracking-wide">Credentials Rotated</p>
                    </div>
                </Transition>
            </div>
        </form>
    </section>
</template>