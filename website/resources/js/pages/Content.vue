<script setup>
import { sectionComponents } from '../components/sections';

defineProps({ sections: { type: Array, required: true } });
</script>

<template>
    <template v-for="s in sections" :key="s.id">
        <component :is="sectionComponents[s.type]" v-if="sectionComponents[s.type]" :data="s.props" />
    </template>
</template>
