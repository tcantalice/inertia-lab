<script setup lang="ts">
interface Task {
    id: number
    title: string
    description: string | null
    priority: 'normal' | 'high' | 'urgent'
    created_at: string
}

interface Props {
    task: Task
    colors: {
        normal: string
        high: string
        urgent: string
    }
}

const props = defineProps<Props>()
const emit = defineEmits<{
    click: [taskId: number]
}>()

const handleClick = () => {
    emit('click', props.task.id)
}

const getPriorityColor = (priority: string) => {
    switch (priority) {
        case 'normal':
            return props.colors.normal
        case 'high':
            return props.colors.high
        case 'urgent':
            return props.colors.urgent
        default:
            return props.colors.normal
    }
}

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    })
}
</script>

<template>
    <div
        :class="[
            'relative w-48 h-48 p-4 rounded-lg shadow-md hover:shadow-2xl transition-all duration-300 hover:-rotate-1 cursor-pointer',
            getPriorityColor(task.priority)
        ]"
        style="box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.15);"
        @click="handleClick"
    >
        <div
            class="absolute top-0 right-0 w-0 h-0 opacity-30"
            style="
                border-left: 25px solid transparent;
                border-top: 25px solid rgba(0, 0, 0, 0.2);
                border-top-right-radius: 0.5rem;
            "
        ></div>

        <div class="flex flex-col h-full">
            <h3 class="text-base font-bold text-gray-800 mb-2 line-clamp-2 drop-shadow-sm">
                {{ task.title }}
            </h3>

            <p class="text-gray-700 text-xs flex-grow overflow-hidden line-clamp-4 leading-relaxed">
                {{ task.description || 'Sem descrição' }}
            </p>

            <div class="mt-2 pt-2 border-t border-gray-600/20">
                <p class="text-[10px] text-gray-700 font-medium">
                    {{ formatDate(task.created_at) }}
                </p>
            </div>
        </div>
    </div>
</template>
