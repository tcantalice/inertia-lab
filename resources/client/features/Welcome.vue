<script setup lang="ts">
import { Head } from '@inertiajs/vue3'

interface Props {
    title?: string
}

defineProps<Props>()
</script>

<template>
    <Head title="Welcome" />

    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                {{ title || 'Welcome to Laravel + Inertia + Vue 3 + TypeScript' }}
            </h1>
            <p class="text-gray-600">
                Your TypeScript setup is ready!
            </p>
        </div>
    </div>
</template>
