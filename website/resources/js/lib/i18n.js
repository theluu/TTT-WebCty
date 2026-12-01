import { usePage } from '@inertiajs/vue3';

/** Translate a UI string (Laravel JSON translation keys are the English source text). */
export function useT() {
    const page = usePage();
    return (key, replace = {}) => {
        let s = page.props.translations?.[key] ?? key;
        for (const [k, v] of Object.entries(replace)) s = s.replaceAll(':' + k, v);
        return s;
    };
}
