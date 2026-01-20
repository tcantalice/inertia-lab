<script setup lang="ts">
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'

interface Props {
    show: boolean
    colors: {
        normal: string
        high: string
        urgent: string
    }
}

const props = defineProps<Props>()
const emit = defineEmits<{
    close: []
}>()

const form = useForm({
    title: '',
    description: '',
    priority: 'normal' as 'normal' | 'high' | 'urgent',
    notes: [] as string[]
})

const newNote = ref('')

const addNote = () => {
    if (newNote.value.trim()) {
        form.notes.push(newNote.value.trim())
        newNote.value = ''
    }
}

const removeNote = (index: number) => {
    form.notes.splice(index, 1)
}

const getBackgroundColor = computed(() => {
    switch (form.priority) {
        case 'normal':
            return props.colors.normal
        case 'high':
            return props.colors.high
        case 'urgent':
            return props.colors.urgent
        default:
            return props.colors.normal
    }
})

const handleSubmit = () => {
    form.post('/tasks', {
        onSuccess: () => {
            form.reset()
            emit('close')
        }
    })
}

const handleClose = () => {
    form.reset()
    newNote.value = ''
    emit('close')
}
</script>

<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="show"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50"
                @click.self="handleClose"
            >
                <div
                    :class="[
                        'w-full max-w-2xl rounded-2xl shadow-2xl transition-colors duration-300 p-8',
                        getBackgroundColor
                    ]"
                    @click.stop
                >
                    <!-- Header -->
                    <div class="mb-6">
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="Nova tarefa..."
                            class="w-full px-0 py-2 text-2xl font-bold text-gray-800 bg-transparent border-0 focus:outline-none placeholder-gray-600/60"
                            autofocus
                        />
                        <p v-if="form.errors.title" class="mt-2 text-sm text-red-700">{{ form.errors.title }}</p>
                    </div>

                    <!-- Body -->
                    <div class="mb-6">
                        <textarea
                            v-model="form.description"
                            rows="4"
                            placeholder="Descrição da tarefa..."
                            class="w-full px-0 py-2 text-gray-800 bg-transparent border-0 focus:outline-none resize-none placeholder-gray-600/60"
                        ></textarea>
                        <p v-if="form.errors.description" class="mt-2 text-sm text-red-700">{{ form.errors.description }}</p>
                    </div>

                    <!-- Notes Section -->
                    <div class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-2">Anotações</h3>

                        <!-- Existing Notes -->
                        <div v-if="form.notes.length > 0" class="space-y-2 mb-3 max-h-32 overflow-y-auto">
                            <div
                                v-for="(note, index) in form.notes"
                                :key="index"
                                class="flex items-start justify-between gap-2 p-2 bg-white/40 rounded-lg"
                            >
                                <p class="text-sm text-gray-700 flex-1">{{ note }}</p>
                                <button
                                    type="button"
                                    @click="removeNote(index)"
                                    class="p-1 text-gray-500 hover:text-red-600 hover:bg-red-100 rounded transition-colors shrink-0"
                                    title="Remover anotação"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Add Note Input -->
                        <div class="flex gap-2">
                            <input
                                v-model="newNote"
                                type="text"
                                placeholder="Adicionar anotação..."
                                class="flex-1 px-3 py-2 text-sm text-gray-800 bg-white/50 border border-gray-400/30 rounded-lg focus:outline-none focus:border-gray-600/50"
                                @keyup.enter="addNote"
                            />
                            <button
                                type="button"
                                @click="addNote"
                                :disabled="!newNote.trim()"
                                class="px-3 py-2 text-sm text-gray-700 bg-white/50 rounded-lg font-medium hover:bg-white/70 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex items-center justify-between gap-4">
                        <select
                            v-model="form.priority"
                            class="px-4 py-2 text-gray-800 bg-white/30 border-2 border-gray-400/30 rounded-lg focus:outline-none focus:border-gray-600/50 transition-colors font-medium"
                        >
                            <option value="normal">Normal</option>
                            <option value="high">Alta</option>
                            <option value="urgent">Urgente</option>
                        </select>

                        <button
                            type="button"
                            @click="handleSubmit"
                            :disabled="form.processing"
                            class="px-8 py-2 text-white bg-gray-800 rounded-lg font-medium hover:bg-gray-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ form.processing ? 'Salvando...' : 'Salvar' }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-active .max-w-2xl,
.modal-leave-active .max-w-2xl {
    transition: transform 0.3s ease;
}

.modal-enter-from .max-w-2xl,
.modal-leave-to .max-w-2xl {
    transform: scale(0.9);
}
</style>
