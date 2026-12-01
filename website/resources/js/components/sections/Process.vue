<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div class="steps" :class="{ s4: data.variant === 's4' }">
                <div v-for="(s, i) in data.steps" :key="i" class="step">
                    <h3>{{ s.title }}</h3>
                    <p v-if="s.text">{{ s.text }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
