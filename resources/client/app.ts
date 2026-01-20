import './bootstrap';
import '../css/app.css';
import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

createInertiaApp({
    resolve: async (name: string) => {
        const page = await resolvePageComponent(
            `./features/${name}.vue`,
            import.meta.glob('./features/**/*.vue')
        );
        return page as any;
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props)})
            .use(plugin);

        app.config.errorHandler = (err, instance, info) => {
            console.error('Vue error:', err);
            console.error('Component:', instance);
            console.error('Info:', info);
        };

        app.mount(el);
    }
}).catch(err => {
    console.error('Inertia initialization error:', err);
});
