<!-- resources/js/Layouts/GuestLayout.vue -->
<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gray-100 px-4">

        <!-- LOGO -->
        <div class="mb-6">
            
        </div>

        <!-- CARD -->
        <div class="w-full sm:max-w-md bg-white shadow-md rounded-lg p-6">
            <slot />
        </div>

    </div>
</template>