<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'nv'">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div class="facts">
                <div v-for="(f, i) in data.facts" :key="i" class="card"><b>{{ f.label }}</b><span>{{ f.value }}</span></div>
            </div>
        </div>
    </section>
</template>
