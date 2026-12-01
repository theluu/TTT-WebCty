<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'nv'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div v-if="data.stats?.length" class="stats">
                <div v-for="(s, i) in data.stats" :key="i">
                    <b class="cnt" :data-n="s.value">{{ s.value }}</b><span>{{ s.label }}</span>
                </div>
            </div>
            <div v-if="data.chips?.length" class="chips"><i v-for="c in data.chips" :key="c">{{ c }}</i></div>
        </div>
    </section>
</template>
