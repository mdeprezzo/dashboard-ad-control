import '../css/main.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { i18n, loadLocaleMessages } from './i18n/locales'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, DefineComponent, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

import store from '@/store'

import ThemeProvider from '@/components/layouts/ThemeProvider.vue'
import SidebarProvider from '@/components/layouts/SidebarProvider.vue'

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

loadLocaleMessages(i18n, 'it').then(() => {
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
            .use(store)
            .use(plugin)
            .use(i18n)
            .use(ZiggyVue)
            .mount(el);
        },
        progress: {
            color: '#4B5563',
        },
    })
});
