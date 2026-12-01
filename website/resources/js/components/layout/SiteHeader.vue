<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useHeaderScroll } from '../../composables/useHeaderScroll';
import { useLinks } from '../../lib/links';
import { useT } from '../../lib/i18n';
import LangDropdown from './LangDropdown.vue';

defineProps({ drawerOpen: Boolean });
const emit = defineEmits(['open-drawer']);
const page = usePage();
const t = useT();
const { href } = useLinks();
const { scrolled } = useHeaderScroll();
const items = computed(() => page.props.menus?.header ?? []);
</script>

<template>
    <header :class="{ sc: scrolled }">
        <div class="w nav">
            <Link class="lgo" :href="href('home')" :aria-label="t('Thuan Thanh Tech home')">
                <img src="/images/logo-3t.png" alt="Thuan Thanh Tech" width="151" height="44" />
            </Link>
            <nav :aria-label="t('Main')">
                <component
                    :is="item.external ? 'a' : Link"
                    v-for="item in items"
                    :key="item.href"
                    :href="item.href"
                    :class="{ on: item.active }"
                    :aria-current="item.active ? 'page' : undefined"
                    :target="item.new_tab ? '_blank' : undefined"
                    :rel="item.new_tab ? 'noopener' : undefined"
                    >{{ item.label }}</component
                >
            </nav>
            <LangDropdown />
            <Link class="btn n" :href="href('contact#form')">{{ t('Book a Consultation') }}</Link>
            <button class="burger" type="button" :aria-label="t('Open menu')" :aria-expanded="drawerOpen" aria-controls="dr" @click="emit('open-drawer')">&#9776;</button>
        </div>
    </header>
</template>
