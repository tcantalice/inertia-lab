# Configuração TypeScript

Este projeto está configurado com TypeScript para Laravel + Inertia.js + Vue 3.

## Estrutura de Arquivos

```
resources/client/
├── app.ts                 # Arquivo principal da aplicação
├── bootstrap.ts           # Bootstrap do Axios
├── features/             # Componentes Vue das páginas
│   └── Welcome.vue       # Exemplo de componente
└── types/                # Definições de tipos
    ├── global.d.ts       # Tipos globais e PageProps
    └── vite-env.d.ts     # Tipos do Vite e módulos Vue
```

## Scripts Disponíveis

- `yarn dev` - Inicia o servidor de desenvolvimento
- `yarn build` - Faz type-check e build de produção
- `yarn type-check` - Executa verificação de tipos sem build

## Como Criar Componentes Vue com TypeScript

### Componente Básico

```vue
<script setup lang="ts">
import { Head } from '@inertiajs/vue3'

interface Props {
    title: string
    description?: string
}

const props = defineProps<Props>()
</script>

<template>
    <Head :title="title" />
    <div>{{ description }}</div>
</template>
```

### Usando PageProps Globais

```vue
<script setup lang="ts">
import { PageProps } from '@/types/global'

// Para acessar props compartilhadas do Inertia
defineProps<PageProps>()
</script>
```

### Com Refs e Reactive

```vue
<script setup lang="ts">
import { ref, reactive } from 'vue'

interface User {
    name: string
    email: string
}

const count = ref<number>(0)
const user = reactive<User>({
    name: 'John',
    email: 'john@example.com'
})
</script>
```

## Configuração de Tipos Globais

Edite `resources/client/types/global.d.ts` para adicionar tipos compartilhados:

```typescript
export interface PageProps extends InertiaPageProps {
    auth: {
        user: {
            id: number
            name: string
            email: string
        }
    }
    flash: {
        success?: string
        error?: string
    }
}
```

## Path Aliases

O alias `@` está configurado para apontar para `resources/client`:

```typescript
import MyComponent from '@/components/MyComponent.vue'
import { MyType } from '@/types/custom'
```

## Type Checking

O TypeScript está configurado em modo strict. Para verificar tipos:

```bash
yarn type-check
```

O build de produção também executa type-check automaticamente.
