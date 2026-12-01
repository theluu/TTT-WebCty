<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useLinks } from '../../lib/links';
import { useT } from '../../lib/i18n';

const open = defineModel({ type: Boolean });
defineProps({ setCloseButton: Function });
const page = usePage();
const t = useT();
const { href } = useLinks();
const items = computed(() => page.props.menus?.header ?? []);
const close = () => (open.value = false);
</script>

<template>
    <div id="dr" class="dr" :class="{ open }" :aria-hidden="!open" :inert="!open || undefined" @click.self="close">
        <div class="dp" role="dialog" aria-modal="true" :aria-label="t('Menu')">
            <button :ref="setCloseButton" class="x" type="button" :aria-label="t('Close menu')" @click="close">&times;</button>
            <nav :aria-label="t('Mobile')">
                <component
                    :is="item.external ? 'a' : Link"
                    v-for="item in items"
                    :key="item.href"
                    :href="item.href"
                    :class="{ on: item.active }"
                    :aria-current="item.active ? 'page' : undefined"
                    @click="close"
                    >{{ item.label }}</component
                >
            </nav>
            <div class="lgs">
                <b>{{ t('LANGUAGE') }}</b>
                <a
                    v-for="o in page.props.locales"
                    :key="o.code"
                    :href="page.props.alternates?.[o.code]"
                    :hreflang="o.hreflang"
                    :lang="o.code"
                    :aria-current="o.code === page.props.locale ? 'true' : undefined"
                    >{{ o.native }}</a
                >
            </div>
            <Link class="btn" :href="href('contact')" @click="close">{{ t('Get a Proposal') }}</Link>
            <Link class="btn o" :href="href('contact#form')" @click="close">{{ t('Book a Consultation') }}</Link>
        </div>
    </div>
</template>
