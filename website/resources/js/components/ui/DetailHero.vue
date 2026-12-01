<script setup>
import { Link } from '@inertiajs/vue3';
import { useT } from '../../lib/i18n';

defineProps({ title: String, lead: String, eyebrow: String, crumbs: { type: Array, default: () => [] }, fallback: Boolean });
const t = useT();
</script>

<template>
    <div class="hero s wh">
        <div class="w">
            <nav v-if="crumbs.length" class="crumbs" aria-label="Breadcrumb">
                <template v-for="(c, i) in crumbs" :key="i">
                    <Link v-if="c.href" :href="c.href">{{ c.label }}</Link><span v-else aria-current="page">{{ c.label }}</span>
                    <span v-if="i < crumbs.length - 1" aria-hidden="true">/</span>
                </template>
            </nav>
            <div v-if="eyebrow" class="eb">{{ eyebrow }}</div>
            <h1>{{ title }}</h1>
            <div class="bar" />
            <p v-if="lead" class="lead">{{ lead }}</p>
            <p v-if="fallback" class="tbc" style="margin-top: 14px">{{ t('This page is not yet available in your language. Showing the English version.') }}</p>
            <slot />
        </div>
    </div>
</template>
