<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import DetailHero from '../../components/ui/DetailHero.vue';
import AsideCta from '../../components/ui/AsideCta.vue';
import { productVisuals } from '../../data/svgs';
import { useT } from '../../lib/i18n';

defineProps({ product: Object, others: Array, fallback: Boolean });
const t = useT();
const routes = usePage().props.routes;
</script>

<template>
    <DetailHero
        :eyebrow="product.tagline"
        :title="product.title"
        :lead="product.excerpt"
        :fallback="fallback"
        :crumbs="[{ label: t('Home'), href: routes.home }, { label: t('Products & Services'), href: routes['services.index'] + '#products' }, { label: product.title }]"
    />
    <section class="wh">
        <div class="w with-aside">
            <div>
                <div class="prod" style="padding-top: 0; border-top: 0">
                    <div class="vis v2">
                        <span v-if="productVisuals[product.visual]" style="display: contents" v-html="productVisuals[product.visual]" />
                        <span>{{ product.visual_label }}</span>
                    </div>
                    <div>
                        <p v-if="product.built_for" class="for"><b>{{ t('Built for:') }}</b> {{ product.built_for }}</p>
                        <ul v-if="product.highlights.length" class="feat"><li v-for="h in product.highlights" :key="h">{{ h }}</li></ul>
                        <div v-if="product.tags.length" class="chips"><i v-for="tg in product.tags" :key="tg">{{ tg }}</i></div>
                    </div>
                </div>
                <div v-if="product.body" class="prose" v-html="product.body" />
            </div>
            <AsideCta>
                <a v-if="product.external_url" class="link" :href="product.external_url" target="_blank" rel="noopener" style="color: var(--yellow)">{{ t('Visit product website') }}</a>
            </AsideCta>
        </div>
    </section>
    <section v-if="others.length" class="dk2">
        <div class="w">
            <div class="head"><h2>{{ t('Other products') }}</h2></div>
            <div class="g3">
                <div v-for="o in others" :key="o.slug" class="card">
                    <div class="tag">{{ o.tagline }}</div>
                    <h3>{{ o.title }}</h3>
                    <p>{{ o.excerpt }}</p>
                    <Link class="link" :href="o.url">{{ t('Learn more') }}</Link>
                </div>
            </div>
        </div>
    </section>
</template>
