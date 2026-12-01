import { usePage } from '@inertiajs/vue3';

/**
 * Resolve an admin-entered link target to a URL:
 *  - "contact", "services.index" … → named route (in the current locale)
 *  - "contact#form" → named route + hash
 *  - "#roles" → in-page anchor
 *  - "https://…" / "/…" → as is
 */
export function useLinks() {
    const page = usePage();
    const href = (target) => {
        if (!target) return '#';
        if (target.startsWith('#') || target.startsWith('http') || target.startsWith('/') || target.startsWith('mailto:') || target.startsWith('tel:')) return target;
        const [name, hash] = target.split('#');
        const url = page.props.routes?.[name];
        if (!url) return '#';
        return hash ? `${url}#${hash}` : url;
    };
    const isExternal = (target) => typeof target === 'string' && target.startsWith('http');
    return { href, isExternal };
}
