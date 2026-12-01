<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import DetailHero from '../../components/ui/DetailHero.vue';
import AsideCta from '../../components/ui/AsideCta.vue';
import { serviceVisuals } from '../../data/svgs';
import { useT } from '../../lib/i18n';

defineProps({ service: Object, others: Array, fallback: Boolean });
const t = useT();
const routes = usePage().props.routes;
</script>

<template>
    <DetailHero
        :eyebrow="service.tagline"
        :title="service.title"
        :lead="service.excerpt"
        :fallback="fallback"
        :crumbs="[{ label: t('Home'), href: routes.home }, { label: t('Products & Services'), href: routes['services.index'] }, { label: service.short_title }]"
    />
    <section class="wh">
        <div class="w with-aside">
            <div>
                <div class="prod" style="padding-top: 0; border-top: 0">
                    <div class="vis v1">
                        <span v-if="serviceVisuals[service.visual]" style="display: contents" v-html="serviceVisuals[service.visual]" />
                        <span>{{ service.visual_label }}</span>
                    </div>
                    <div>
                        <p v-if="service.best_for" class="for"><b>{{ t('Best for:') }}</b> {{ service.best_for }}</p>
                        <p v-if="service.discuss" class="for"><b>{{ t('What to discuss:') }}</b> {{ service.discuss }}</p>
                        <ul v-if="service.highlights.length" class="feat"><li v-for="h in service.highlights" :key="h">{{ h }}</li></ul>
                    </div>
                </div>
                <div v-if="service.body" class="prose" v-html="service.body" />
            </div>
            <AsideCta :heading="t('Get a Proposal')" />
        </div>
    </section>
    <section v-if="others.length" class="dk2">
        <div class="w">
            <div class="head"><h2>{{ t('Explore other services') }}</h2></div>
            <div class="g3">
                <div v-for="(o, i) in others" :key="o.slug" class="card" :class="o.color || 'c' + (i + 1)">
                    <h3>{{ o.short_title }}</h3>
                    <p>{{ o.summary }}</p>
                    <Link class="link" :href="o.url">{{ t('Learn more') }}</Link>
                </div>
            </div>
        </div>
    </section>
</template>
