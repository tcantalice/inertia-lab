import { PageProps as InertiaPageProps } from '@inertiajs/core'
import { AxiosInstance } from 'axios'

declare global {
    interface Window {
        axios: AxiosInstance
    }
}

export interface PageProps extends InertiaPageProps {
    // Adicione aqui props globais compartilhadas entre todas as páginas
    // Exemplo:
    // auth: {
    //     user: User
    // }
}
