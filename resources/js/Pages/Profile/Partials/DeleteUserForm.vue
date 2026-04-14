<script setup>
import Modal from '@/Components/Modal.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <section class="max-w-2xl">
        <header class="pb-5 border-b border-slate-200 mb-6 flex items-center gap-3">
            <div class="h-10 w-10 bg-rose-50 rounded-lg flex items-center justify-center text-rose-600 border border-rose-100 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/></svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                    Terminate Administrative Access
                </h2>
                <p class="mt-0.5 text-xs font-medium text-slate-500">
                    Permanently revoke all clinical privileges and purge associated local data.
                </p>
            </div>
        </header>

        <div class="bg-rose-50 border border-rose-100 rounded-xl p-5 mb-6">
            <div class="flex gap-3">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <p class="text-xs font-semibold text-rose-800 leading-relaxed">
                    <span class="block font-bold uppercase tracking-wider mb-1">Irreversible Action:</span>
                    Account termination will result in the immediate and permanent removal of all assigned resources, clinical logs, and system preferences. This action cannot be rescinded.
                </p>
            </div>
        </div>

        <button 
            @click="confirmUserDeletion"
            class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm transition-all active:scale-[0.98]"
        >
            Terminate Account
        </button>

        <Modal :show="confirmingUserDeletion" @close="closeModal">
            <div class="p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Confirm Deletion</h2>
                        <p class="text-sm font-medium text-slate-500">Security verification required to proceed.</p>
                    </div>
                </div>

                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    To authorize the final termination of this administrative account, please provide your current security credential.
                </p>

                <div class="space-y-4">
                    <div>
                        <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-slate-500 mb-2">Administrative Password</label>
                        <input
                            id="password"
                            ref="passwordInput"
                            v-model="form.password"
                            type="password"
                            class="w-full border-slate-200 rounded-lg text-sm font-medium focus:border-rose-500 focus:ring-rose-500/10 shadow-sm"
                            placeholder="Enter password to verify"
                            @keyup.enter="deleteUser"
                        />
                        <p v-if="form.errors.password" class="mt-2 text-[10px] font-bold uppercase tracking-wide text-rose-600">
                            {{ form.errors.password }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end gap-3">
                    <button 
                        @click="closeModal" 
                        class="px-5 py-2.5 text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors"
                    >
                        Abort Request
                    </button>

                    <button
                        class="bg-rose-600 hover:bg-rose-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm transition-all flex items-center gap-2 disabled:opacity-50"
                        :disabled="form.processing"
                        @click="deleteUser"
                    >
                        <span v-if="form.processing">Processing...</span>
                        <span v-else>Finalize Deletion</span>
                    </button>
                </div>
            </div>
        </Modal>
    </section>
</template>