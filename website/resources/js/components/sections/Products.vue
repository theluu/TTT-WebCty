<script setup>
import { Link } from '@inertiajs/vue3';
import SectionHead from '../ui/SectionHead.vue';
import { productVisuals } from '../../data/svgs';
import { useLinks } from '../../lib/links';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
const { href } = useLinks();
</script>

<template>
<section :class="data.theme || 'dk2'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div id="products" class="pr">
                <article v-for="(p, i) in data.products" :id="p.anchor || p.slug" :key="p.slug" class="prod">
                    <div class="vis" :class="'v' + ((i % 4) + 1)">
                        <span v-if="productVisuals[p.visual]" style="display: contents" v-html="productVisuals[p.visual]" />
                        <span>{{ p.visual_label }}</span>
                    </div>
                    <div>
                        <div v-if="p.tagline" class="tag">{{ p.tagline }}</div>
                        <h3><Link :href="p.url">{{ p.title }}</Link></h3>
                        <p v-if="p.excerpt" class="lead">{{ p.excerpt }}</p>
                        <p v-if="p.built_for" class="for"><b>{{ t('Built for:') }}</b> {{ p.built_for }}</p>
                        <ul v-if="p.highlights.length" class="feat"><li v-for="h in p.highlights" :key="h">{{ h }}</li></ul>
                        <div v-if="p.tags.length" class="chips"><i v-for="tg in p.tags" :key="tg">{{ tg }}</i></div>
                        <Link class="btn" :href="href('contact')">{{ t('Get a Proposal') }}</Link>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
