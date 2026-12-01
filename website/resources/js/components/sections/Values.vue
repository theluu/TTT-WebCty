<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
const colors = ['c1', 'c2', 'c3'];
</script>

<template>
<section :class="data.theme || 'gy'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div v-if="data.pillars?.length" class="g2" style="margin-bottom: 22px">
                <div v-for="(p, i) in data.pillars" :key="i" class="card" :class="colors[i % 3]">
                    <h3>{{ p.title }}</h3>
                    <p>{{ p.text }}</p>
                </div>
            </div>
            <div v-if="data.items?.length" class="g3 values">
                <div v-for="(v, i) in data.items" :key="i" class="card">
                    <div class="vk">{{ String(i + 1).padStart(2, '0') }}</div>
                    <h3>{{ v.title }}</h3>
                    <p>{{ v.text }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
