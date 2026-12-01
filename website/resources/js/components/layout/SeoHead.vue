<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const seo = computed(() => page.props.seo ?? {});
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>
        <meta head-key="description" name="description" :content="seo.description" />
        <meta head-key="robots" name="robots" :content="seo.robots ?? 'index,follow'" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />
        <link v-for="alt in seo.hreflang ?? []" :key="'hl-' + alt.hreflang" :head-key="'hl-' + alt.hreflang" rel="alternate" :hreflang="alt.hreflang" :href="alt.href" />
        <meta head-key="og:type" property="og:type" :content="seo.og_type ?? 'website'" />
        <meta head-key="og:site_name" property="og:site_name" content="Thuan Thanh Tech" />
        <meta head-key="og:title" property="og:title" :content="seo.title" />
        <meta head-key="og:description" property="og:description" :content="seo.description" />
        <meta head-key="og:url" property="og:url" :content="seo.canonical" />
        <meta head-key="og:locale" property="og:locale" :content="seo.og_locale" />
        <meta v-if="seo.image" head-key="og:image" property="og:image" :content="seo.image" />
        <meta head-key="twitter:card" name="twitter:card" :content="seo.image ? 'summary_large_image' : 'summary'" />
    </Head>
</template>
