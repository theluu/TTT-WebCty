<script setup>
import { Link } from '@inertiajs/vue3';
import Cover from '../ui/Cover.vue';
import SectionHead from '../ui/SectionHead.vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div v-for="p in data.posts" :key="p.slug" class="arow">
                <div class="cv"><Cover :image="p.image" :variant="p.cover" /></div>
                <div>
                    <div v-if="p.category" class="tag">{{ p.category.name }}</div>
                    <h3>{{ p.title }}</h3>
                    <Link class="link" :href="p.url">{{ t('Read the guide') }}</Link>
                </div>
            </div>
        </div>
    </section>
</template>
