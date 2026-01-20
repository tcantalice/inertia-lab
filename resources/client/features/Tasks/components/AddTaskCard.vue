<script setup lang="ts">
const emit = defineEmits<{
    click: []
}>()
</script>

<template>
    <div
        @click="emit('click')"
        class="relative w-48 h-48 p-4 rounded-lg shadow-lg bg-gray-200 border-2 border-dashed border-gray-400 transition-all hover:scale-105 hover:shadow-xl hover:bg-gray-300 cursor-pointer flex items-center justify-center group"
    >
        <div class="text-center">
            <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-gray-400 group-hover:bg-gray-500 transition-colors flex items-center justify-center">
                <svg
                    class="w-7 h-7 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 4v16m8-8H4"
                    />
                </svg>
            </div>
            <p class="text-gray-600 group-hover:text-gray-700 font-medium text-sm">
                Nova Tarefa
            </p>
        </div>
    </div>
</template>
