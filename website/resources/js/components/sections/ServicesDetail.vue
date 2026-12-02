<script setup>
import { Link } from '@inertiajs/vue3';
import SectionHead from '../ui/SectionHead.vue';
import { serviceVisuals } from '../../data/svgs';
import { useLinks } from '../../lib/links';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
const { href } = useLinks();
</script>

<template>
<section :class="data.theme || 'wh'" id="services">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div class="pr">
                <article v-for="(s, i) in data.services" :id="s.slug" :key="s.slug" class="prod">
                    <div class="vis" :class="'v' + ((i % 4) + 1)">
                        <span v-if="serviceVisuals[s.visual]" style="display: contents" v-html="serviceVisuals[s.visual]" />
                        <span>{{ s.visual_label }}</span>
                    </div>
                    <div>
                        <div v-if="s.tagline" class="tag">{{ s.tagline }}</div>
                        <h3><Link :href="s.url">{{ s.title }}</Link></h3>
                        <p v-if="s.excerpt" class="lead">{{ s.excerpt }}</p>
                        <p v-if="s.best_for" class="for"><b>{{ t('Best for:') }}</b> {{ s.best_for }}</p>
                        <p v-if="s.discuss" class="for"><b>{{ t('What to discuss:') }}</b> {{ s.discuss }}</p>
                        <Link class="btn o" :href="`${href('contact')}?service=${s.slug}#form`">{{ t('Get a Proposal') }}</Link>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
