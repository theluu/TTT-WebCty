<script setup>
import SectionHead from '../ui/SectionHead.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'dk2'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
        </div>
    </section>
</template>
