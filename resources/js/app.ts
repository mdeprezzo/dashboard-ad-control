import '../css/main.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, DefineComponent, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

import ThemeProvider from '@/components/layouts/ThemeProvider.vue'
import SidebarProvider from '@/components/layouts/SidebarProvider.vue'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob<DefineComponent>('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        createApp({
            render: () =>
                h(ThemeProvider, {}, () =>
                    h(SidebarProvider, {}, () =>
                        h(App, props)
                    )
                )
        })
        .use(plugin)
        .use(ZiggyVue)
        .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
