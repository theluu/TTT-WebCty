<script setup>
import { Link } from '@inertiajs/vue3';
import SectionHead from '../ui/SectionHead.vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
const colors = ['c1', 'c2', 'c3'];
</script>

<template>
<section :class="data.theme || 'wh'" id="models">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div class="g3">
                <div v-for="(s, i) in data.services" :key="s.slug" class="card" :class="s.color || colors[i % 3]">
                    <h3>{{ s.short_title }}</h3>
                    <p>{{ s.summary || s.excerpt }}</p>
                    <Link class="link" :href="s.url">{{ t('Learn more') }}</Link>
                </div>
            </div>
        </div>
    </section>
</template>
