<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

interface Props {
    colors: {
        normal: string
        high: string
        urgent: string
    }
}

const props = defineProps<Props>()

const form = useForm({
    color_normal: props.colors.normal,
    color_high: props.colors.high,
    color_urgent: props.colors.urgent,
})

const showSuccessMessage = ref(false)

const colorOptions = [
    { value: 'bg-blue-300', label: 'Azul Claro', color: '#93c5fd' },
    { value: 'bg-blue-400', label: 'Azul', color: '#60a5fa' },
    { value: 'bg-blue-500', label: 'Azul Escuro', color: '#3b82f6' },
    { value: 'bg-green-300', label: 'Verde Claro', color: '#86efac' },
    { value: 'bg-green-400', label: 'Verde', color: '#4ade80' },
    { value: 'bg-green-500', label: 'Verde Escuro', color: '#22c55e' },
    { value: 'bg-yellow-300', label: 'Amarelo Claro', color: '#fde047' },
    { value: 'bg-yellow-400', label: 'Amarelo', color: '#facc15' },
    { value: 'bg-orange-300', label: 'Laranja Claro', color: '#fdba74' },
    { value: 'bg-orange-400', label: 'Laranja', color: '#fb923c' },
    { value: 'bg-orange-500', label: 'Laranja Escuro', color: '#f97316' },
    { value: 'bg-red-200', label: 'Vermelho Muito Claro', color: '#fecaca' },
    { value: 'bg-red-300', label: 'Vermelho Claro', color: '#fca5a5' },
    { value: 'bg-red-400', label: 'Vermelho', color: '#f87171' },
    { value: 'bg-red-500', label: 'Vermelho Escuro', color: '#ef4444' },
    { value: 'bg-pink-300', label: 'Rosa Claro', color: '#f9a8d4' },
    { value: 'bg-pink-400', label: 'Rosa', color: '#f472b6' },
    { value: 'bg-purple-300', label: 'Roxo Claro', color: '#d8b4fe' },
    { value: 'bg-purple-400', label: 'Roxo', color: '#c084fc' },
    { value: 'bg-indigo-300', label: 'Índigo Claro', color: '#a5b4fc' },
    { value: 'bg-indigo-400', label: 'Índigo', color: '#818cf8' },
    { value: 'bg-cyan-300', label: 'Ciano Claro', color: '#67e8f9' },
    { value: 'bg-cyan-400', label: 'Ciano', color: '#22d3ee' },
]

const handleSubmit = () => {
    form.post('/settings', {
        preserveScroll: true,
        onSuccess: () => {
            showSuccessMessage.value = true
            setTimeout(() => {
                showSuccessMessage.value = false
            }, 3000)
        }
    })
}
</script>

<template>
    <Head title="Configurações" />

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <!-- Success Message -->
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0 translate-y-[-1rem]"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-[-1rem]"
        >
            <div
                v-if="showSuccessMessage"
                class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-medium">Configurações salvas com sucesso!</span>
            </div>
        </Transition>

        <div class="max-w-4xl mx-auto">
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-900 mb-2">
                        Configurações
                    </h1>
                    <p class="text-gray-600">
                        Personalize as cores das prioridades das tarefas
                    </p>
                </div>
                <Link
                    href="/"
                    class="px-4 py-2 text-gray-700 bg-white rounded-lg font-medium hover:bg-gray-50 transition-colors shadow-sm border border-gray-200"
                >
                    Voltar
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8">
                <form @submit.prevent="handleSubmit" class="space-y-8">
                    <!-- Normal Priority -->
                    <div>
                        <label class="block text-lg font-semibold text-gray-800 mb-3">
                            Prioridade Normal
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            <button
                                v-for="color in colorOptions"
                                :key="'normal-' + color.value"
                                type="button"
                                @click="form.color_normal = color.value"
                                :class="[
                                    'relative h-20 rounded-lg transition-all border-4',
                                    form.color_normal === color.value
                                        ? 'border-gray-800 scale-105 shadow-lg'
                                        : 'border-gray-200 hover:border-gray-400',
                                    color.value
                                ]"
                            >
                                <span class="sr-only">{{ color.label }}</span>
                                <div v-if="form.color_normal === color.value" class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- High Priority -->
                    <div>
                        <label class="block text-lg font-semibold text-gray-800 mb-3">
                            Prioridade Alta
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            <button
                                v-for="color in colorOptions"
                                :key="'high-' + color.value"
                                type="button"
                                @click="form.color_high = color.value"
                                :class="[
                                    'relative h-20 rounded-lg transition-all border-4',
                                    form.color_high === color.value
                                        ? 'border-gray-800 scale-105 shadow-lg'
                                        : 'border-gray-200 hover:border-gray-400',
                                    color.value
                                ]"
                            >
                                <span class="sr-only">{{ color.label }}</span>
                                <div v-if="form.color_high === color.value" class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>

                    <!-- Urgent Priority -->
                    <div>
                        <label class="block text-lg font-semibold text-gray-800 mb-3">
                            Prioridade Urgente
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                            <button
                                v-for="color in colorOptions"
                                :key="'urgent-' + color.value"
                                type="button"
                                @click="form.color_urgent = color.value"
                                :class="[
                                    'relative h-20 rounded-lg transition-all border-4',
                                    form.color_urgent === color.value
                                        ? 'border-gray-800 scale-105 shadow-lg'
                                        : 'border-gray-200 hover:border-gray-400',
                                    color.value
                                ]"
                            >
                                <span class="sr-only">{{ color.label }}</span>
                                <div v-if="form.color_urgent === color.value" class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </button>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-200">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full px-6 py-3 text-white bg-gray-800 rounded-lg font-semibold hover:bg-gray-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                        >
                            <svg
                                v-if="form.processing"
                                class="animate-spin h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                            >
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>{{ form.processing ? 'Salvando...' : 'Salvar Configurações' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
