<script setup>
import { Link } from '@inertiajs/vue3';
import SectionHead from '../ui/SectionHead.vue';
import { badge } from '../../data/svgs';
import { useLinks } from '../../lib/links';

defineProps({ data: { type: Object, required: true } });
const { href } = useLinks();
const colors = ['c1', 'c2', 'c3'];
</script>

<template>
<section :class="data.theme || 'dk'">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div class="g3">
                <div v-for="(o, i) in data.offices" :key="i" class="card" :class="colors[i % 3]">
                    <h3>{{ o.name }}</h3>
                    <p>{{ o.address }}</p>
                </div>
            </div>
            <div v-if="data.badge" class="badge"><span style="display: contents" v-html="badge" /><span>{{ data.badge }}</span></div>
            <p v-if="data.link_label" style="margin-top: 18px"><Link class="link" :href="href('careers.index')">{{ data.link_label }}</Link></p>
        </div>
    </section>
</template>
