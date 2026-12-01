<script setup>
import CtaLink from '../ui/CtaLink.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section class="final" :class="data.theme || 'rd'">
        <div class="w">
            <h2>{{ data.heading }}</h2>
            <p v-if="data.lead" class="lead">{{ data.lead }}</p>
            <div class="cta">
                <CtaLink :target="data.primary?.target" :label="data.primary?.label" />
                <CtaLink :target="data.secondary?.target" :label="data.secondary?.label" outline />
            </div>
        </div>
    </section>
</template>
