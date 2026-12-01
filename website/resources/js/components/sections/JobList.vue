<script setup>
import { Link } from '@inertiajs/vue3';
import SectionHead from '../ui/SectionHead.vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
const meta = (j) => [j.location, j.employment_type, j.department].filter(Boolean).join(' | ');
</script>

<template>
<section :class="data.theme || 'wh'" id="roles">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div v-for="j in data.jobs" :key="j.slug" class="card job" style="margin-bottom: 14px">
                <div>
                    <div v-if="meta(j)" class="tag">{{ meta(j) }}</div>
                    <h3><Link :href="j.url">{{ j.title }}</Link></h3>
                    <p v-if="j.summary">{{ j.summary }}</p>
                </div>
                <Link class="btn o" :href="j.url + '#apply'">{{ t('Apply Now') }}</Link>
            </div>
            <p v-if="!data.jobs.length" class="lead">{{ data.empty_text || t('There are no published openings listed here at the moment. Please check this page for updates.') }}</p>
        </div>
    </section>
</template>
