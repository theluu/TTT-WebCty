import '../css/fonts.css';
import '../css/app.css';
import { createSSRApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePage } from './lib/pages';

createInertiaApp({
    title: (title) => title,
    resolve: resolvePage,
    setup({ el, App, props, plugin }) {
        // createSSRApp hydrates the server-rendered markup instead of replacing it.
        createSSRApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: { color: '#E4002B' },
});
