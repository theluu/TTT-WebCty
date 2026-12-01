<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
const colors = ['c1', 'c2', 'c3'];
</script>

<template>
<section :class="data.theme || 'gy'">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <div class="g3">
                <div v-for="(f, i) in data.facts" :key="i" class="card" :class="colors[i % 3]">
                    <h3>{{ f.title }}</h3>
                    <p>{{ f.text }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
