<script setup>
import Cover from '../ui/Cover.vue';
import CtaLink from '../ui/CtaLink.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <div class="g2" style="align-items: center">
                <div>
                    <h2>{{ data.heading }}</h2>
                    <p v-if="data.lead" class="lead">{{ data.lead }}</p>
                    <div v-if="data.link?.label" class="cta" style="margin-top: 20px"><CtaLink :target="data.link.target" :label="data.link.label" /></div>
                </div>
                <div class="cv" style="border-radius: 18px"><Cover :variant="Number(data.illustration ?? 1)" /></div>
            </div>
        </div>
    </section>
</template>
