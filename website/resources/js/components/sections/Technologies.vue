<script setup>
import SectionHead from '../ui/SectionHead.vue';
import TechLogo from '../ui/TechLogo.vue';

defineProps({ data: { type: Object, required: true } });
const colors = ['c1', 'c2', 'c3'];
</script>

<template>
<section :class="data.theme || 'dk'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div class="g3">
                <div v-for="(tch, i) in data.technologies" :key="tch.slug" class="card" :class="tch.color || colors[i % 3]">
                    <h3>{{ tch.name }}</h3>
                    <p>{{ tch.description }}</p>
                    <div class="logos"><TechLogo v-for="l in tch.logos" :key="l" :name="l" /></div>
                </div>
            </div>
        </div>
    </section>
</template>
