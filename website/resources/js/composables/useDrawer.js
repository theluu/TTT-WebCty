import { nextTick, ref, watch } from 'vue';

/** Mobile drawer: aria state, body scroll lock, focus on close button, Esc to close. */
export function useDrawer() {
    const open = ref(false);
    const closeButton = ref(null);
    const onKey = (e) => {
        if (e.key === 'Escape') open.value = false;
    };
    watch(open, async (o) => {
        document.body.style.overflow = o ? 'hidden' : '';
        if (o) {
            document.addEventListener('keydown', onKey);
            await nextTick();
            closeButton.value?.focus();
        } else {
            document.removeEventListener('keydown', onKey);
        }
    });
    return { open, closeButton };
}
