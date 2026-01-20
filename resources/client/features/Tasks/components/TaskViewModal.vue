<script setup lang="ts">
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'

interface TaskNote {
    id: number
    content: string
    created_at: string
}

interface Task {
    id: number
    title: string
    description: string | null
    priority: 'normal' | 'high' | 'urgent'
    created_at: string
    notes?: TaskNote[]
}

interface Props {
    show: boolean
    task: Task | null
    loading: boolean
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

const showNoteForm = ref(false)
const noteForm = useForm({
    content: ''
})

const handleAddNote = () => {
    if (!props.task) return
    noteForm.post(`/tasks/${props.task.id}/notes`, {
        preserveScroll: true,
        onSuccess: () => {
            noteForm.reset()
            showNoteForm.value = false
        }
    })
}

const handleDeleteNote = (noteId: number) => {
    if (!props.task) return
    useForm({}).delete(`/tasks/${props.task.id}/notes/${noteId}`, {
        preserveScroll: true
    })
}

const getBackgroundColor = computed(() => {
    if (!props.task) return props.colors.normal
    switch (props.task.priority) {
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

const getPriorityLabel = computed(() => {
    if (!props.task) return ''
    switch (props.task.priority) {
        case 'normal':
            return 'Normal'
        case 'high':
            return 'Alta'
        case 'urgent':
            return 'Urgente'
        default:
            return ''
    }
})

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const handleClose = () => {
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
                    v-if="loading"
                    class="w-full max-w-2xl rounded-2xl shadow-2xl p-8 bg-white flex items-center justify-center"
                >
                    <div class="flex flex-col items-center gap-4">
                        <svg class="animate-spin h-10 w-10 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-gray-600 font-medium">Carregando...</span>
                    </div>
                </div>

                <div
                    v-else-if="task"
                    :class="[
                        'w-full max-w-2xl rounded-2xl shadow-2xl transition-colors duration-300 p-8',
                        getBackgroundColor
                    ]"
                    @click.stop
                >
                    <div class="flex items-start justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 pr-4">
                            {{ task.title }}
                        </h2>
                        <button
                            type="button"
                            @click="handleClose"
                            class="p-2 text-gray-600 hover:text-gray-800 hover:bg-black/10 rounded-lg transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="mb-6">
                        <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">
                            {{ task.description || 'Sem descrição' }}
                        </p>
                    </div>

                    <!-- Notes Section -->
                    <div v-if="task.notes && task.notes.length > 0" class="mb-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Anotações</h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            <div
                                v-for="note in task.notes"
                                :key="note.id"
                                class="flex items-start justify-between gap-2 p-3 bg-white/40 rounded-lg"
                            >
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ note.content }}</p>
                                    <span class="text-xs text-gray-500 mt-1 block">
                                        {{ formatDate(note.created_at) }}
                                    </span>
                                </div>
                                <button
                                    type="button"
                                    @click="handleDeleteNote(note.id)"
                                    class="p-1 text-gray-500 hover:text-red-600 hover:bg-red-100 rounded transition-colors shrink-0"
                                    title="Excluir anotação"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Add Note Form -->
                    <div class="mb-6">
                        <div v-if="showNoteForm" class="space-y-2">
                            <textarea
                                v-model="noteForm.content"
                                rows="3"
                                placeholder="Escreva sua anotação..."
                                class="w-full px-3 py-2 text-sm text-gray-800 bg-white/50 border border-gray-400/30 rounded-lg focus:outline-none focus:border-gray-600/50 resize-none"
                            ></textarea>
                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    @click="handleAddNote"
                                    :disabled="noteForm.processing || !noteForm.content.trim()"
                                    class="px-4 py-1.5 text-sm text-white bg-gray-800 rounded-lg font-medium hover:bg-gray-900 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    {{ noteForm.processing ? 'Salvando...' : 'Adicionar' }}
                                </button>
                                <button
                                    type="button"
                                    @click="showNoteForm = false; noteForm.reset()"
                                    class="px-4 py-1.5 text-sm text-gray-700 bg-white/50 rounded-lg font-medium hover:bg-white/70 transition-colors"
                                >
                                    Cancelar
                                </button>
                            </div>
                        </div>
                        <button
                            v-else
                            type="button"
                            @click="showNoteForm = true"
                            class="flex items-center gap-2 px-3 py-1.5 text-sm text-gray-700 bg-white/40 rounded-lg font-medium hover:bg-white/60 transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Adicionar anotação
                        </button>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-600/20">
                        <span
                            :class="[
                                'px-3 py-1 text-sm font-medium rounded-full',
                                task.priority === 'urgent' ? 'bg-red-600/20 text-red-800' :
                                task.priority === 'high' ? 'bg-orange-600/20 text-orange-800' :
                                'bg-blue-600/20 text-blue-800'
                            ]"
                        >
                            {{ getPriorityLabel }}
                        </span>
                        <span class="text-sm text-gray-600">
                            Criado em {{ formatDate(task.created_at) }}
                        </span>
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
