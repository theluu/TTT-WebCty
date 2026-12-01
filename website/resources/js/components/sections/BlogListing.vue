<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import Cover from '../ui/Cover.vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const page = usePage();
const t = useT();
const blog = computed(() => page.props.blog);
const q = ref(blog.value.filters.q ?? '');
let timer = null;

function go(params) {
    const next = { ...blog.value.filters, ...params, page: undefined };
    for (const k of Object.keys(next)) if (!next[k] || next[k] === 'all') delete next[k];
    router.get(page.props.routes['blog.index'], next, { preserveState: true, preserveScroll: true, replace: true, only: ['blog', 'seo'] });
}
watch(q, (v) => {
    clearTimeout(timer);
    timer = setTimeout(() => go({ q: v.trim() }), 300);
});
const pressed = (k, v) => String((blog.value.filters[k] ?? 'all') === v);
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <div v-if="blog.featured" class="fp card">
                <div class="cv" style="margin: 0; border-radius: 0"><Cover :image="blog.featured.image" :variant="blog.featured.cover" wide eager /></div>
                <div class="tx">
                    <div class="meta">
                        {{ data.featured_label || t('Featured') }}<template v-if="blog.featured.category"> | {{ blog.featured.category.name }}</template>
                    </div>
                    <h2>{{ blog.featured.title }}</h2>
                    <p>{{ blog.featured.excerpt }}</p>
                    <div><Link class="btn" :href="blog.featured.url">{{ t('Read article') }}</Link></div>
                </div>
            </div>
            <div class="bar2">
                <div class="fil" role="group" :aria-label="t('Topic')">
                    <button type="button" :aria-pressed="pressed('category', 'all')" @click="go({ category: 'all' })">{{ t('All topics') }}</button>
                    <button v-for="c in blog.categories" :key="c.slug" type="button" :aria-pressed="pressed('category', c.slug)" @click="go({ category: c.slug })">
                        {{ c.name }}
                    </button>
                </div>
                <div class="srch">
                    <input v-model="q" type="search" :placeholder="t('Search articles')" :aria-label="t('Search articles')" maxlength="100" />
                </div>
            </div>
            <div v-if="blog.markets.length" class="fil" role="group" :aria-label="t('Market')" style="margin-bottom: 24px">
                <button type="button" :aria-pressed="pressed('market', 'all')" @click="go({ market: 'all' })">{{ t('All markets') }}</button>
                <button v-for="m in blog.markets" :key="m.slug" type="button" :aria-pressed="pressed('market', m.slug)" @click="go({ market: m.slug })">{{ m.name }}</button>
            </div>
            <div class="g3">
                <article v-for="p in blog.posts.data" :key="p.slug" class="card post">
                    <div class="cv"><Cover :image="p.image" :variant="p.cover" /></div>
                    <div class="tx">
                        <div class="meta">{{ p.category?.name }}<template v-if="p.date"> · {{ p.date }}</template></div>
                        <h3>{{ p.title }}</h3>
                        <p>{{ p.excerpt }}</p>
                        <Link class="link" :href="p.url">{{ t('Read article') }}</Link>
                    </div>
                </article>
            </div>
            <p class="none" :class="{ show: !blog.posts.data.length }">{{ data.empty_text || t('No articles in this view yet.') }}</p>
            <nav v-if="blog.posts.last_page > 1" class="pg" :aria-label="t('Pagination')">
                <template v-for="l in blog.posts.links" :key="l.label">
                    <Link v-if="l.url && !l.active" :href="l.url" preserve-scroll v-html="l.label" />
                    <span v-else :aria-current="l.active ? 'page' : undefined" v-html="l.label" />
                </template>
            </nav>
        </div>
    </section>
</template>
