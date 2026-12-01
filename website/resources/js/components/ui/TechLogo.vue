<script setup>
import { techLogos } from '../../data/svgs';

defineProps({ name: { type: String, required: true } });
</script>

<template>
    <span class="lg"><span v-if="techLogos[name]" style="display: contents" v-html="techLogos[name]" />{{ name }}</span>
</template>
