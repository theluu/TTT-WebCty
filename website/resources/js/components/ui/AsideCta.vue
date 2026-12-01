<script setup>
import { Link } from '@inertiajs/vue3';
import { useLinks } from '../../lib/links';
import { useT } from '../../lib/i18n';

defineProps({ heading: String, text: String });
const t = useT();
const { href } = useLinks();
</script>

<template>
    <aside class="aside-cta">
        <div class="card" style="background: #0a1a3a; border-color: #0a1a3a; color: #eaf1ff">
            <h3 style="color: #fff">{{ heading || t('Interested in this product?') }}</h3>
            <p style="color: #a9bad8; margin: 8px 0 18px">{{ text || t('Tell us about your requirements and we will follow up.') }}</p>
            <Link class="btn" :href="href('contact')">{{ t('Get a Proposal') }}</Link>
            <Link class="btn o" style="margin-top: 10px; color: #fff; border-color: #fff" :href="href('contact#form')">{{ t('Book a Consultation') }}</Link>
            <slot />
        </div>
    </aside>
</template>
