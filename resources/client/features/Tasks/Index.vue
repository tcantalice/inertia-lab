<script setup lang="ts">
import { ref, watch } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import TaskCard from './components/TaskCard.vue'
import AddTaskCard from './components/AddTaskCard.vue'
import TaskModal from './components/TaskModal.vue'
import TaskViewModal from './components/TaskViewModal.vue'

interface Task {
    id: number
    title: string
    description: string | null
    priority: 'normal' | 'high' | 'urgent'
    created_at: string
}

interface Props {
    tasks: Task[]
    colors: {
        normal: string
        high: string
        urgent: string
    }
    selectedTask?: Task | null
}

const props = defineProps<Props>()

const showModal = ref(false)
const showViewModal = ref(false)
const currentTask = ref<Task | null>(null)
const loadingTask = ref(false)

watch(() => props.selectedTask, (task) => {
    if (task) {
        currentTask.value = task
        loadingTask.value = false
        showViewModal.value = true
    }
}, { immediate: true })

const handleAddTask = () => {
    showModal.value = true
}

const handleCloseModal = () => {
    showModal.value = false
}

const handleCardClick = (taskId: number) => {
    showViewModal.value = true
    loadingTask.value = true
    currentTask.value = null

    router.get(`/tasks/${taskId}`, {}, {
        preserveState: true,
        preserveScroll: true,
        only: ['selectedTask'],
    })
}

const handleCloseViewModal = () => {
    showViewModal.value = false
    currentTask.value = null

    router.get('/', {}, {
        preserveState: true,
        preserveScroll: true,
        only: ['selectedTask'],
    })
}
</script>

<template>
    <Head title="TODO List" />

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1800px] mx-auto">
            <div class="relative text-center mb-12">
                <Link
                    href="/settings"
                    class="absolute right-0 top-0 p-3 text-gray-600 hover:text-gray-900 hover:bg-white rounded-lg transition-all"
                    title="Configurações"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </Link>

                <h1 class="text-4xl font-bold text-gray-900 mb-2">
                    Minhas Tarefas
                </h1>
                <p class="text-gray-600">
                    Organize suas tarefas com post-its coloridos
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 2xl:grid-cols-8 gap-6 justify-items-center">
                <AddTaskCard @click="handleAddTask" />

                <TaskCard
                    v-for="task in tasks"
                    :key="task.id"
                    :task="task"
                    :colors="colors"
                    @click="handleCardClick"
                />
            </div>

            <div v-if="tasks.length === 0" class="text-center mt-12">
                <p class="text-gray-500 text-lg">
                    Nenhuma tarefa encontrada. Clique no card com + para criar sua primeira tarefa!
                </p>
            </div>
        </div>

        <TaskModal :show="showModal" @close="handleCloseModal" :colors="colors" />
        <TaskViewModal
            :show="showViewModal"
            :task="currentTask"
            :loading="loadingTask"
            :colors="colors"
            @close="handleCloseViewModal"
        />
    </div>
</template>
