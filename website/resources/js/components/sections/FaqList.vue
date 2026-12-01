<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <SectionHead :heading="data.heading" />
            <details v-for="(f, i) in data.items" :key="i">
                <summary>{{ f.question }}</summary>
                <p>{{ f.answer }}</p>
            </details>
        </div>
    </section>
</template>
