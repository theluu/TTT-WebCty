import { onBeforeUnmount, onMounted, ref } from 'vue';

/** Header shadow after scrolling + subtle hero illustration parallax (as in the original). */
export function useHeaderScroll() {
    const scrolled = ref(false);
    const onScroll = () => {
        scrolled.value = window.scrollY > 8;
        const art = document.querySelector('.art');
        if (art && window.scrollY < 900 && !window.matchMedia('(prefers-reduced-motion:reduce)').matches) {
            art.style.transform = `translateY(${window.scrollY * 0.05}px)`;
        }
    };
    onMounted(() => {
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    });
    onBeforeUnmount(() => window.removeEventListener('scroll', onScroll));
    return { scrolled };
}
