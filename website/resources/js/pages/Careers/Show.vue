<script setup>
import { usePage } from '@inertiajs/vue3';
import DetailHero from '../../components/ui/DetailHero.vue';
import ApplyForm from '../../components/sections/ApplyForm.vue';
import { useT } from '../../lib/i18n';

const props = defineProps({ job: Object, apply: Object, fallback: Boolean });
const t = useT();
const routes = usePage().props.routes;
const facts = [
    ['Location', props.job.location],
    ['Employment type', props.job.employment_type],
    ['Work mode', props.job.work_mode],
    ['Department', props.job.department],
    ['Closing date', props.job.closes_at],
].filter(([, v]) => v);
</script>

<template>
    <DetailHero
        :title="job.title"
        :lead="job.summary"
        :fallback="fallback"
        :crumbs="[{ label: t('Home'), href: routes.home }, { label: t('Careers'), href: routes['careers.index'] }, { label: job.title }]"
    >
        <div class="cta" style="margin-top: 24px"><a class="btn" href="#apply">{{ t('Apply for this role') }}</a></div>
    </DetailHero>
    <section class="wh">
        <div class="w">
            <div v-if="facts.length" class="dl" style="margin: 0 0 34px">
                <div v-for="[k, v] in facts" :key="k"><b>{{ t(k) }}</b>{{ v }}</div>
            </div>
            <div class="prose" v-html="job.description" />
        </div>
    </section>
    <ApplyForm :data="apply" :job-id="job.id" />
</template>
