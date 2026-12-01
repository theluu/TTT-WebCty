import SiteLayout from '../layouts/SiteLayout.vue';

const pages = import.meta.glob('../pages/**/*.vue');

export async function resolvePage(name) {
    const loader = pages[`../pages/${name}.vue`];
    if (!loader) throw new Error(`Page not found: ${name}`);
    const page = await loader();
    page.default.layout ??= SiteLayout;
    return page;
}
