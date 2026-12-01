<script setup>
import CtaLink from '../ui/CtaLink.vue';
import Terminal from '../ui/Terminal.vue';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<div class="hero wh" :class="{ s: data.variant === 'small' }">
        <div class="w">
            <div>
                <slot name="before" />
                <div v-if="data.eyebrow" class="eb">{{ data.eyebrow }}</div>
                <h1>{{ data.title }}</h1>
                <div class="bar" />
                <p v-if="data.lead" class="lead">{{ data.lead }}</p>
                <div v-if="data.primary?.label || data.secondary?.label" class="cta">
                    <CtaLink :target="data.primary?.target" :label="data.primary?.label" />
                    <CtaLink :target="data.secondary?.target" :label="data.secondary?.label" outline />
                </div>
                <slot />
            </div>
            <div v-if="data.variant !== 'small' && data.terminal?.command" class="art">
                <Terminal v-bind="data.terminal" />
            </div>
        </div>
    </div>
</template>
