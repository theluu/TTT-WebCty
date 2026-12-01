<script setup>
import Cover from '../ui/Cover.vue';
import SectionHead from '../ui/SectionHead.vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
</script>

<template>
<section :class="data.theme || 'dk2'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div class="g3">
                <div v-for="c in data.items" :key="c.slug" class="card">
                    <div class="cv"><Cover :image="c.image" :variant="c.cover" /></div>
                    <div class="tag">{{ c.title }}</div>
                    <p v-if="data.variant !== 'compact' && c.summary" style="white-space: pre-line">{{ c.summary }}</p>
                    <div v-if="c.tags?.length" class="chips" style="margin-top: 10px"><i v-for="tg in c.tags" :key="tg">{{ tg }}</i></div>
                </div>
            </div>
        </div>
    </section>
</template>
