<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'gy'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div v-for="ind in data.industries" :key="ind.slug" class="irow">
                <h3>{{ ind.name }}</h3>
                <p>{{ ind.description }}</p>
                <i>{{ ind.number }}</i>
            </div>
        </div>
    </section>
</template>
