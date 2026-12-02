<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import DetailHero from '../../components/ui/DetailHero.vue';
import AsideCta from '../../components/ui/AsideCta.vue';
import Cover from '../../components/ui/Cover.vue';
import { useT } from '../../lib/i18n';

defineProps({ post: Object, related: Array, fallback: Boolean });
const t = useT();
const routes = usePage().props.routes;
</script>

<template>
    <DetailHero
        :title="post.title"
        :lead="post.excerpt"
        :fallback="fallback"
        :crumbs="[{ label: t('Home'), href: routes.home }, { label: t('Blog'), href: routes['blog.index'] }, { label: post.category?.name ?? post.title }]"
    >
        <p class="eb" style="margin: 18px 0 0">
            <template v-if="post.date"><time :datetime="post.published_at">{{ post.date }}</time></template>
            <template v-if="post.reading_minutes"> · {{ post.reading_minutes }} {{ t('min read') }}</template>
            <template v-if="post.author"> · {{ post.author }}</template>
        </p>
    </DetailHero>
    <section class="wh">
        <div class="w with-aside">
            <article>
                <div v-if="post.image" class="cv" style="border-radius: 16px; margin-bottom: 28px"><Cover :image="post.image" eager /></div>
                <div class="prose" v-html="post.body" />
                <div v-if="post.markets.length" class="chips" style="margin-top: 28px"><i v-for="m in post.markets" :key="m.slug">{{ m.name }}</i></div>
                <p style="margin-top: 26px"><Link class="link" :href="routes['blog.index']">← {{ t('Back to blog') }}</Link></p>
            </article>
            <AsideCta :heading="t('Evaluating a software development engagement?')" :text="t('Book a 30-Min Call or get a proposal for your project.')" />
        </div>
    </section>
    <section v-if="related.length" class="gy">
        <div class="w">
            <div class="head"><h2>{{ t('Related articles') }}</h2></div>
            <div class="g3">
                <article v-for="p in related" :key="p.slug" class="card post">
                    <div class="cv"><Cover :image="p.image" :variant="p.cover" /></div>
                    <div class="tx">
                        <div class="meta">{{ p.category?.name }}</div>
                        <h3>{{ p.title }}</h3>
                        <p>{{ p.excerpt }}</p>
                        <Link class="link" :href="p.url">{{ t('Read article') }}</Link>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
