<script setup>
import { nextTick, onBeforeUnmount, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import SiteHeader from '../components/layout/SiteHeader.vue';
import MobileDrawer from '../components/layout/MobileDrawer.vue';
import SiteFooter from '../components/layout/SiteFooter.vue';
import SeoHead from '../components/layout/SeoHead.vue';
import { runReveal } from '../composables/useReveal';
import { useDrawer } from '../composables/useDrawer';
import { useT } from '../lib/i18n';

const t = useT();
const { open, closeButton } = useDrawer();
let off = null;

onMounted(() => {
    runReveal();
    off = router.on('navigate', () => {
        open.value = false;
        nextTick(runReveal);
    });
});
onBeforeUnmount(() => off?.());
</script>

<template>
    <SeoHead />
    <a class="skip" href="#top">{{ t('Skip to content') }}</a>
    <SiteHeader :drawer-open="open" @open-drawer="open = true" />
    <MobileDrawer v-model="open" :set-close-button="(el) => (closeButton = el)" />
    <main id="top">
        <slot />
    </main>
    <SiteFooter />
</template>
